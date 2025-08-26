<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Job;
use Illuminate\Console\Command;

class ExportStoreCodesMasterStores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:master_stores:codes {filename} {fms_column}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export store codes master stores';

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
        $brandIndex = 0;
        $storeNameIndex = 0;
        $fmsIndex = $this->argument('fms_column');
        $csvHeader = null;

        $lines = [];
        $fhandle = fopen(storage_path("master_lists/{$this->argument('filename')}"), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if (isset($csvLine[0]) && (trim($csvLine[0]) == 'Company Code'
                || trim($csvLine[0]) == 'Corp Store Unit No.'
                || trim($csvLine[0]) == 'Unit Number'
                || trim($csvLine[0]) == 'Unit #'
                || trim($csvLine[0]) == 'Store Type')) {
                $csvHeader = $csvLine;
            } elseif ($csvLine !== false) {
                $lines[] = $csvLine;
            }
        }
        fclose(($fhandle));

        $brandIndex = array_search('Brand', $csvHeader);
        $storeNameIndex = array_search('Store Name', $csvHeader);


        foreach ($lines as $line) {
            $name = trim($line[$brandIndex]) . ', ' . trim($line[$storeNameIndex]);
            $job = Job::where('name', "{$name}")->first();
            if (!$job) {
                $this->info('job not found  ' . $name);
            } else {
                Job::where('name',  "{$name}")->update(['store_code' => $line[$fmsIndex]]);
            }
        }
    }
}
