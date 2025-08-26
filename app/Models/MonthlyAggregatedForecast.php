<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class MonthlyAggregatedForecast extends Model
{
    //
    use SoftDeletes;


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
