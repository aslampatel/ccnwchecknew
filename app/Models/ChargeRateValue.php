<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChargeRateValue extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'value',
        'charge_rate_id',
        'date'
    ];


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }


    public function chargeRate()
    {
        return $this->belongsTo(ChargeRate::class);
    }


    public function vendorInvoices()
    {
        return $this->hasMany(VendorInvoice::class);
    }
}
