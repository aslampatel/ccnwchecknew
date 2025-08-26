<?php

namespace App\Models;

use App\Scopes\VendorScope;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class Invoice extends Model
{
    use Filterable, RevisionableTrait, SoftDeletes;

    // xero invoice status
    const XERO_DELETED = 'VOIDED';
    const XERO_AUTHORISED = 'AUTHORISED';
    const XERO_DRAFT = 'DRAFT';
    const XERO_SUBMITTED = 'SUBMITTED';


    // types
    const REGULAR_INVOICE = 1;
    const CREDIT_NOTE = 2;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invoices';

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
        'invoice_slug',
        'client_id',
        'xero_id',
        'currency',
        'reference',
        'status',
        'created_date',
        'due_date',
        'custom',
        'payload',
        'entity_id',
        'is_xero_voided',
        'sent_at',
        'fixed_due',
        'type',
        'is_trashed'
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */


    /**
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }


    /**
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function entity()
    {
        return $this->belongsTo(Entity::class);
    }


    /**
     * Get the regional reviews of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function invoiceJobRecords()
    {
        return $this->hasMany('App\Models\InvoiceJobRecord');
    }
}
