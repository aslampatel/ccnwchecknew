<?php

namespace App\Console\Commands;

use App\Models\RecordSummary;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SummariseVendorRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'summarise:records {--hot}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'To Summarise Vendor Records at EOM';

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
        $date = $this->option('hot') ? Carbon::today()->subMonth() : Carbon::today();
        foreach ($vendors as $vendor) {
            // get whatever the records are
            $records = $vendor->records()
                ->whereDate('due_date', '>=', $date->copy()->firstOfMonth())
                ->whereDate('due_date', '<=', $date->copy()->endOfMonth())
                ->with(['job.frequencyRules', 'vendor'])
                ->get()
                ->toJson();

            $recordSummary = RecordSummary::create([
                'dataset' => $records,
                'vendor_id' => $vendor->id
            ]);
        }
    }
}
