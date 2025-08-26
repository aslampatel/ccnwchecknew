<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Falsified extends Model
{
    //
    use SoftDeletes;

    const WEEKLY = 1;
    const FORTNIGHLY = 2;
    const MONTHLY = 4;
    const TWO_MONTHLY = 8;

    protected $fillable = [
        'job_id',
        'count',
        'expected',
        'for',
    ];
}
