<?php

namespace App\Models;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecordSummary extends Model
{
    //
    // READONLY model store it after you create the MCR summary
    // extra evidence in case of client is updating the data by themselves

    use SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'dataset'
    ];


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
