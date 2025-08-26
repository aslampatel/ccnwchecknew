<?php

namespace App\Console\Commands\Refactoring;

use App\Models\Job;
use Illuminate\Console\Command;

class AddStoreAndLocationNamesInJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add:jobs:store_and_location_names';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Filled the jobs store and location names';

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
        $jobs = Job::get();
        foreach ($jobs as $job) {

            $nameChunks = collect(explode(',', $job->name));
            $storeName = trim($nameChunks->first());
            $locationName = implode(' ', $nameChunks->splice(1)->all());

            $job->location_name = $locationName;
            $job->store_name = $storeName;
            $job->save();
        }
    }
}
