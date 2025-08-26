<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class FrequencyRuleJob extends Model
{
    use RevisionableTrait, SoftDeletes;

    protected $revisionEnabled = true;

    protected $revisionCreationsEnabled = true;

    const ACTIVATED = 1;
    const DEACTIVATED = 0;
    const PENDING_ACTIVATION = 2;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'frequency_rule_job';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'job_id',
        'frequency_rule_id',
        'effective_from',
        'is_active',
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
