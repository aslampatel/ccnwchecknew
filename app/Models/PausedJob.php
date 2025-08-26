<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PausedJob extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'job_id',
        'user_id',
        'comments',
        'start_at',
        'end_at',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
