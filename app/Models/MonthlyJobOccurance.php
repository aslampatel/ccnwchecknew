<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MonthlyJobOccurance extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'job_id',
        'occurances',
        'frequency_rule_id',
        'date',
    ];


    public function job()
    {
        return $this->belongsTo(Job::class);
    }


    public function frequencyRule()
    {
        return $this->belongsTo(FrequencyRule::class);
    }
}
