<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Mail;

class TestCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'testCron:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command userd for schduler working test';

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
         $info = array(
            'name' => "Aslam"
        );
        Mail::send([], $info, function ($message){
            $message->to('munesh@symsafe.com.au', 'Symsafe')
                ->subject('Test email cron Mail from CCNW.');
            $message->from( "operations@ccnw.com.au", 'CCNNW');
        });

        \Log::info("Cron is working fine!");

    }
}
