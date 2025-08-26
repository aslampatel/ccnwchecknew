<?php

namespace App\Console;

use App\Console\Commands\AutocompleteUpdateJob;
use App\Console\Commands\CreateCreditNote;
use App\Console\Commands\Fixes\FixDeactivatedJobsByScript;
use App\Console\Commands\Fixes\FixRoundingServiceRun;
use App\Console\Commands\Fixes\UnpausedACTJobs;
use App\Console\Commands\Fixes\FixXeroNZLineItems;
use App\Console\Commands\Fixes\FullScanRecords;
use App\Console\Commands\Fixes\MoveUploadedToCompleted;
use App\Console\Commands\Fixes\RemoveDouble2Monthly;
use App\Console\Commands\FrequencyRules\SetRuleActive;
use App\Console\Commands\Invoices\RemoveAllInvoices;
use App\Console\Commands\Jobs\PauseAllVictoriaJobs;
use App\Console\Commands\Fixes\RetryRedisWithCondition;
use App\Console\Commands\Fixes\UnpausedVicAddNovemberRecord;
use App\Console\Commands\Fixes\UpdateOldV2PhotosTS;
use App\Console\Commands\Invoices\SendInvoiceToXero;
use App\Console\Commands\ScanRecordsSchedule;
use App\Console\Commands\SummariseVendorRecords;
use App\Console\Commands\UnpausedStateJobs;
use App\Console\Commands\UpdateJobDates;
use App\Console\Commands\UpdateXeroDueDates;
use App\Console\Commands\Jobs\PauseJobs;
use App\Console\Commands\Jobs\UnPauseJobs;
use App\Console\Commands\Jobs\SendChangeJobVendor;
use App\Console\Commands\Jobs\SendOverdueJobVendor;
use App\Console\Commands\UpcomingJobUpdate;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
        Commands\NotifyOverdueJobs::class,
        Commands\UpdateJob::class,
        Commands\InvoiceCommand::class,
        Commands\UpdateInvoiceCommand::class,
        Commands\CreateSubcontractorInvoiceCommand::class,
        Commands\CreateVendorInvoiceCommand::class,
        Commands\CountMonthlyJobOccurances::class,
        Commands\CountMonthlyJobOccurancesUpdate::class,
        Commands\CompleteJob::class,
        Commands\CountNextMonthJobOccurances::class,
        Commands\UpdateVendorChargeRate::class,
        Commands\SyncXeroContacts::class,
        Commands\SendInvoiceCommand::class,
        Commands\MissedJobLimit::class,
        Commands\MakeNextJobForMissed::class,
        Commands\JobMissedUpdate::class,
        Commands\DeletedMissedRecord::class,
        Commands\DeletedMissedCompletedRecord::class,
        Commands\RecordChargeRate::class,
        Commands\SyncVendorToXero::class,
        Commands\CheckOverdueRecords::class,
        Commands\Importer\ImportCsv::class,

        // disaster invoices;
        Commands\MakeClientInvoice::class,
        Commands\MakeEntityInvoice::class,

        Commands\FrequencyRules\SetActiveRule::class,
        SetRuleActive::class,
        // Commands\FrequencyRules\FixRuleActives::class,


        // fixes
        // Commands\Fixes\FixBadDueDates::class,
        Commands\Fixes\MoveLuxoticcaToAugust::class,


        // vendor invoices
        Commands\VendorInvoice\ResetAllVendorInvoices::class,

        // new queue to run all records 
        Commands\RunRecordQueue::class,

        Commands\RemoveUpcomingRecordsPaused::class,
        Commands\FillCompletedJobsThisMonth::class,

        Commands\SetJobIsCreditNote::class, // credit note stuff
        // Commands\RemoveAllInvoices::class,
        // new queue to run all records 
        Commands\RunVendorQueue::class,

        // fixes
        FullScanRecords::class,
        RemoveAllInvoices::class,
        PauseAllVictoriaJobs::class,
        RetryRedisWithCondition::class,
        // SendInvoiceLaterEmailCommand::class,
        SendInvoiceToXero::class,
        AutocompleteUpdateJob::class,
        ScanRecordsSchedule::class,
        CreateCreditNote::class,
        UnpausedStateJobs::class,
        MoveUploadedToCompleted::class,
        // RemoveVictoriaJobsLineItemDoneEarly::class,
        UpdateXeroDueDates::class,
        // FixDoubleDatesRecordSeptember::class,
        // CreateNextRecordForFridayDelete::class,
        // AddStoreAndLocationNamesInJob::class,
        // ExportStoreCodesFromBackup::class
        RemoveDouble2Monthly::class,
        UnpausedVicAddNovemberRecord::class,
        FixXeroNZLineItems::class,
        Commands\TestForecast::class,
        Commands\UpcomingJobUpdate::class,

        UpdateOldV2PhotosTS::class, // fixes v2 photos that uses wrong old date,
        // UnpausedACTJobs::class,
        // CreateCreditNoteJobsCanberra::class
        // CreateCreditNotesFortnightJobsDecember::class
        // FixDeactivatedJobsByScript::class,
        SummariseVendorRecords::class,
        FixRoundingServiceRun::class,
        UpdateJobDates::class,
        PauseJobs::class,
        UnPauseJobs::class,
        SendChangeJobVendor::class,
        SendOverdueJobVendor::class,
        //Month End Day Commands
        Commands\CountMonthlyEndJobOccurances::class,
        Commands\RecordMonthEndDeleted::class,
        //email sent again
        Commands\InvoiceSendagain::class,
        Commands\TestCron::class,
        

    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('aworka:sync')->cron('* */3 * * *');

        $schedule->command('update:job')->dailyAt('18:35');
        $schedule->command('update:job:autocomplete')->dailyAt('00:01');
        $schedule->command('complete:job')->dailyAt('00:10'); // for completing job that is uploaded 2 days ago
        $schedule->command('upcomingjob:update')->dailyAt('08:00'); // upcoming job record create
        //$schedule->command('notify-due-jobs')->dailyAt('10:00');

        // create new vendor rate
       // $schedule->command('update:vendor:charge_rate')->dailyAt('00:00');
      //  $schedule->command('update:vendor:charge_rate')->dailyAt('12:00'); // the second run of the day
      //===================== month end process code ============================================
       $schedule->command('count:jobs:occurancesupdate')->dailyAt('05:30'); // daily count occurances
       $schedule->command('jobmissed:update')->monthlyOn(1,'00:05'); // Month end run of the day
       $schedule->command('update:vendor:charge_rate')->monthlyOn(1,'00:20'); // Month end run of the day
       $schedule->command('record:charge_rate')->monthlyOn(1,'00:45'); // Month end run of the day
       $schedule->command('count:jobs:occurances')->monthlyOn(1,'01:00'); // Month end occurances
       $schedule->command('create:invoice')->monthlyOn(1,'02:30'); // Month end run of the day
       //Invoice Sent email to customer
       $schedule->command('invoice:send')->monthlyOn(1,'10:00'); // Month end run of the day
       //Invoice sent to  xero
       $schedule->command('send:invoices:xero')->monthlyOn(1,'11:00'); // Month end run of the day
       $schedule->command('send:invoices:xero')->monthlyOn(1,'11:30'); // Month end run of the day
       $schedule->command('send:invoices:xero')->monthlyOn(1,'12:00'); // Month end run of the day
       $schedule->command('send:invoices:xero')->monthlyOn(1,'12:30'); // Month end run of the day
       //vendor invoice sent
       $schedule->command('xero:sync:vendors')->monthlyOn(1,'16:45'); // Month end run of the day
       $schedule->command('create:invoice:vendor')->monthlyOn(1,'18:00'); // Month end run of the day
      //===================== end process code ============================================

    //    $schedule->command('create:invoice')->monthlyOn(1,'02:00'); // Month end run of the day
        // Invoice function. 
      /*  $schedule->command('create:invoice')->dailyAt('19:00')->when(function () {
            return Carbon::now()->endOfMonth()->isToday();
        });*/

       // $schedule->command('create:invoice:vendor')->monthlyOn(1, '06:00');

        // need to seed the job occurances;
        // $schedule->command('count:jobs:occurances')->everyThirtyMinutes(); // run this daily


         //$schedule->command('count:jobs:next_occurances')->monthlyOn(1, '00:00');


        // make all jobs that are not completed or uploaded to be missed at 6 pm
        $schedule->command('job:missed:it')->dailyAt('18:30')->when(function () {
            return Carbon::now()->endOfMonth()->isToday();
        });
        // update:missedjob remove missed record last 3 month in db
       /*  $schedule->command('update:missedjob:record')->when(function () {
            return Carbon::now()->endOfMonth()->isToday();
        }); */

        // create last month charge rate in the beginning of each new month
       // $schedule->command('record:charge_rate')->monthlyOn(1, '00:00');

        $schedule->command('check:records:overdue')->dailyAt('00:15'); // command to make job to be missed from overdue
        $schedule->command('job:frequency_rules:activating')->dailyAt('01:00'); // activate the future job

        // run record queue everyday
        $schedule->command('record:queue:run')->dailyAt('00:30');

        // run vendor queue everyday
        $schedule->command('vendor:queue:run')->dailyAt('11:55');

        $schedule->command('summarise:records')->dailyAt('23:55')->when(function () {
            return Carbon::now()->endOfMonth()->isToday();
        });

        // send schedule for vendor not using app
        $schedule->command('update:job_dates')->monthlyOn(1, '03:00');

        $schedule->command('unpause:jobs:date')->dailyAt('01:00'); // activate all jobs by end pause date
        $schedule->command('pause:jobs:date')->dailyAt('01:00'); // pause all jobs by start pause date 
        $schedule->command('send:change:vendor')->dailyAt('17:00'); // send email to vendor

        $schedule->command('send:overdue:job')->weekly()->mondays()->at('08:00'); // send overdue jobs without photos

        // $schedule->command('testCron:cron')->dailyAt('18:00'); // send email to test cron working
    }

    /**
     * Register the Closure based commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        require base_path('routes/console.php');
    }
}
