<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeRate extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'rate',
        'count',
        'start_date',
        'rate_plus'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
