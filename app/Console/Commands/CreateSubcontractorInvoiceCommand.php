<?php

namespace App\Console\Commands;

use App\Jobs\CreateSubcontractorInvoice;
use App\Models\Client;
use App\Models\Record;
use App\Models\Subcontractor;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CreateSubcontractorInvoiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:invoice:subcontractor';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Invoice for Subcontractor';

    protected $startDate;

    protected $endDate;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->startOfMonth()->toDateString();
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $clientIds = Client::where('auto_invoice', true)->pluck('id');

        // look for job records that belongs to the client and completed
        $records = Record::where('status', 'complete')
            ->whereDate('date_complete', '>=', $this->startDate)
            ->whereDate('date_complete', '<', $this->endDate)
            ->whereHas('job.entity.client', function ($q) use ($clientIds) {
                $q->where('id', $clientIds);
            })
            ->get();

        $subcontractors = Subcontractor::get();
        foreach ($subcontractors as $subcontractor) {
            dispatch(new CreateSubcontractorInvoice($subcontractor, $records, $this->startDate));
        }
    }
}
