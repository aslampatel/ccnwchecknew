<?php

namespace App\Console\Commands\Fixes;

use App\Jobs\UpdateXeroJob;
use App\Models\InvoiceJobRecord;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RemoveVictoriaJobsLineItemDoneEarly extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'removes:tanggle:victoria';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all line items from tanggling record of victoria completed by vendors before due date and lockdown. Thanks COVID';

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
        $records = Record::whereDate('due_date', '>=', (new Carbon('2020-08-05'))->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))
            ->whereHas('job', function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNull('is_credit_note')->orWhere('is_credit_note', false);
                })->where('type', '!=', 'General Cleaning')
                    ->whereHas('address', function ($q2) {
                        $q2->where('state', 'like', '%vic%');
                    });
            })->get();

        foreach ($records as $record) {
            $ijr = InvoiceJobRecord::where('record_id', $record->id)->where('job_id', $record->job->id)
                ->whereHas('invoice', function ($q) {
                    $q->whereDate('created_date', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'));
                })
                ->first();

            if ($ijr) {
                $invoice = $ijr->invoice;
                $ijr->delete();
                dispatch(new UpdateXeroJob($invoice, true));
            }
        }
    }
}
