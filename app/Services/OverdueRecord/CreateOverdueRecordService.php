<?php

namespace App\Services\OverdueRecord;

use App\Events\JobModified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\OverdueRecord;
use App\Models\Record;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\IntervalParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use App\Services\FrequencyRule\Rules\TransformDays;
use Carbon\Carbon;
use Exception;
use Recurr\Rule;

class CreateOverdueRecordService
{
    public function __construct()
    {
    }


    public function create(Record $record)
    {
        $freq = FrequencyRuleJob::where('job_id', $record->job->id)->where('is_active', FrequencyRuleJob::ACTIVATED)
            ->orderBy('effective_from', 'desc')
            ->first();

        if (!$freq) {
            throw new Exception('No Activated Frequency rule for job id :' . $record->job->id);
        }

        $start = Carbon::parse($record->due_date); // as initial pivot point
        $effectiveFrom = Carbon::parse($freq->effective_from);
        if ($effectiveFrom->gte($start)) $start = $effectiveFrom;

        $rule = (new Rule)
            ->setStartDate($start)
            ->setFreq($freq->frequencyRule->freq)
            ->setInterval((new IntervalParser)->getInterval($freq->frequencyRule));

        $rule = (new DayParser($record->job, $freq->frequencyRule))->setDay($rule);

        if (!empty($rule->frequencyRule->count)) $rule = $rule->setCount($freq->frequencyRule->count);

        $rule = (new SetPositionParser($freq->frequencyRule))->setByPos($rule, $start, true);

        $isFortnight = $freq->frequencyRule->freq == FrequencyRule::WEEKLY && $freq->frequencyRule->interval == 2;

        $recurrencies = (new TransformDays($record->job))->transform($rule, new Carbon($record->due_date), $isFortnight, false);

        foreach ($recurrencies as $recurrency) {
            $carbonised = Carbon::instance($recurrency->getStart());
            // make sure the date chosen is in the future and larger than the record due date
            if ($carbonised->gte(Carbon::today()) && $carbonised->gt(Carbon::parse($record->due_date))) {
                OverdueRecord::firstOrCreate([
                    'record_id' => $record->id,
                ], [
                    'date_to_be_missed' => $carbonised->copy()->subDay()->format('Y-m-d'),
                ]);
                break; // exit the loop
            }
        }
    }


    public function missed(OverdueRecord $overdueRecord): bool
    {
        // let status missed;
        if (!$overdueRecord->record) return false;

        // if the related record status is completed
        // or if the record is already missed
        if ($overdueRecord->record->status == Record::COMPLETE || $overdueRecord->record->status == Record::MISSED) {
            // delete the overdue record
            $overdueRecord->delete();
            return true;
        }

        $record = Record::find($overdueRecord->record->id);
        $record->status = Record::MISSED;
        $record->save();

        // create next record
        event(new JobModified($overdueRecord->record->job));

        // delete it 
        $overdueRecord->delete();

        return true;
    }


    public function performed(Record $record)
    {
        $overdueRecord = OverdueRecord::where('record_id', $record->id)->first();
        if ($overdueRecord) $overdueRecord->delete();
    }
}
