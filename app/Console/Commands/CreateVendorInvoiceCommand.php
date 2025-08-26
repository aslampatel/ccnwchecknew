<?php

namespace App\Console\Commands;

use App\Jobs\CreateVendorInvoice;
use App\Models\Client;
use App\Models\Record;
use App\Models\Vendor;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CreateVendorInvoiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:invoice:vendor';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Vendor Invoice';


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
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
        $vendors = Vendor::where('is_active','1')
        // ->where('id',2)
        ->get();
        //
        $start = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        // $this->info("Date:".$start);
        foreach ($vendors as $vendor) {
            $this->info('vendor ' . $vendor->id);
            dispatch(new CreateVendorInvoice($vendor, $start));
            // die;
        }
    }
}