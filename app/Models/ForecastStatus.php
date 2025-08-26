<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForecastStatus extends Model
{
    //
    use SoftDeletes;

    const START = 0;
    const FINISHED = 1;
    const FAILED = 2;

    protected $fillable = [
        'vendor_id',
        'date',
        'status'
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
