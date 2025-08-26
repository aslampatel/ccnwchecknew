<?php

namespace App\Services\CsvSchedule\Modules;

use App\Models\Vendor;
use App\Services\CsvSchedule\Models\CsvSchedule;
use Illuminate\Support\Collection;

class MakeCsvRows
{

    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function makeCsvRows(): Collection
    {
        // per vendor
        $rows = collect();
        if ($this->vendor) {
            $rounds = $this->vendor->rounds()->has('jobs')->get();

            foreach ($rounds as $round) {
                $jobRows = collect();
                $jobs = $round->jobs()
                    ->where('vendor_id', $this->vendor->id)
                    ->where('status', 'active')
                    ->get();

                foreach ($jobs as $job) {
                    $schedule = new CsvSchedule;
                    $schedule->setShop($job->name);
                    $schedule->setNotes($job->notes);
                    $rule = $job->frequencyRules;
                    if (strpos($job->type, 'Outside') !== false) {
                        $schedule->setExtraOut($job->type);

                        $schedule->setDatesOut(implode(',', $rule->first()->week_days));
                        $schedule->setFrequencyOut("{$this->replaceText($rule->first()->text)}");
                    } else if (strpos($job->type, 'Inside') !== false) {
                        $schedule->setExtraIn($job->type);

                        $schedule->setDatesIn(implode(',', $rule->first()->week_days));
                        $schedule->setFrequencyIn("{$this->replaceText($rule->first()->text)}");
                    }
                    $jobRows->push($schedule->toArray());
                }
                $rows->push(['round_header' => ['round' => $round], 'rows' => $jobRows]);
            }
        }

        return $rows;
    }

    public function replaceText($text)
    {
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            $text = str_replace("on {$day}", '', $text);
        }
        return $text;
    }

    public function getHeaders(): Collection
    {
        $schedule = new CsvSchedule;
        return collect($schedule->getArrayable())->values();
    }
}
