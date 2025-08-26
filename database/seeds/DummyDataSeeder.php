<?php

use Illuminate\Database\Seeder;
use App\Http\Requests\InviteCreate;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Invite;
use App\Models\Notification;
use App\Models\Company;
use App\Models\Record;
use App\Models\Round;
use App\Models\Job;
use App\Models\JobType;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorInvoice;
use App\Models\VendorInvoiceJobRecord;
use App\Models\ChatMessage;
use App\Models\Client;
use App\Events\InviteCreated;
use App\Models\Address;
use App\Models\Invoice;
use App\Models\Entity;
use App\Models\InvoiceJobRecord;
use App\Models\FrequencyRuleJob;
use App\Models\FrequencyRule;
use App\Captya\Transformers\InviteTransformer;
use App\Events\SendNotification;
use Carbon\Carbon;
use GuzzleHttp\Exception\GuzzleException;
use Spatie\Geocoder\Geocoder;
use App\Models\AworkaCategoryType;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $defaultAddress = Address::create(['address_line_1' => 'default st', 'country_code' => 'AU']);
        // Get the owner role
        $owner = App\Models\Role::where('name', 'owner')->first();

        // Create the organisation owner
        $user = App\Models\User::create([
            'first_name' => 'Aworka',
            'last_name' => 'Data',
            'email' => 'ben@ccnw.com.au',
            'is_active' => 1,
            'phone' => '123456789',
            'password' => bcrypt('secret'),
            'remember_token' => str_random(10),
        ]);

        // Attach the owner role to the user
        $user->attachRole($owner->id);

        // Attach the organisation to the user (owner)
        $user->organisations()->create([
            'name' => 'Clearchoice Nationwide',
            'is_active' => true,
        ]);

        // Get this owner's organisation (Clearchoice Nationwide)
        $organisation = $user->organisations->first();

        // Create the Clearchoice AU and attach to Clearchoice Nationwide
        $company1 = $organisation->companies()->create([
            'name' => 'Clearchoice AU',
            'address_id' => $defaultAddress->id,
            'country' => 'AU',
            'currency' => 'AUD',
            'abn' => (string) '123456789',
            'website' => 'ccnw.com.au',
            'contact_email' => 'ben@ccnw.com.au.sandbox',
            'phone' => '123456789',
            'fax' => '123456789',
            'bank_bsb' => '062 251',
            'bank_acc_no' => '10135552',
            'fax' => '123456789',
            'is_active' => true,
            'xero_consumer_key' => 'LPPZERL6XTHJRIHRC7IUITL6BUYV0U',
            'xero_consumer_secret' => 'EL5GTZB8YR1JGLKHZCVLRKRSQQ6TRG',
            'tax' => 10,
            'acc_no' => '123456789',
        ]);

        // Create the Clearchoice NZ and attach to Clearchoice Nationwide
        $company2 = $organisation->companies()->create([
            'name' => 'Clearchoice NZ',
            'address_id' => $defaultAddress->id,
            'country' => 'NZ',
            'currency' => 'NZD',
            'abn' => (string) '123456789',
            'website' => 'ccnw.com.au',
            'contact_email' => 'ben@ccnw.com.au.sandbox',
            'phone' => '123456789',
            'fax' => '123456789',
            'bank_bsb' => '062 251',
            'bank_acc_no' => '10135552',
            'is_active' => true,
            'xero_consumer_key' => 'NH5KECNTIUGCSH9D9XC2VAOQWHRQDZ',
            'xero_consumer_secret' => 'Q0TNXIBMNXHQNKFST7UU1A1E0B8KIZ',
            'tax' => 10,
            'acc_no' => '123456789',
        ]);

        foreach (User::get() as $userTemp) {
            DB::table('company_user')->insert([
                'user_id' => $userTemp->id,
                'company_id' => 1,
                'is_active' => 1
            ]);
            DB::table('company_choices')->insert([
                ['user_id' => $userTemp->id, 'company_id' => 1]
            ]);
            if ($userTemp->id != 8) {
                DB::table('organisation_user')->insert([
                    'user_id' => $userTemp->id,
                    'organisation_id' => 1
                ]);
            }
        }

        DB::table('company_user')->insert([
            ['user_id' => $user->id, 'company_id' => $company1->id, 'is_active' => 1],
            ['user_id' => $user->id, 'company_id' => $company2->id, 'is_active' => 1]
        ]);

        DB::table('company_choices')->insert([
            ['user_id' => $user->id, 'company_id' => $company1->id]
        ]);

        DB::table('regional_review_questions')->insert([
            'org_id' => 1,
            'question_one' => 'Who?',
            'question_two' => 'What?',
            'question_three' => 'Where?',
            'question_four' => 'When?',
            'question_five' => 'Why?',
        ]);

        // Create frequency Rules set up
        // for ($i = 1; $i <= App\Models\Company::count(); $i++) {
        //     DB::table('frequency_rules')->insert([
        //         ['freq' => 'WEEKLY',  'interval' => 1, 'week_days' => 'a:1:{i:0;s:2:"MO";}', 'company_id' => $i, 'text' => 'weekly on Monday'],
        //         ['freq' => 'WEEKLY',  'interval' => 2,    'week_days' => 'a:1:{i:0;s:2:"MO";}', 'company_id' => $i, 'text' => 'every 2 weeks on Monday'],
        //         ['freq' => 'MONTHLY', 'interval' => 1, 'week_days' => null, 'company_id' => $i, 'text' => 'monthly'],
        //         ['freq' => 'MONTHLY', 'interval' => 3,    'week_days' => null, 'company_id' => $i, 'text' => 'every 3 months'],
        //         ['freq' => 'FORTNIGHTLY', 'interval' => 1,    'week_days' => null, 'company_id' => $i, 'text' => 'every first week in a forthnight'],
        //         ['freq' => 'FORTNIGHTLY', 'interval' => 1,    'week_days' => null, 'company_id' => $i, 'text' => 'every last week in a forthnight'],
        //         ['freq' => 'MONTHLY', 'interval' => 2,    'week_days' => null, 'company_id' => $i, 'text' => '2 monthly 3rd week'],
        //         ['freq' => 'MONTHLY', 'interval' => 6,    'week_days' => null, 'company_id' => $i, 'text' => '6 monthly 3rd week'],
        //         ['freq' => 'MONTHLY', 'interval' => 7,    'week_days' => null, 'company_id' => $i, 'text' => '7 monthly 3rd week'],
        //         ['freq' => 'MONTHLY', 'interval' => 7,    'week_days' => null, 'company_id' => $i, 'text' => '7 monthly 4th week'],
        //         ['freq' => 'YEARLY', 'interval' => 1,    'week_days' => null, 'company_id' => $i, 'text' => 'Yearly'],
        //     ]);
        // }
        // Create Client
        $client = Client::create([
            'company_id' => 1,
            'name' => 'Fake Client',
            'slug' => 'fake_client' . '-' . rand(),
            'abn' => '0',
            'is_active' => 1,
            'address_id' => 1,
            'aworka_slug' => '',
            'acc_email' => 'tmm@2mm.io'
        ]);

        // to changed in future
        // for ($vendorCounter = 0; $vendorCounter < 134; $vendorCounter++) {
        //     // for ($vendorCounter = 0; $vendorCounter < 3; $vendorCounter++){
        //     self::getAworkaData($vendorCounter);
        // }
        // self::getAworkaData(0);
        // self::getAworkaData(1);
        // self::getAworkaData(3);
        // self::getAworkaData(18);

        foreach (User::get() as $userTemp) {
            if ($userTemp->id <= 7) {
                DB::table('client_user')->insert(array(
                    ['client_id' => 1, 'user_id' => $userTemp->id, 'is_active' => 1]
                ));
            }
        }

        // Set up reviews
        // DB::table('client_user')->insert(array(
        //     ['client_id' => 1, 'user_id' => 7, 'is_active' => 1]
        // ));

        // DB::table('reviewers')->insert(array(
        //     ['user_id' => 7, 'job_id' => 1, 'client_id' => 1]
        // ));

        foreach (User::get() as $userTemp) {
            if ($userTemp->id > 8) {
                DB::table('organisation_user')->insert([
                    'user_id' => $userTemp->id,
                    'organisation_id' => 1
                ]);
            }
        }
    }

    public function paginationConstructor($client, $aworkaSeedData, $url, $attribute)
    {
        $this->command->info($url);
        $data = $aworkaSeedData->$attribute;
        $this->command->info('first seed');
        $total = $aworkaSeedData->meta->total;
        $this->command->info('total ' . $total);
        $perPage = $aworkaSeedData->meta->per_page;
        $this->command->info('per page ' . $perPage);

        $totalPage = intdiv($total, $perPage);
        $totalPage += ((($total / $perPage) - $totalPage) > 0) ? 1 : 0;

        $this->command->info('total page ' . $totalPage);
        if ($totalPage > 1) {
            for ($i = 2; $i <= $totalPage; $i++) {
                if ($attribute == 'job_specs') {
                    $result = $client->get($url . '?page=' . $i);
                    $akaJobs = json_decode($result->getBody())->job_specs;
                    $this->command->info('seed job spec for page ' . $i);
                    if (!empty($akaJobs)) {
                        $data = array_merge($data, $akaJobs);
                    }
                } else if ($attribute == 'rounds') {
                    $result = $client->get($url . '&page=' . $i);
                    $akaRounds = json_decode($result->getBody())->rounds; // Maximum 50 rounds, but should be about to get more
                    $this->command->info('seed round for page ' . $i);
                    if (!empty($akaRounds)) {
                        $data = array_merge($data, $akaRounds);
                    }
                } else if ($attribute == 'customers') {
                    $result = $client->get($url . '&page=' . $i);
                    $akaClients = json_decode($result->getBody())->customers; // Maximum 50 rounds, but should be about to get more
                    $this->command->info('seed client for page ' . $i);

                    if (!empty($akaClients)) {
                        $data = array_merge($data, $akaClients);
                    }
                }
                // preventing 503 error on Aworka
                sleep(1);
            }
        }

        return $data;
    }

    // Get Aworka Data
    public function getAworkaData($vendorNo = 0)
    {
        $vendorRole = App\Models\Role::where('name', 'vendor')->first();
        $caRole = App\Models\Role::where('name', 'client-admin')->first();

        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => '66fac6e3064ea1634b062480c25316fa9cadded6541de5df2001800130668f48',    // The client ID assigned to you by the provider
            'clientSecret'            => 'd2f7eecc3373d9726a18882791baf94b6171d895252ae41789dbd81e3837f064',   // The client password assigned to you by the provider
            'redirectUri'             => 'http://captya.2mm.io',
            'urlAuthorize'            => 'https://app.aworka.com/oauth/authorize',
            'urlAccessToken'          => 'https://app.aworka.com/oauth/token',
            'urlResourceOwnerDetails' => ''
        ]);

        try {
            // Try to get an access token using the resource owner password credentials grant.
            $accessToken = json_decode(json_encode($provider->getAccessToken('password', [
                'username' => 'receivable@ccnw.com.au',
                'password' => 'ccnwpword1'
            ])));

            var_dump($accessToken);

            $client = new \GuzzleHttp\Client(['headers' => ['Authorization' => 'Bearer ' . $accessToken->access_token, 'Accept' => 'application/json']]); //GuzzleHttp\Client
            $result = $client->get('https://app.aworka.com/api/v1/vendors');

            $akaVendors = json_decode($result->getBody())->vendors;

            $akaVendor = $akaVendors[$vendorNo];

            // User::find(1)->update(['first_name' => count($akaVendors)]);

            // Create Vendors
            $user = User::where('email', $akaVendor->id . '.vendor@aworka.io')->first();
            if (!isset($user)) {
                $user = User::create([
                    'first_name' =>  'Aworka vendor',
                    'last_name' => $akaVendor->name,
                    'email' => $akaVendor->id . '.vendor@aworka.io',
                    'password' => \Hash::make('secret'),
                    'is_active' => 1
                ]);

                DB::table('company_user')->insert([
                    'user_id' => $user->id,
                    'company_id' => 1,
                    'is_active' => 1
                ]);

                DB::table('company_choices')->insert([
                    ['user_id' => $user->id, 'company_id' => 1]
                ]);
                $user->attachRole($vendorRole);
            }

            $this->command->info('User: ' . $user->email . ' created.');

            // $address = Address::create(['address_line_1' => 'default st', 'country_code' => 'AU']);
            $address = Address::find(1);
            $vendor = Vendor::where('aworka_slug', $akaVendor->id)->first();
            if (!isset($vendor)) {
                $vendor = Vendor::create([
                    'aworka_slug' => $akaVendor->id,
                    'user_id' => $user->id,
                    'company_id' => 1,
                    'address_id' => $address->id,
                    'is_active' => 1,
                    'rate' => preg_replace('/[^0-9\-]/', '', $akaVendor->charge_rate),
                    'rate_plus' => preg_replace('/[^0-9\-]/', '', $akaVendor->charge_rate_calc),
                    'gst' => isset($akaVendor->tax_rate) ? 1 : 0
                ]);
            }

            $jobSpecsUrl = 'https://app.aworka.com/api/v1/vendors/' . $vendor->aworka_slug . '/job_specs';
            $result = $client->get($jobSpecsUrl);
            $akaJobs = json_decode($result->getBody());
            $akaJobs = $this->paginationConstructor($client, $akaJobs, $jobSpecsUrl, 'job_specs');

            $roundsUrl = 'https://app.aworka.com/api/v1/vendors/' . $vendor->aworka_slug . '/rounds?per_page=50';
            $result = $client->get($roundsUrl);
            $akaRounds = json_decode($result->getBody()); // Maximum 50 rounds, but should be about to get more
            $akaRounds = $this->paginationConstructor($client, $akaRounds, $roundsUrl, 'rounds');


            $customersUrl = 'https://app.aworka.com/api/v1/vendors/' . $vendor->aworka_slug . '/customers?per_page=50';
            $result = $client->get($customersUrl);
            $akaClients = json_decode($result->getBody()); // Maximum 50 rounds, but should be about to get more
            $akaClients = $this->paginationConstructor($client, $akaClients, $customersUrl, 'customers');
            // return parent::respond($akaClients);

            // Create Rounds
            foreach ($akaRounds as $akaRound) {
                // Create Round
                $round = Round::where('aworka_slug', $akaRound->id)->first();
                $address = Address::where('address_line_1', $akaRound->name)->first();

                if (!isset($address)) {
                    $address = Address::create(['address_line_1' => $akaRound->name, 'country_code' => 'AU']);
                    // Create an address for the vendor
                    //$client = new \GuzzleHttp\Client();

                    //$geocoder = new Geocoder($client);

                    //$latlng = $geocoder->getCoordinatesForAddress($address->address_line_1, 'AIzaSyBiWwrzVUWamkVe3pSuIU8h5vRMOm08Yvg');

                    //$address->lat = $latlng['lat'];
                    //$address->lng = $latlng['lng'];

                    $address->save();
                }

                if (!isset($round)) {
                    $round = Round::create([
                        'name' =>  $akaRound->name, // Aworka Round Name?
                        'status' => 'active',
                        'company_id' => 1,
                        'address_id' => $address->id,
                        'vendor_id' => $vendor->id,
                        'aworka_slug' => $akaRound->id
                    ]);
                }
            }
            $this->command->info('Rounds created');


            // Create Clients
            foreach ($akaClients as $akaClient) {
                //Create address
                $addressLine = '';
                if (!is_array($akaClient->contact->address)) {
                    $addressLine .= $akaClient->contact->address;
                } else {
                    foreach ($akaClient->contact->address as $address) $addressLine .= $address . ' ';
                }

                $address = Address::where('address_line_1', $addressLine)->first();
                if (!isset($address)) {
                    $address = Address::create(['address_line_1' => $akaRound->name, 'country_code' => 'AU']);
                    // Create an address for the client
                    //$client = new \GuzzleHttp\Client();

                    //$geocoder = new Geocoder($client);

                    //$latlng = $geocoder->getCoordinatesForAddress($address->address_line_1, 'AIzaSyBiWwrzVUWamkVe3pSuIU8h5vRMOm08Yvg');

                    //$address->lat = $latlng['lat'];
                    //$address->lng = $latlng['lng'];

                    $address->save();
                }

                // Set email
                isset($akaClient->contact->email) ? $email = $akaClient->contact->email : $email = '';

                // Create Client
                $client = Client::where('aworka_slug', $akaClient->id)->first();
                if (!isset($client)) {
                    isset($akaClient->contact->company) ? $clientName = $akaClient->contact->company : $clientName = 'No name';
                    $client = Client::create([
                        'company_id' => 1,
                        'name' => $clientName,
                        'slug' => $clientName . '-' . rand(),
                        'abn' => '0',
                        'is_active' => 1,
                        'address_id' => $address->id,
                        'aworka_slug' => $akaClient->id,
                        'acc_email' => $email . '.sandbox'
                    ]);

                    // Create Client Admin
                    // $caUser = User::where('email', $email . '.sandbox')->first();
                    // if (!isset($caUser)){
                    //     $caUser = User::create([
                    //         'first_name' =>  'Aworka CA',
                    //         'last_name' => $clientName,
                    //         'email' => $email . '.sandbox',
                    //         'password' => \Hash::make('secret'),
                    //         'is_active' => 1
                    //     ]);
                    //     DB::table('company_user')->insert([
                    //         'user_id' => $caUser->id,
                    //         'company_id' => 1,
                    //         'is_active' => 1
                    //     ]);
                    //     $caUser->attachRole($caRole);

                    //     DB::table('client_user')->insert(array(
                    //         ['client_id' => $client->id, 'user_id' => $caUser->id, 'is_active' => 1]
                    //     ));
                    // }



                }

                // Create Entity
                $entity = Entity::where('client_id', $client->id)->first();
                if (!isset($entity)) {
                    $entity = Entity::create([
                        'client_id' => $client->id,
                        'name' => $client->name,
                        'abn' => $client->abn,
                        'address_id' => $address->id,
                        'is_active' => 1
                    ]);
                }

                if (DB::table('client_user')->where('client_id', $client->id)->where('user_id', $vendor->user->id)->first() === null) {
                    DB::table('client_user')->insert(array(
                        ['client_id' => $client->id, 'user_id' => $vendor->user->id, 'is_active' => 1]
                    ));
                }
            }
            $this->command->info('Clients created');
            // $this->command->info('Client ID: ' . $client->id . ' VendorUSER ID: ' . $vendor->user->id);


            $this->command->info('Creating Jobs');
            // Create Jobs
            foreach ($akaJobs as $akaJob) {

                if (strtolower($akaJob->status) != "active") {
                    continue;
                }

                $round = Round::where('aworka_slug', $akaJob->round_id)->first();
                $this->command->info('Fetching Client based on Aka Job Customer ID');

                $client = Client::where('aworka_slug', $akaJob->customer_id)->first();

                if (empty($client)) {

                    $this->command->info('Client with aworka_slug (akaJob->customer_id): ' . $akaJob->customer_id . '. is not found. Consult this manually');
                    \Log::debug(json_encode($akaJob));
                    \Log::warning('Client with aworka_slug (akaJob->customer_id): ' . $akaJob->customer_id . '. is not found. Consult this manually');
                    continue;
                }

                $this->command->info('Fetching Entity based on Client ID');
                $entity = Entity::where('client_id', $client->id)->first();
                // $this->command->info('1');

                if (isset($round)) {
                    //Create address
                    $addressLine = '';

                    if ($akaJob->location == 'customer_address') {
                        $address = Address::find($entity->address_id);
                    } else {
                        if (is_array($akaJob->location->contact->address)) {
                            foreach ($akaJob->location->contact->address as $address) $addressLine .= $address . ' ';
                        } else {
                            $addressLine = $akaJob->location->contact->address;
                        }

                        $address = Address::where('address_line_1', $addressLine)->first();
                    }

                    if (!isset($address)) $address = Address::find(1);

                    // $this->command->info('2');
                    $notes = null;

                    $this->command->info('Value Transforming');

                    if (isset($akaJob->description)) {
                        $desc = $akaJob->description;
                    } else {
                        $desc = "Incomplete Aworka Data.";
                        $notes = "Data recorded in Aworka contains malformed or doesn't contain any description";
                    }

                    if (is_array($desc)) {

                        foreach ($akaJob->description as $description) {
                            if ((strpos(strtolower($description), 'outside') !== false)) {
                                $desc = 'outside';
                                $notes = "Data recorded in Aworka is an array. " . implode(', ', ($akaJob->description));
                                break;
                            } else if ((strpos(strtolower($description), 'inside') !== false)) {
                                $desc = "inside";
                                $notes = "Data recorded in Aworka is an array. " . implode(', ', ($akaJob->description));
                                break;
                            } else {
                                $desc = "Incomplete Aworka Data.";
                                $notes = "Data recorded in Aworka contains malformed or doesn't contain any description";
                            }
                        }
                    }

                    $aworkaType = AworkaCategoryType::where('aworka_task', $desc)->first();
                    // check for the type from the CSV Aworka document
                    if (!is_null($aworkaType)) {
                        // recorded in the CSV Aworka document
                        $type = JobType::where('job_type_name', $aworkaType->aworka_type . ' - ' . $desc)->where('company_id', 1)->first();

                        if (is_null($type)) {
                            $contains = str_contains(strtolower($desc), ['exterior', 'external', 'outside']);
                            if ($contains) {
                                $typename = 'Outside';
                            } else {
                                $typename = 'Inside';
                            }
                            var_dump($typename);
                            var_dump($desc);
                            $type = JobType::create([
                                'job_type_name' => $aworkaType->aworka_type . ' - ' . $desc,
                                'company_id' => 1,
                                'type' => $typename
                            ]);
                        }
                    } else {
                        $type = JobType::where('job_type_name', $desc)->where('company_id', 1)->first();
                        if (is_null($type)) {
                            $contains = str_contains(strtolower($desc), ['exterior', 'external', 'outside']);
                            if ($contains) {
                                $typename = 'Outside';
                            } else {
                                $typename = 'Inside';
                            }
                            var_dump($typename);
                            var_dump($desc);
                            $type = JobType::create([
                                'job_type_name' => $typename . ' - ' . $desc,
                                'company_id' => 1,
                                'type' => $typename,
                            ]);
                        }
                    }


                    $job = Job::where('aworka_slug', $akaJob->id)->first();

                    if (!isset($job)) {
                        var_dump($type->job_type_name);
                        isset($akaJob->location->contact->company) ? $jobName = $akaJob->location->contact->company : $jobName = $client->name;

                        // $this->command->info('3');
                        if (isset($akaJob->price->net)) {
                            $akaJobPrice = $akaJob->price->net;
                        } else if (isset($akaJob->price->gross)) {
                            $akaJobPrice = $akaJob->price->gross;
                        } else {
                            $akaJobPrice = null;
                        }
                        $this->command->info('Creating Job based on the given details');
                        $job = Job::create([
                            'aworka_slug' => $akaJob->id,
                            'entity_id' => $entity->id, // ENTITY CLIENT!
                            'round_id' => $round->id,
                            'company_id' => 1,
                            'vendor_id' => $vendor->id,
                            'address_id' => $address->id,
                            'first_service_date' => Carbon::createFromFormat('Y-m-d', $akaJob->next_due)->format('Y-m-d'),
                            'name' => $jobName,
                            'price' => $akaJobPrice,
                            'type' => $type->job_type_name,
                            'job_type_id' => $type->id,
                            'notes' => $notes,
                        ]);

                        // $this->command->info('4');


                        $freqId = 1;
                        if (strtolower(trim($akaJob->frequency)) == 'weekly') {
                            $freqId = 1;
                        } elseif (strtolower(trim($akaJob->frequency)) == '1st & 3rd week') {
                            $freqId = 5;
                        } elseif (strtolower(trim($akaJob->frequency)) == '2nd & 4th week') {
                            $freqId = 6;
                        } elseif (
                            strtolower(trim($akaJob->frequency)) == '3rd week' || strtolower(trim($akaJob->frequency)) == '1st week'
                            ||  strtolower(trim($akaJob->frequency)) == '2nd week' || strtolower(trim($akaJob->frequency)) == '4th week'
                        ) {
                            $freqId = 3;
                        } elseif (strtolower(trim($akaJob->frequency)) == '3 monthly 3rd week') {
                            $freqId = 4;
                        } elseif (strtolower(trim($akaJob->frequency)) == '3 monthly 1st week') {
                            $freqId = 4;
                        } elseif (strtolower(trim($akaJob->frequency)) == '2 monthly 3rd week') {
                            $freqId = 7;
                        } elseif (strtolower(trim($akaJob->frequency)) == '6 monthly 3rd week') {
                            $freqId = 8;
                        } elseif (strtolower(trim($akaJob->frequency)) == '7 monthly 3rd week') {
                            $freqId = 9;
                        } elseif (strtolower(trim($akaJob->frequency)) == '7 monthly 4th week') {
                            $freqId = 10;
                        } elseif (strtolower(trim($akaJob->frequency)) == 'yearly') {
                            $freqId = 11;
                        } elseif (strtolower(trim($akaJob->frequency)) == 'twice monthly') {
                            $freqId = 2;
                        } elseif (strpos(strtolower(trim($akaJob->frequency)), 'weekly') !== false) {
                            // IMPORTANT this is not for id fq rule == 2 because it is for every 2 weeks on Monday
                            $freqChar = 'WEEKLY';
                            $tokens = explode(' ', strtolower(trim($akaJob->frequency)));
                            $interval =  0;

                            if (in_array('twice', $tokens)) {
                                $interval = 2;
                            } elseif (in_array('times', $tokens)) {
                                // times should be followed by the number of times
                                // if not aworka is screwed of using free text
                                $interval =  trim($tokens[0]);
                            } else {
                                if (is_int(trim($tokens[0]))) {
                                    $interval = trim($tokens[0]);
                                }
                            }
                            $freq = FrequencyRule::where('freq', $freqChar)
                                ->where('interval', $interval)
                                ->whereNotIn('id', [2, 13])
                                ->where('company_id', $client->company_id)
                                ->first();
                            if (!isset($freq)) {
                                $freq  = FrequencyRule::create([
                                    'freq' => $freqChar,
                                    'interval' => $interval,
                                    'company_id' => $client->company_id,
                                    'text' => $akaJob->frequency
                                ]);
                            }
                            $freqId = $freq->id;
                        } else {
                            $freq = FrequencyRule::where('text', 'like', '%' . $akaJob->frequency . '%')->first();
                            if (isset($freq)) {
                                $freqId = $freq->id;
                            } else {
                                $freqChar = 'CUSTOM';
                                if (strpos(strtolower(trim($akaJob->frequency)), 'monthly') !== false) {
                                    $freqChar = 'MONTHLY';
                                } elseif (strpos(strtolower(trim($akaJob->frequency)), 'forthnightly') !== false) {
                                    $freqChar = 'FORTNIGHTLY';
                                } elseif (strpos(strtolower(trim($akaJob->frequency)), 'weekly') !== false) {
                                    $freqChar = 'WEEKLY';
                                } elseif (strpos(strtolower(trim($akaJob->frequency)), 'daily') !== false) {
                                    $freqChar = 'DAILY';
                                } elseif (strpos(strtolower(trim($akaJob->frequency)), 'yearly') !== false || strpos(strtolower(trim($akaJob->frequency)), 'annually') !== false) {
                                    $freqChar = 'YEARLY';
                                }
                                $freq  = FrequencyRule::create([
                                    'freq' => $freqChar,
                                    'interval' => 0,
                                    'company_id' => $client->company_id,
                                    'text' => $akaJob->frequency
                                ]);
                                $freqId = $freq->id;
                            }
                        }

                        FrequencyRuleJob::create([
                            'job_id' => $job->id,
                            'frequency_rule_id' => $freqId,
                            'effective_from' => $job->first_service_date,
                        ]);

                        Record::create([
                            'job_id' => $job->id,
                            'vendor_id' => $vendor->id,
                            'due_date' => $job->first_service_date,
                            'price' => $job->price,
                            'status' => 'upcoming',
                            'safety_status' => 'none',
                            'complaint_status' => 'none',
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now()
                        ]);

                        // $this->command->info('5');

                    }
                }
            }
            $this->command->info('Jobs created');


            return true;
        } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
            // Failed to get the access token
            exit($e->getMessage());
        }
    }
}
