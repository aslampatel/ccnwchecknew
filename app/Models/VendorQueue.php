<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class VendorQueue extends Model
{
    use SoftDeletes, RevisionableTrait;

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    protected $fillable = [
        'current_vendor_id',
        'new_vendor_id',
        'apply_from'
    ];

    public function currentVendor()
    {
        return $this->belongsTo(Vendor::class, 'current_vendor_id');
    }

    public function newVendor()
    {
        return $this->belongsTo(Vendor::class, 'new_vendor_id');
    }
}
