<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class XeroCode extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'code',
        'scope',
        'state',
        'session_state',
    ];
}
