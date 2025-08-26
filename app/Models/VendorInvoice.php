<?php

namespace App\Models;

use App\Scopes\VendorScope;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Venturecraft\Revisionable\RevisionableTrait;
use App\Models\VendorInvoiceJobRecord;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorInvoice extends Model
{
    use Filterable, RevisionableTrait, SoftDeletes;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vendor_invoices';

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
        'vendor_id',
        'currency',
        'reference',
        'status',
        'created_date',
        'due_date',
        'payload',
        'xero_id',
        'charge_rate_value_id',
    ];

    protected $appends = ['total_subtotal'];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */
    /**
     * Get the address of this Job
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }
    /**
     * Get the vendor invoice job records
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendorInvoiceJobRecords()
    {
        return $this->hasMany('App\Models\VendorInvoiceJobRecord');
    }


    public function chargeRateValue()
    {
        return $this->belongsTo(ChargeRateValue::class);
    }

    public function totalAmount()
    {
        $vendorInvoiceJobRecords = VendorInvoiceJobRecord::where('vendor_invoice_id', $this->id)->get();
        $amount = 0;
        foreach ($vendorInvoiceJobRecords as $vendorInvoiceJobRecord) $amount += $vendorInvoiceJobRecord->total;
        return $amount;
    }


    public function getTotalSubtotalAttribute()
    {
        return $this->vendorInvoiceJobRecords()->sum('subtotal');
    }
}
