<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MissedJob extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['job_id', 'record_id', 'user_id'];


    public function job()
    {
        return $this->belongsTo(Job::class);
    }


    public function record()
    {
        return $this->belongsTo(Record::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
