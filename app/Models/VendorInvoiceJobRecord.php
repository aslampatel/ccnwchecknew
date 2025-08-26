<?php

namespace App\Models;

use App\Scopes\VendorScope;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class VendorInvoiceJobRecord extends Model
{
    use Filterable, RevisionableTrait, SoftDeletes;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vendor_invoice_job_records';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'record_id',
        'job_id',
        'vendor_invoice_id',
        'completed_at',
        'notes',
        'subtotal',
        'tax',
        'total',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */
    /**
     * Get the job that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->belongsTo('App\Models\Job');
    }
    /**
     * Get the job that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendorInvoice()
    {
        return $this->belongsTo('App\Models\VendorInvoice');
    }
    /**
     * Get the job that this record belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function record()
    {
        return $this->belongsTo('App\Models\Record');
    }
}
