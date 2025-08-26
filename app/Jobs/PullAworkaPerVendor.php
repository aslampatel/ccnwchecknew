<?php

namespace App\Jobs;

use App\Models\Address;
use App\Models\AworkaAccessToken;
use App\Models\AworkaCategoryType;
use App\Models\Client;
use App\Models\Entity;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\JobType;
use App\Models\Record;
use App\Models\Round;
use App\Models\User;
use App\Models\Vendor;
use App\Services\AworkaAddresses\Modules\MakeAddress;
use App\Services\AworkaFrequencies\FrequencyParser;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Psr\Http\Message\ResponseInterface;

class PullAworkaPerVendor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $vendor;

    protected $accessToken;

    protected $SLEEP_INIT = 2;

    public $timeout = 0;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($vendor, AworkaAccessToken $accessToken)
    {
        //
        $this->vendor = $vendor;
        // set new client here;
        $this->accessToken = $accessToken; // seed access token
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $vendor  = Vendor::where('aworka_slug', $this->vendor->id)->first();
        if (!isset($vendor)) {

            $user = User::firstOrCreate(
                ['email' => $this->vendor->id . '.vendor@aworka.io'],
                [
                    'first_name' =>  'Aworka vendor',
                    'last_name' => $this->vendor->name,
                    'password' => \Hash::make('secret'),
                    'is_active' => 1
                ]
            );

            $vendor = Vendor::create([
                'aworka_slug' => $this->vendor->id,
                'is_active' => 1,
                'rate' => preg_replace('/[^0-9\-]/', '', $this->vendor->charge_rate),
                'rate_plus' => preg_replace('/[^0-9\-]/', '', $this->vendor->charge_rate_calc),
                'gst' => isset($this->vendor->tax_rate) ? 1 : 0,
                'company_id' => 1,
                'user_id' => $user->id,
                'address_id' => 1,
            ]);
        }

        $jobSpecsUrl = 'https://app.aworka.com/api/v1/vendors/' . $this->vendor->id . '/job_specs?per_page=100';
        $result = $this->getData($jobSpecsUrl);
        $akaJobs = json_decode($result->getBody()); // Maximum 50 rounds, but should be about to get more
        $akaJobs = $this->paginationConstructor($akaJobs, $jobSpecsUrl, 'job_specs');

        foreach ($akaJobs as $job) {

            if (empty($job->next_due)) continue;

            $jobDB = Job::where('aworka_slug', $job->id)->first();


            if (isset($jobDB)) {
                if (isset($job->price->net)) {
                    $akaJobPrice = $job->price->net;
                } else if (isset($job->price->gross)) {
                    $akaJobPrice = $job->price->gross;
                } else {
                    $akaJobPrice = null;
                }
                $jobDB->status = $job->status;
                $jobDB->price = $akaJobPrice;
                $jobDB->save();

                if (strtolower(trim($job->status)) != 'active') {
                    $jobDB->delete();
                    continue;
                }
                $nextDueJobs = $jobDB->records()->whereDate('due_date', '>=', $job->next_due)->whereIn('status', ['active', 'upcoming'])->get();

                if ($nextDueJobs->isEmpty()) {
                    $record = new Record;
                    $record->vendor_id = $jobDB->vendor_id;
                    $record->due_date = Carbon::createFromFormat('Y-m-d', $job->next_due)->format('Y-m-d');
                    $record->price = $akaJobPrice;
                    $record->status = 'upcoming';
                    $jobDB->records()->save($record);
                }
            } else {
                $notes =  "";

                if (strtolower(trim($job->status)) == 'active') {

                    if (isset($job->price->net)) {
                        $akaJobPrice = $job->price->net;
                    } else if (isset($job->price->gross)) {
                        $akaJobPrice = $job->price->gross;
                    } else {
                        $akaJobPrice = null;
                    }

                    if (isset($job->description)) {
                        $desc = $job->description;
                    } else {
                        $desc = "Incomplete Aworka Data.";
                        $notes = "Data recorded in Aworka contains malformed or doesn't contain any description";
                    }

                    if (is_array($desc)) {
                        foreach ($job->description as $description) {
                            if ((strpos(strtolower($description), 'outside') !== false)) {
                                $desc = 'outside';
                                $notes = "Data recorded in Aworka is an array. " . implode(', ', ($job->description));
                                break;
                            } else if ((strpos(strtolower($description), 'inside') !== false)) {
                                $desc = "inside";
                                $notes = "Data recorded in Aworka is an array. " . implode(', ', ($job->description));
                                break;
                            } else {
                                $desc = "Incomplete Aworka Data.";
                                $notes = "Data recorded in Aworka contains malformed or doesn't contain any description";
                            }
                        }
                    }

                    $aworkaType = AworkaCategoryType::where('aworka_task', 'like', "%{$desc}%")->first();
                    // check for the type from the CSV Aworka document
                    if (isset($aworkaType)) {
                        // recorded in the CSV Aworka document
                        // make sure it is inside the jobtype
                        $type = JobType::where('job_type_name', 'like',  "%{$aworkaType->aworka_type} - {$desc}%")->where('company_id', 1)->first();

                        if (empty($type)) {
                            $type = JobType::create([
                                'job_type_name' => "{$aworkaType->aworka_type} - {$desc}",
                                'company_id' => 1,
                                'type' => $aworkaType->aworka_type,
                            ]);
                        }
                    } else {
                        $type = JobType::where('job_type_name', 'like', "%{$desc}%")->where('company_id', 1)->first();
                        if (empty($type)) {
                            $contains = str_contains(strtolower($desc), ['exterior', 'external', 'outside']);
                            if (isset($contains)) {
                                $typename = 'Outside';
                            } else {
                                $typename = 'Inside';
                            }
                            $type = JobType::create([
                                'job_type_name' => "{$typename} - {$desc}",
                                'company_id' => 1,
                                'type' => $typename,
                            ]);
                        }
                    }

                    // client
                    $clientDB = Client::where('aworka_slug', $job->customer_id)->first();
                    if (!isset($clientDB)) {
                        $customersUrl = 'https://app.aworka.com/api/v1/customers/' . $job->customer_id;
                        $result = $this->getData($customersUrl);
                        $akaCustomer = json_decode($result->getBody()); // Maximum 50 rounds, but should be about to get more
                        $akaCustomer = $akaCustomer->customer;

                        \Log::critical($akaCustomer->contact->address);

                        // pass in the second argument to store the entire payload model;
                        $makeAddress = new MakeAddress(
                            is_string($akaCustomer->contact->address) ? $akaCustomer->contact->address : implode(' ', $akaCustomer->contact->address),
                            $akaCustomer->contact->address
                        );
                        $clientAddress = $makeAddress->makeAddress();


                        $clientName = isset($akaCustomer->contact->company) ?  $akaCustomer->contact->company : 'No name';
                        $clientDB = Client::firstOrCreate(['aworka_slug' => $job->customer_id], [
                            'company_id' => 1,
                            'name' =>  $clientName,
                            'slug' => $clientName . '-' . rand(),
                            'is_active' => true,
                            'abn' => isset($akaCustomer->abn) ?  $akaCustomer->abn : 0,
                            'aworka_slug' => $job->customer_id,
                            'address_id' => $clientAddress ? $clientAddress->id : null,
                            'acc_email' => isset($akaCustomer->contact) ? $akaCustomer->contact->email . '.sandbox' : null,
                        ]);
                    }

                    // entity 
                    $entity = Entity::where('client_id', $clientDB->id)->first();
                    if (!isset($entity)) {
                        $entity = Entity::create([
                            'client_id' => $clientDB->id,
                            'name' => $clientDB->name,
                            'abn' => $clientDB->abn,
                            'address_id' => $clientDB->address_id,
                            'is_active' => 1
                        ]);
                    }

                    // check rounds
                    $round = Round::where('aworka_slug', $job->round_id)->first();
                    if (!isset($round)) {
                        $roundsUrl = 'https://app.aworka.com/api/v1/rounds/' . $job->round_id;
                        $result = $this->getData($roundsUrl);
                        $akaRound = json_decode($result->getBody()); // Maximum 50 rounds, but should be about to get more
                        $akaRound = $akaRound->round;

                        $address = Address::firstOrCreate(
                            ['address_line_1' => $akaRound->name],
                            ['country_code' => 'AU']
                        );

                        $round = Round::create([
                            'aworka_slug' => $akaRound->id,
                            'company_id' => 1,
                            'status' => 'active',
                            'vendor_id' => $vendor->id,
                            'name' => $akaRound->name,
                            'address_id' => $address->id
                        ]);
                    }
                    $jobName = isset($job->location->contact->company) ? $job->location->contact->company : $clientDB->name;

                    $nextDue =  Carbon::createFromFormat('Y-m-d', $job->next_due);
                    $jobDB = Job::create([
                        'price' => $akaJobPrice,
                        'status' =>  $job->status,
                        'first_service_date' => $nextDue->copy()->format('Y-m-d'),
                        'aworka_slug' => $job->id,
                        'notes' => $notes,
                        'company_id' => 1,
                        'type' => $type->job_type_name,
                        'name' => $jobName,
                        'job_type_id' => $type->id,
                        'round_id' => $round->id,
                        'address_id' => $clientDB->address_id,
                        'vendor_id' => $vendor->id,
                        'entity_id' => $entity->id,
                        'auto_complete' => true,
                    ]);

                    $record = Record::create([
                        'job_id' => $jobDB->id,
                        'price' => $akaJobPrice,
                        'vendor_id' => $vendor->id,
                        'due_date' => $nextDue->copy()->format('Y-m-d'),
                        'status' =>  $nextDue->greaterThan(Carbon::now()) ? 'upcoming' : strtolower($job->status),
                        'safety_status' => 'none',
                        'complaint_status' => 'none',
                    ]);

                    // add frequency rule and fq job
                    $this->setFrequencyRules($job, $jobDB);
                }
            }
            sleep($this->SLEEP_INIT);
        }
    }



    private function getData($url): ResponseInterface
    {
        $client = $this->getClient();

        try {
            return $client->get($url);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            // write message
            if ($e->getResponse()->getStatusCode() == 401) {
                // generate new access token;
                $this->renewProvider();

                // retry policy run
                return $this->getData($url);
            } else if ($e->getResponse()->getStatusCode() === 403 || $e->getResponse()->getStatusCode() === 503) {
                sleep(5);
                $this->SLEEP_INIT = 1.5 * $this->SLEEP_INIT;
                return $this->getData($url);
            } else {
                throw $e;
            }
        }
    }


    private function getClient()
    {
        $accessToken = AworkaAccessToken::orderBy('created_at', 'desc')->first();
        return new \GuzzleHttp\Client(['headers' => ['Authorization' => 'Bearer ' . $accessToken->access_token, 'Accept' => 'application/json']]);
    }


    private function renewProvider(): void
    {
        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => '66fac6e3064ea1634b062480c25316fa9cadded6541de5df2001800130668f48',    // The client ID assigned to you by the provider
            'clientSecret'            => 'd2f7eecc3373d9726a18882791baf94b6171d895252ae41789dbd81e3837f064',   // The client password assigned to you by the provider
            'redirectUri'             => 'http://captya.2mm.io',
            'urlAuthorize'            => 'https://app.aworka.com/oauth/authorize',
            'urlAccessToken'          => 'https://app.aworka.com/oauth/token',
            'urlResourceOwnerDetails' => ''
        ]);

        $accessToken = json_decode(json_encode($provider->getAccessToken('password', [
            'username' => 'receivable@ccnw.com.au',
            'password' => 'ccnwpword1'
        ])));

        $this->accessToken = AworkaAccessToken::create([
            'access_token' => $accessToken->access_token,
        ]);
    }


    private function paginationConstructor($aworkaSeedData, $url, $attribute)
    {
        $data = $aworkaSeedData->$attribute;
        $total = $aworkaSeedData->meta->total;
        $perPage = $aworkaSeedData->meta->per_page;

        $totalPage = intdiv($total, $perPage);
        $totalPage += ((($total / $perPage) - $totalPage) > 0) ? 1 : 0;
        // $client = $this->getClient($this->accessToken);

        if ($totalPage > 1) {
            for ($i = 2; $i <= $totalPage; $i++) {
                if ($attribute == 'job_specs') {
                    $paginationUrl = $url . '&page=' . $i;
                    // $result = $client->get($paginationUrl);
                    $result = $this->getData($paginationUrl);

                    $akaJobs = json_decode($result->getBody())->job_specs;
                    if (!empty($akaJobs)) {
                        $data = array_merge($data, $akaJobs);
                    }
                }
                // preventing 503 error on Aworka
                sleep(5 * $this->SLEEP_INIT);
            }
        }
        return $data;
    }


    private function setFrequencyRules($akaJob, Job $job): void
    {
        $freq = strtolower(trim($akaJob->frequency));
        $nextDue = Carbon::createFromFormat('Y-m-d', $akaJob->next_due);
        // $nextDueDayDate = $nextDue->format('l');
        $fqInDb = FrequencyRule::where('text', 'like', "%{$freq} on {$nextDue->copy()->format('l')}%")->first();

        if ($fqInDb) {
            FrequencyRuleJob::create([
                'job_id' => $job->id,
                'frequency_rule_id' => $fqInDb->id,
                'effective_from' => $job->first_service_date,
            ]);
        } else {
            $weekDaySmall = strtoupper(substr($nextDue->copy()->format('l'), 0, 2));

            $parser = new FrequencyParser($freq);
            $matches = $parser->getMatches();
            foreach ($matches as $matchFreq) {
                $fqInDb = FrequencyRule::create([
                    'freq' => $matchFreq['frequency'], // change this
                    'interval' => $matchFreq['interval'], // change this
                    'week_days' => [$weekDaySmall],
                    'json_week_days' => json_encode([$weekDaySmall]), // change this
                    'company_id' => 1,
                    'text' => "{$freq} on {$nextDue->copy()->format('l')}",
                    'setpos' => $matchFreq['setpos'],
                    'count' => !empty($matchFreq['count']) ? $matchFreq['count']: null,
                ]);

                FrequencyRuleJob::create([
                    'job_id' => $job->id,
                    'frequency_rule_id' => $fqInDb->id,
                    'effective_from' => $job->first_service_date,
                ]);
            }
        }
    }
}
