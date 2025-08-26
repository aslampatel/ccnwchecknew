<?php

namespace App\Console\Commands\Importer;

use App\Importers\ImportJobs;
use App\Models\Company;
use App\Models\Job;
use Illuminate\Console\Command;

class ImportCsv extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:csv {filename} {company_id=1} {interior=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import Luxottica CSV';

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
        $company = Company::find($this->argument('company_id'));
        $lines = [];
        $fhandle = fopen(storage_path("imports/{$this->argument('filename')}"), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'CLIENT NAME' && $csvLine !== false) $lines[] = $csvLine;
        }
        fclose(($fhandle));

        foreach ($lines as $line) {
            $importJobs = new ImportJobs($line, $company);
            $importJobs->import($this->argument('interior') == '1' ? true : false);
        }
    }


    private function getStoreCodes()
    {
        $fhandle = fopen(storage_path("LuxotticaAUCodes.csv"), 'r');
        $lines = [];
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'Brand/Location') $lines[] = $csvLine;
        }
        fclose($fhandle);
        foreach ($lines as $line) {
            $jobs = Job::where('name', $line[0])->get();
            foreach ($jobs as $job) {
                $job->store_code = $line[1];
                $job->save();
            }
        }
    }
}
