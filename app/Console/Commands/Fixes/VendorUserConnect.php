<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Organisation;
use App\Models\Role;
use App\Models\Vendor;
use Illuminate\Console\Command;

class VendorUserConnect extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:vendor:link {company_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Link Vendor User';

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
        $role = Role::where('name', 'vendor')->first();
        $organisation = Organisation::first();

        foreach ($vendors as $vendor) {
            $user = $vendor->user;
            $user->attachRole($role);
            $user->organisations()->attach($organisation->id);
            $user->companies()->attach($company->id);
        }
    }
}
