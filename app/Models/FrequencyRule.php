<?php

namespace App\Models;

use App\Services\Job\TranslateRuleService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class FrequencyRule extends Model
{
    use RevisionableTrait, SoftDeletes;

    protected $revisionEnabled = true;

    const WEEKLY = 'WEEKLY';
    const DAILY = 'DAILY';
    const MONTHLY = 'MONTHLY';
    const YEARLY = 'YEARLY';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'frequency_rules';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'freq',
        'interval',
        'week_days',
        'company_id',
        'text',
        'setpos',
        'json_week_days',
        'count',
        'is_one_time'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'interval'  => 'integer',
    ];

    /**
     * Client validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            // 'frequency.week_days'   => 'required',
            // 'frequency.week_days.*' => Rule::in(['MO', 'TU', 'WE', 'TH', 'FR', 'SA', 'SU']),
            'frequency.freq'        => ['required', Rule::in(['YEARLY', 'MONTHLY', 'WEEKLY', 'DAILY'])],
            'frequency.interval'    => 'sometimes|nullable|integer',
            'frequency.week_days'   => ['required'],
            'frequency.setpos'      => ['required_if:freq,MONTHLY'],
        ];
    }

    /**
     * Client validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            // 'frequency.week_days.required' => 'Please select a week day for your rule',
            // 'frequency.week_days.*.in'     => 'Please select a week day from the ones available',
            'frequency.interval.integer'   => 'Please make sure the interval is an integer',
            'frequency.freq.in'            => 'Please select a frequency from the ones available',
            'frequency.freq.required'      => 'Please select a frequency'

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the jobs that are associated with this frequency rule
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function jobs()
    {
        return $this->belongsToMany(Job::class)
            ->whereNull('frequency_rule_job.deleted_at')
            ->withTimestamps();
    }

    /**
     * Get the company that this frequency belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }


    public function jobDates()
    {
        return $this->hasMany(JobDate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the frequency rule's week days
     *
     * @param  string  $value
     * @return string
     */
    public function getWeekDaysAttribute($value)
    {
        return json_decode($this->json_week_days);
    }

    /**
     * Set the frequency rule's week days
     *
     * @param  string  $value
     * @return string
     */
    public function setWeekDaysAttribute($value)
    {
        $this->attributes['json_week_days'] = json_encode($value);
    }

    /**
     * Get the frequency rule's week days
     *
     * @param  string  $value
     * @return string
     */
    public function getTextAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Get the frequency rule's start date
     *
     * @param  string  $value
     * @return string
     */
    public function getStartAttribute($value)
    {
        return (new Carbon($value))->format('Y-m-d');
    }

    /**
     * Get the frequency rule's end date
     *
     * @param  string  $value
     * @return string
     */
    public function getEndAttribute($value)
    {
        return (new Carbon($value))->format('Y-m-d');
    }


    public function getRuleTextAttribute(Job $job = null)
    {
        $ruleService = new TranslateRuleService;
        return $ruleService->getText($this, $job);
    }
}
