<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Vendor;
use App\Models\XeroToken;
use App\Services\VendorInvoice\XeroVendorContactService;
use Illuminate\Console\Command;

class SyncVendorToXero extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'xero:sync:vendors';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $vendores = Vendor::whereNull('xero_contact_id')->where('is_active','1')->get();
        foreach ($vendores as $vendor) {
            $this->info('vendor id: ' . $vendor->id);
            if (!$vendor->xero_contact_id) {
                $xeroContact = new XeroVendorContactService($vendor, XeroToken::latest()->first(), $vendor->company);
                $contact = $xeroContact->createContact();
            }
            sleep(2);
        }
    }
}
