<?php

namespace App\Console\Commands\Fixes;

use Artisan;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class RetryRedisWithCondition extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:retry:conditional';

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

        $failedJobs = DB::table('failed_jobs')
            ->where('exception', 'like', "%xerophp%")
            ->where('exception', 'like', '%API rate limit%')
            ->where('failed_at', '>=', (new Carbon('2021-07-28 00:00:00'))->format('Y-m-d H:i:s'))
            ->get();

        foreach ($failedJobs as $failedJob) {
            Artisan::call('queue:retry', ['id' => [$failedJob->id]]);
            sleep(2); // add sleep in between failed jobs to add time 
        }
    }
}
