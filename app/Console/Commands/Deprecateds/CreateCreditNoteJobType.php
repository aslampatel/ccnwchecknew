<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Company;
use App\Models\JobType;
use Illuminate\Console\Command;

class CreateCreditNoteJobType extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:job_type:credit_note';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Credit Note Job Type';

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
        $companies = Company::get();
        foreach ($companies as $company) {
            JobType::create([
                'job_type_name' => 'Credit Note',
                'type' => 'Credit Note',
                'company_id' => $company->id,
            ]);
        }
    }
}
