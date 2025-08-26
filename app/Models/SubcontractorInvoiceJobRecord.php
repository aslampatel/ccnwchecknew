<?php

namespace App\Models;

use App\Scopes\VendorScope;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Venturecraft\Revisionable\RevisionableTrait;

class SubcontractorInvoiceJobRecord extends Model
{
    use Filterable, RevisionableTrait;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subcontractor_invoice_job_records';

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
        'round_id',
        'record_id',
        'job_id',
        'sub_invoice_id',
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
    public function round()
    {
        return $this->belongsTo('App\Models\Round');
    }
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
    public function subcontractorInvoice()
    {
        return $this->belongsTo('App\Models\SubcontractorInvoice');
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
