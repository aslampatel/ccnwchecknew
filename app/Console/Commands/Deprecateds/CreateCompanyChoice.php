<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Company;
use App\Models\Vendor;
use Illuminate\Console\Command;

class CreateCompanyChoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:company_choice {company_id=1}';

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
        $company = Company::find($this->argument('company_id'));
        $vendors = Vendor::whereHas('user')->where('company_id', $company->id)->get();

        foreach ($vendors as $vendor) {
            if (!$vendor->user->companyChoice) {
                $vendor->user->companyChoice()->create([
                    'company_id' => $company->id
                ]);
            }
        }
    }
}
