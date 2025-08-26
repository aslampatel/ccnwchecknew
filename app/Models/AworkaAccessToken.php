<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AworkaAccessToken extends Model
{
    //

    use SoftDeletes;

    protected $fillable = [
        'access_token'
    ];
}
