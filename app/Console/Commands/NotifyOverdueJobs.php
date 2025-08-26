<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;
use App\Models\Job;
use App\Models\Notification;

class NotifyOverdueJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify-due-jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nontify dued jobs';


    protected $jobs;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }



    public function handle()
    {
        $this->jobs = Job::has('overdueRecords')->doesntHave('upcomingRecords')->get();
        foreach ($this->jobs as $job) {
            if (env('APP_ENV') == 'production') {
                // Create the notification
                $notification = Notification::create([
                    'recipient_id' => Vendor::find($job->vendor_id)->user_id,
                    'message' => 'Job overdue - ' . $job->name,
                    'notification_type_id' => 3, // 5 = new job, 4 = new round
                    'ref_id' => $job->id
                ]);
                $notification->notify();
            }
        }
    }
}
