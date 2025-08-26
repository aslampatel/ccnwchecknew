<?php

namespace App\Services\Dashboard;

use App\Models\Record;
use App\Models\Vendor;

class PreviousMonthJobs
{

    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function getJobRecords()
    {
        $invoice = $this->vendor->vendorInvoices()->has('vendorInvoiceJobRecords')->latest()->first();
        $jobIds = $invoice->vendorInvoiceJobRecords()->pluck('record_id');

        $records = Record::whereIn('id', $jobIds)->with('job')->get();

        return $records;
    }
}
