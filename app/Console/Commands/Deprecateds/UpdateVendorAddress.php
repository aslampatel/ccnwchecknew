<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Address;
use App\Models\Vendor;
use Illuminate\Console\Command;


/**
 * @depreacated
 */
class UpdateVendorAddress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendor:address:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Vendor Address';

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
        $vendors = Vendor::get();
        foreach ($vendors as $vendor) {
            if ($vendor->address_id == 1) {
                $address = Address::create([]);
                $vendor->address_id = $address->id;
                $vendor->save();
            }
        }
    }
}
