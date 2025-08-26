<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Faker\Factory;
use App\Models\Organisation;
use App\Models\Company;
use App\Models\Address;
use App\Models\Role;
use App\Models\User;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Vendor;
use App\Models\Subcontractor;
use App\Models\Job;
use App\Models\Offer;
use Recurr\Transformer\TextTransformer;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;
use Carbon\Carbon;
use Recurr\Rule;

class FullDataSeeder extends Seeder
{
    const OWNERS = 10;

    const ADMINS = 40;

    const MANAGERS = 20;

    const ORGANISATIONS = 10;

    const COMPANIES = 50;


    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // New Factory
        $faker = Factory::create();
        // Create an instance of the country service
        $countryService = new App\Http\Services\CountryService();
        // Create an instance of the currency service
        $currencyService = new App\Http\Services\CurrencyService();
        // Get the owner role
        $owner = Role::where('name', 'owner')->first();
        // Create 10 owners and attach an organisation to each one
        factory(User::class, self::OWNERS)->create()->each(function($user) use ($owner){
            // Attach the role
            $user->attachRole($owner);
            // Attach the organisation
            $user->organisations()->save(factory(Organisation::class)->make());
        });

        // Get the admin role
        $admin = Role::where('name', 'admin')->first();
        // Create 40 admins and attach each to a random organisation
        factory(User::class, self::ADMINS)->create()->each(function($user) use ($admin, $faker){
            // Get a random organisation
            $organisation = Organisation::find(mt_rand(1, self::ORGANISATIONS));
            // Attach the role
            $user->attachRole($admin);
            // Attach the organisation
            $user->organisations()->attach($organisation, ['is_active' => $faker->boolean]);
            // Create User invite
            $id = DB::table('invites')->insertGetId([
                'token' => sha1(uniqid((string)mt_rand(), TRUE)),
                'email' => $user->email,
                'user_id' => $user->id,
                'role_id' => $admin->id,
                'message' => $faker->sentence($nbWords = 10, $variableNbWords = true),
                'accepted_at' => $faker->dateTimeThisMonth($max = 'now', $timezone = date_default_timezone_get())
            ]);
            // Attach the invite the organisation
            $organisation->invites()->attach($id);
        });



        // Create 50 companies, add an address, and attach to organisation
        for ($i = 0; $i < self::COMPANIES; $i++) {
            // Get a random organisation
            $organisation = Organisation::find(mt_rand(1, self::ORGANISATIONS));
            // Create a company address
            $address = factory(Address::class)->create();
            // Create a company
            DB::table('companies')->insert([
                'organisation_id' => $organisation->id,
                'address_id'      => $address->id,
                'name'            => $faker->name,
                'country'         => $countryService->randomCountryCode(),
                'currency'        => $currencyService->randomCurrencyCode(),
                'abn'             => (string) $faker->randomNumber(9, $strict = true),
                'is_active'       => $faker->boolean,
            ]);
        }




        // Get the manager role
        $manager = Role::where('name', 'manager')->first();
        // Create 80 managers and attach each to a random company
        factory(User::class, self::MANAGERS)->create(['is_active' => $faker->boolean])->each(function($user) use ($manager, $faker){
            // Get a random company
            $company = Company::find(mt_rand(1, self::COMPANIES));
            // Attach the role
            $user->attachRole($manager);
            // Attach the companies to the managers
            $user->companies()->attach($company, ['is_active' => $faker->boolean]);
            // Create User invite
            $id = DB::table('invites')->insertGetId([
                'token' => sha1(uniqid((string)mt_rand(), TRUE)),
                'email' => $user->email,
                'user_id' => $user->id,
                'role_id' => $manager->id,
                'message' => $faker->sentence($nbWords = 10, $variableNbWords = true),
                'accepted_at' => $faker->dateTimeThisMonth($max = 'now', $timezone = date_default_timezone_get())
            ]);
            // Attach the invite the company
            $company->invites()->attach($id);
        });



        // Get all the users that are owners
        $owners = User::whereHas('roles', function($query) {
            $query->where('name', 'owner');
        })->get();

        // Attach a random company choice to every owner and admin
        foreach($owners as $owner) {
            // Get the organisations belonging to this owner
            $organisation = $owner->organisations->first();
            // Get the companies under the organisation
            $companies = $organisation->companies;
            // Get all the admins in the organisation
            $admins = $owner->organisations()->withUsersByRole(['admin'])->first()->users;
            // Select a random index
            $companyId = $companies->random()->id;
            // Attach a random company choice to each owner
            $owner->companyChoice()
                  ->create([
                      'company_id' => $companyId
                  ]);

            // Attach a random company choice to each admin
            foreach($admins as $admin) {
                $admin->companyChoice()
                      ->create([
                          'company_id' => $companyId
                      ]);
            }
        }


