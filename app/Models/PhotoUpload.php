<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PhotoUpload extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'key',
        'url',
        'taken_at_ts',
        'taken_at',
        'exif',
        'version',
        'gps_coordinates',
        'latitude',
        'longitude'
    ];

    public function photoable()
    {
        return $this->morphTo();
    }
}
