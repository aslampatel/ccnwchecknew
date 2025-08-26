<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OverdueRecord extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'record_id',
        'date_to_be_missed'
    ];


    public function record()
    {
        return $this->belongsTo(Record::class);
    }
}
