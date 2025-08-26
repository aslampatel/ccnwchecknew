<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class JobDate extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'frequency_rule_id',
        'job_id',
        'vendor_id',
        'date'
    ];


    public function frequencyRule()
    {
        return $this->belongsTo(FrequencyRule::class);
    }


    public function job()
    {
        return $this->belongsTo(Job::class);
    }


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
