<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnpausedJob extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'job_id',
        'unpaused_at'
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}
