<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Forecast extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'forecasted_total',
        'actual_total',
        'date',
    ];


    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}
