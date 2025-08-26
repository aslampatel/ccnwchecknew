<?php

namespace App\Console\Commands;

use App\Models\Job;
use App\Models\Record;
use App\Repositories\Backend\JobRepository;
use App\Repositories\Backend\RecordRepository;
use Illuminate\Console\Command;

class SetJobIsCreditNote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:is_credit_note';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate Credit Note to use the new field';

    private $jobRepository;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->jobRepository = new JobRepository(new Job, new RecordRepository(new Record));
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $jobs = Job::where('type', "like", "%Credit note%")->get();
        foreach ($jobs as $job) {
            $job = $this->jobRepository->update($job, ['is_credit_note' => true]);
        }
    }
}
