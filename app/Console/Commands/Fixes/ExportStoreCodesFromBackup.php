<?php

namespace App\Console\Commands\Fixes;

use App\Models\Job;
use Illuminate\Console\Command;

class ExportStoreCodesFromBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'restore:store_codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore store codes';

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
        $fhandle = fopen(storage_path('store_codes/storecodes_job_from_august_before_fiasco.csv'), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'id' && $csvLine !== false) $lines[] = $csvLine;
        }
        fclose(($fhandle));


        foreach ($lines as $line) {
            /**
             * 0: id
             * 1: entity_id
             * 2: round_id
             * 3: company_id
             * 4: address_id
             * 5: vendor_id
             * 6: name
             * 7: type
             * 8: deleted_at
             * 9: created_at
             * 10: updated_at
             * 11: store_code
             */
            $id = $line[0];
            $storeCode = $line[11];
            $job = Job::withTrashed()->find($id);

            if ($job && empty($job->store_code)) {
                $this->info('Job id: ' . $job->id);
                // null or empty;
                $job->store_code = trim($storeCode);
                $job->save();
            }
        }
    }
}
