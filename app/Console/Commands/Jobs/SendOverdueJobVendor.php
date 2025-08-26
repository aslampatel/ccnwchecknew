<?php

namespace App\Console\Commands\Jobs;

use App\Models\Record;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\SendOverdueJobsToVendor;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendOverdueJobVendor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:overdue:job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification for all overdue jobs without photo';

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
        $now = Carbon::now();
        $weekStartDate = $now->copy()->subDays(7)->startOfWeek(Carbon::MONDAY)->format('Y-m-d');
        $weekEndDate = $now->copy()->subDays(7)->endOfWeek(Carbon::SUNDAY)->format('Y-m-d');

        $records = Record::whereBetween('due_date', [$weekStartDate, $weekEndDate])
            ->where('status', Record::OVERDUE)
            ->whereDoesntHave('photos')
            ->with('job')
            ->get();

        $vendors = $records->groupBy('vendor_id');

        foreach ($vendors as $vendor_id => $overdueRecords) {
            $vendor = Vendor::find($vendor_id);
            if (isset($vendor) && isset($vendor->user)) {
                (new User())->fill(['email' => $vendor->user->email])->notify(new SendOverdueJobsToVendor($overdueRecords, $vendor));
            }
        }
    }
}
