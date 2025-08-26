<?php

namespace App\Services\Invoice;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use Carbon\Carbon;
use stdClass;

class InvoiceIndexQueryService
{
    private $client;

    public function __construct(Client $client = null)
    {
        $this->client = $client;
    }


    public function get(Carbon $curMonth)
    {
        $nextMonth = $curMonth->copy()->addMonth();

        $data = new stdClass;
        $data->data_range = $curMonth->copy()->toDateString() . ' - ' . $nextMonth->copy()->subDay()->toDateString();
        $data->date = $curMonth->copy()->toDateString(); // 1 may 2020

        $invoices = Invoice::where('created_date', '>=', $curMonth)
            ->where('created_date', '<', $nextMonth)
            ->whereNull('is_trashed')
            ->whereHas('client', function ($q) {
                $q->where('company_id', auth()->user()->companyChoice->company_id);
            });

        if (isset($this->client)) $invoices = $invoices->where('client_id', $this->client->id);

        $invoices = $invoices->distinct();
        $invoiceIds = $invoices->pluck('id'); // get the array

        $invoiceJobRecords = InvoiceJobRecord::whereIn('invoice_id', $invoiceIds)->groupBy('job_id')->selectRaw('COUNT(*) as job_counts, SUM(total) as sum_of_total, job_id')->get(); // get the array

        $data->no_invoices = $invoiceIds->count();
        $data->no_jobs = $invoiceJobRecords->pluck('job_counts')->sum();
        $data->total_sales = $invoiceJobRecords->pluck('sum_of_total')->sum();

        return $data;
    }
}
