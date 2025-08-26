<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class XeroToken extends Model
{
    //
    use SoftDeletes;


    protected $fillable = [
        'access_token',
        'id_token',
        'expires_in',
        'refresh_token',
        'token_type',
    ];
}