        // Get all the companies in the database
        $companies = Company::all();
        // Create clients
        foreach($companies as $company) {
            // Generate a random number of clients
            foreach(range(1, rand(2, 5)) as $i) {
                // Create a client address
                $address = factory(Address::class)->create();
                // Attach client to a company and address
                $company->clients()->create([
                    'name' => $faker->company,
                    'abn' => (string) $faker->randomNumber(9, $strict = true),
                    'is_active' => $faker->boolean,
                    'address_id' => $address->id,
                ]);
            }
        }



        // Get all the clients in the database
        $clients = Client::all();
        // Create client entities
        foreach($clients as $client) {
            // Generate a random number of entities
            foreach(range(1, rand(1, 5)) as $i) {
                // Create an entity address
                $address = factory(Address::class)->create();
                // Attach an entity to the client and address
                $client->entities()->create([
                    'name' => $faker->company,
                    'abn' => (string) $faker->randomNumber(9, $strict = true),
                    'is_active' => $faker->boolean,
                    'address_id' => $address->id,
                ]);
            }
        }

        // Create Frequency Rules
        foreach($companies as $company) {
            // Generate a random number of rules
            foreach(range(1, rand(1, 20)) as $i) {
                $freq = ['YEARLY', 'MONTHLY', 'WEEKLY', 'DAILY'][mt_rand(0, 3)];
                $interval = mt_rand(1, 10);
                $weekDays = array_slice(['MO', 'TU', 'WE', 'TH', 'FR', 'SA', 'SU'], mt_rand(0,3), mt_rand(3,6));
                $companyId = $company->id;

                // Create a new Rule object
                $rule = (new Rule())
                        ->setFreq($freq)
                        ->setByDay($weekDays)
                        ->setInterval($interval);

                $company->frequencyRules()->create([
                    'freq' => $freq,
                    'interval' => $interval,
                    'week_days' => $weekDays,
                    'text' => (new TextTransformer())->transform($rule)
                ]);
            }
        }



        // Get all the client entities in the database
        $entities = Entity::all();
        // Create jobs
        foreach($entities as $entity) {
            // Get the company
            $company = $entity->client->company;
            // Get all the vendors in this company
            $vendors = $company->vendors;
            // Get all the frequency rules of the company
            $frequencyRules = $company->frequencyRules;
            // Generate a random number of jobs
            foreach(range(1, rand(1, 5)) as $i) {
                // Select a random frequency Rule
                $frequencies = $frequencyRules->random($faker->numberBetween(1, $frequencyRules->count() - 1));
                // Create a job address
                $address = factory(Address::class)->create();
                // Attach a job to the entity and address
                $job = $entity->jobs()->create([
                    'company_id' => $entity->client->company->id,
                    'entity_id' => $entity->id,
                    'round_id' => null,
                    'address_id' => $address->id,
                    'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                    'name' => $faker->company,
                    'price' => $faker->randomNumber(6, $strict = true),
                    'type' => $faker->randomElement($array = array('Inside','Outside','Inside & Outside')),
                    'status' => $faker->randomElement($array = array ('new','active','cancelled', 'paused')),
                    'first_service_date' => $faker->dateTimeBetween($startDate = '-2 years', $endDate = '+2 years', $timezone = date_default_timezone_get())
                ]);

                foreach($frequencies as $frequency) {
                    $job->frequencyRules()->attach($frequency->id, [
                        'effective_from' => $faker->dateTimeBetween($startDate = 'now', $endDate = '+2 years', $timezone = date_default_timezone_get())
                    ]);
                }
            }
        }


        // Get the owner role
        $vendor = Role::where('name', 'vendor')->first();
        // Create Vendors
        foreach($companies as $company) {
            // Generate a random number of vendors
            foreach(range(1, mt_rand(1, 10)) as $i) {
                // Create a user record for every vendor
                $user = factory(User::class)->create(['is_active' => $faker->boolean]);
                // Create an address for every vendor
                $address = factory(Address::class)->create();
                // Attach the vendor role to the user
                $user->attachRole($vendor);
                // Create a vendor
                $company->vendors()->create([
                    'user_id' => $user->id,
                    'company_id' => $company->id,
                    'address_id' => $address->id,
                    'abn' => (string) $faker->randomNumber(9, $strict = true),
                    'is_active' => $faker->boolean,
                ]);
            }
        }

