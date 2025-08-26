<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Job;
use App\Services\AworkaRequest;

class GetNextJobAworka implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $job;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Job $job)
    {
        //
        $this->job = $job;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $request = new AworkaRequest();
        $res = $request->get("{$this->job->vendor->aworka_slug}/job_specs/{$this->job->aworka_slug}");

        $jobSpec = $res->job_spec;
        $nextDue = $jobSpec->next_due;

        if ($nextDue && strtolower(trim($jobSpec->status)) === 'active') {
            // create next job;
            $this->job->records()->create([
                'vendor_id' => $this->job->round ? $this->job->round->vendor_id : $this->job->vendor_id,
                'due_date' => \Carbon\Carbon::parse($nextDue)->format('Y-m-d'),
                'price' => $jobSpec->price->net,
                'status' => 'upcoming',
            ]);
        }
    }
}
