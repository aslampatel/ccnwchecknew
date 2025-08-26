<?php

namespace App\Console\Commands\Deprecateds;

use App\Jobs\CreatePastRecords;
use App\Models\Job;
use Illuminate\Console\Command;

class GeneratePastJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:past_jobs:records {filename}';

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
        $lines = [];
        $fhandle = fopen(storage_path($this->argument('filename')), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'Principal Client' && $csvLine !== false) $lines[] = $csvLine;
        }
        fclose(($fhandle));

        foreach ($lines as $line) {
            $id = end($line);
            $job = Job::find($id);
            if ($job) dispatch(new CreatePastRecords($job));
        }
    }
}
