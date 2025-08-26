<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;
use App\Notifications\SendVendorSchedule;
use App\Services\VendorSchedule\ExportVendorScheduleService;
use App\Services\VendorSchedule\VendorScheduleService;
use Notification;

class UpdateJobDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:job_dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update job dates';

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
        $vendors = Vendor::where('is_active', true)->where('is_using_app', false)->get();
        foreach ($vendors as $vendor) {

            $vendorScheduleService = new VendorScheduleService($vendor);
            $vendorScheduleService->createJobDates();

            $exportVendorScheduleService = new ExportVendorScheduleService($vendor);
            $filename = $exportVendorScheduleService->export();

            Notification::send($vendor->user, new SendVendorSchedule($vendor, $filename));
        }
    }
}
