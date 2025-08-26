<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class XeroTenant extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'xero_tenant_id',
        'name',
    ];
}
