<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NextMonthForecast extends Model
{
    //

    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'total',
        'date',
    ];

    public function vendor()
    {
        $this->belongsTo(Vendor::class);
    }
}
