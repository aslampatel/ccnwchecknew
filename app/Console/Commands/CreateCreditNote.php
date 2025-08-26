<?php

namespace App\Console\Commands;

use App\Models\Job;
use App\Models\JobType;
use App\Models\Record;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateCreditNote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:credit:note {vendor_id} {month}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Credit Note {vendor_id} {month}';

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
        $dt = (Carbon::today());
        $dt->month = $this->argument('month');
        $start = $dt->copy()->startOfMonth();
        $end = $dt->copy()->endOfMonth();

        $vendor = Vendor::find($this->argument('vendor_id'));
        $records = Record::withTrashed()
            ->whereNotNull('deleted_at')
            ->whereDate('deleted_at', Carbon::today()->format('Y-m-d'))
            ->where('vendor_id', $vendor->id)
            ->whereIn('status', [Record::COMPLETE, Record::UPLOADED])
            ->whereDate('due_date', '>=', $start)
            ->whereDate('due_date', '<=', $end)
            ->get();

        foreach ($records as $record) {
            $job = Job::create([
                'price' => $record->price * -1,
                'name' => $record->job->name,
                'type' => "Credit Note for {$record->job->type} During {$start->copy()->format('F')}",
                'status' => Job::CANCELLED,
                'job_type_id' => '',
                'auto_complete' => 1,
                'is_credit_note' => 1,
                'job_type_id' =>  JobType::find(122)->id,
                'vendor_id' => $record->vendor_id,
                'first_service_date' => Carbon::today(),
                'round_id' => $record->job->round_id,
                'entity_id' => $record->job->entity_id,
                'company_id' => $record->job->company_id,
                'address_id' => $record->job->address_id,
            ]);

            $job->records()->create([
                'vendor_id' => $job->vendor->id,
                'due_date' => Carbon::today(),
                'price' => $job->price,
                'status' => 'complete',
                'date_complete' => Carbon::today()
            ]);
        }
    }
}
