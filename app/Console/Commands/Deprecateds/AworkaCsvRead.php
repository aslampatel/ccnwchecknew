<?php

namespace App\Console\Commands\Deprecateds;

use App\Jobs\Aworka\ReadAworkaJobCsv;
use App\Models\Company;
use Illuminate\Console\Command;

class AworkaCsvRead extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'read:csv:aworka {filename} {company_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync from Aworka CSV';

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
        $reader = new ReadAworkaJobCsv($this->argument('filename'), $company);
        dispatch($reader);
    }
}
