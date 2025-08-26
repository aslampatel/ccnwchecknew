<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Address;
use App\Models\Job;
use App\Models\Round;
use Illuminate\Console\Command;

class UpdateJobAddress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:job:address';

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

        //  update job and round address
        $this->info('Update Job Addresses');
        $jobs = Job::get();
        foreach ($jobs as $job) {
            $address = $job->address;
            $copyAddress = Address::create($address->toArray());
            $job->address_id = $copyAddress->id;
            $job->save();
        }

        $this->info('Update Round Addresses');
        $rounds = Round::get();
        foreach ($rounds as $round) {
            $address = $round->address;
            $copyAddress = Address::create($address->toArray());
            $round->address_id = $copyAddress->id;
            $round->save();
        }
    }
}
