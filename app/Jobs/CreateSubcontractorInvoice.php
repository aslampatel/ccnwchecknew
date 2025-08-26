<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Subcontractor;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use App\Models\SubcontractorInvoice;
use App\Models\SubcontractorInvoiceJobRecord;

class CreateSubcontractorInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $subcontractor;

    protected $invoiceSlug;

    protected $startDate;

    protected $records;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Subcontractor $subcontractor, Collection $records, string $startDate)
    {
        //
        $this->subcontractor = $subcontractor;
        $this->records = $records;
        $this->invoiceSlug = $subcontractor->id . str_pad(SubcontractorInvoice::where('sub_id', $subcontractor->id)->count(), 8, '0', STR_PAD_LEFT);
        $this->startDate = $startDate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        // root subcontractor invoice
        $invoice = SubcontractorInvoice::create([
            'vendor_id' => $this->subcontractor->vendor->id,
            'sub_id' => $this->subcontractor->id,
            'invoice_slug' => $this->invoiceSlug,
            'created_date' => $this->startDate,
            'due_date' => Carbon::now()->startOfMonth()->addMonth()->toDateString(),
            'currency' => $this->subcontractor->vendor->company->currency
        ]);

        foreach ($this->records as $record) {

            if ($record->job->round->subcontractor_id == $this->subcontractor->id) {
                // Log::info('invoice:'. json_encode($invoice));
                $invoiceJobRecord = SubcontractorInvoiceJobRecord::where('record_id', $record->id)->first();
                if (!isset($invoiceJobRecord)) {
                    $subTotal = ($record->price) * (($record->job->round->subcontractor_share) / 100);
                    $total = $subTotal * 1.1;
                    $tax = $subTotal * 0.1;

                    SubcontractorInvoiceJobRecord::create([
                        'round_id' => $record->job->round->id,
                        'record_id' => $record->id,
                        'job_id' => $record->job->id,
                        'sub_invoice_id' => $invoice->id,
                        'completed_at' => $record->date_complete,
                        'notes' => $record->notes . ' ' . $record->issues,
                        'subtotal' => $subTotal,
                        'tax' => $tax,
                        'total' => $total
                    ]);
                }
            }
        }
    }
}