        // Get the subcontractor role
        $subcontractor = Role::where('name', 'subcontractor')->first();
        // Create Subcontractors
        foreach($companies as $company) {
            // Get all the vendors in this company
            $vendors = $company->vendors;
            // Generate a random number of subcontractors
            foreach(range(1, mt_rand(1, 10)) as $i) {
                // Create a user record for every subcontractor
                $user = factory(User::class)->create(['is_active' => $faker->boolean]);
                // Attach the subcontractor role to the user
                $user->attachRole($subcontractor);
                // Create a subcontractor
                Subcontractor::create([
                    'user_id' => $user->id,
                    'vendor_id' => $vendors->isNotEmpty() ? $vendors->random()->id : null,
                    'is_active' => $faker->boolean,
                ]);
            }
        }

        foreach($companies as $company) {
            // Get the vendors belonging to this company
            $vendors = $company->vendors->random($faker->numberBetween(1, (int) $company->vendors->count()));
            // Generate a random number of rounds for each company
            foreach(range(1, mt_rand(1, 5)) as $i) {
                // Create an address for every round
                $address = factory(Address::class)->create();
                // Create a round
                $company->rounds()->create([
                    'name' => $faker->name,
                    'company_id' => $company->id,
                    'address_id' => $address->id,
                    'vendor_id'  => $vendors->random()->id,
                    'status' => $faker->randomElement($array = array ('new','active','cancelled', 'paused'))
                ]);
            }
        }

        // Jobs to rounds
        foreach($companies as $company) {

            // Get all the vendors belonging to this company
            $vendors = $company->vendors()->where('is_active', true)->get();

            // Get a random number of jobs belonging to this company and shuffle
            $jobs = $company->jobs
                               ->random($faker->numberBetween(1, (int) $company->jobs->count()))
                               ->shuffle();

            // Get all the rounds in this company
            $rounds = $company->rounds;

            // attach a vendor to each job
            foreach($jobs as $job) {
                // $job->vendor_id = $vendors->isNotEmpty() ? $vendors->random()->id : null;
                $job->round_id = $rounds->random()->id;
                $job->save();
            }
        }

        // Offers
        foreach($companies as $company) {
            // Get a random number of vendors belonging to this company
            $vendors = $company->vendors->random($faker->numberBetween(1, (int) $company->vendors->count()));
            // Get a random number of rounds belonging to this company
            $rounds = $company->rounds->random($faker->numberBetween(1, (int) $company->rounds->count()));

            // Assign a random number of offers to this vendor
            foreach(range(1, mt_rand(1, 50)) as $i) {
                Offer::create([
                    'vendor_id' => $vendors->random()->id,
                    'round_id' => $rounds->random()->id,
                    'status' => $faker->randomElement( $array = array ('pending','accepted','rejected') ),
                ]);
            }
        }

        // Create upcoming job records for every job
        $jobs = Job::with('round', 'activeRule', 'nextApplicableRule')->get();

        foreach($jobs as $job) {
            // The rule used to generate the next job record
            $frequencyRule = $job->activeRule->first();

            // If the job does not have an active rule, use the next applicable rule
            if (!$frequencyRule) {
                $frequencyRule = $job->nextApplicableRule->first();
            }

            if (!$frequencyRule) {
                continue;
            }

            $start = $job->first_service_date > ($frequencyRule ? $frequencyRule->pivot->effective_from : null) ? $job->first_service_date : $frequencyRule->pivot->effective_from;

            // Create a Recurr Rule object
            $rule = (new Rule)->setStartDate(new Carbon($start))->setFreq($frequencyRule->freq)->setByDay($frequencyRule->week_days)->setInterval($frequencyRule->interval ?: (integer) 1);

            // A new array transformer instance
            $transformer = new ArrayTransformer();

            // A new time constraint object
            $constraint = new AfterConstraint(new Carbon($start), $inc = true);

            // Get the recurrence collection
            $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();

            // Get the next due job record date
            $next = $recurrenceCollection[0]->getStart()->format('Y-m-d');

            if ($job->round) {
                $vendorId = $job->round->vendor_id;
            } else {
                $vendorId = $job->vendor_id;
            }

            // Create the upcoming job record if it has not been created
            $job->records()->create([
                'vendor_id' => $vendorId,
                'due_date' => $next,
                'price' => $job->price,
            ]);
        }
    }
}
