<?php

namespace App\Models;

use App\Scopes\VendorScope;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Venturecraft\Revisionable\RevisionableTrait;
use App\Models\SubcontractorInvoiceJobRecord;

class SubcontractorInvoice extends Model
{
    use Filterable, RevisionableTrait;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subcontractor_invoices';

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
        'sub_id',
        'currency',
        'reference',
        'status',
        'created_date',
        'due_date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the vendor of this invoice
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }
    /**
     * Get the subcontractor of this invoice
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcontractor()
    {
        return $this->belongsTo('App\Models\Subcontractor', 'sub_id');
    }
    /**
     * Get the vendor invoice job records
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcontractorInvoiceJobRecords()
    {
        return $this->hasMany('App\Models\SubcontractorInvoiceJobRecord', 'sub_invoice_id');
    }

    public function totalAmount()
    {
        $vendorInvoiceJobRecords = SubcontractorInvoiceJobRecord::where('sub_invoice_id', $this->id)->get();
        $amount = 0;
        foreach($vendorInvoiceJobRecords as $vendorInvoiceJobRecord) $amount += $vendorInvoiceJobRecord->total;
        return $amount;
    } 
}
