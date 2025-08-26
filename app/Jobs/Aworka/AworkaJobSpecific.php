<?php

namespace App\Jobs\Aworka;

use App\Models\AworkaAccessToken;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Services\Aworka\Models\JobSpec;
use App\Services\AworkaFrequencies\FrequencyParser;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use League\OAuth2\Client\Provider\GenericProvider;

class AworkaJobSpecific implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $j;
    protected $accessToken;
    protected $jobSpec;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(JobSpec $jobSpec, Job $job)
    {
        //
        $this->j = $job;
        $this->jobSpec = $jobSpec;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $accessToken = $this->renewProvider();

        $client = new Client(['headers' => ['Authorization' => 'Bearer ' . $accessToken->access_token, 'Accept' => 'application/json']]);

        $result = $client->get('https://app.aworka.com/api/v1/job_specs/' . $this->j->aworka_slug);
        $data = json_decode($result->getBody())->job_spec;

        $round = $this->j->round;

        // fill the aworka slug;
        $round->update(['aworka_slug' => $data->round_id]);

        // aworka slug for the customer id;
        $client = $this->j->entity->client;
        $client->update(['aworka_slug' => $data->customer_id]);

        $this->setFrequencyRules($this->jobSpec, $this->j, $data);
    }

    public function renewProvider()
    {
        $provider = new GenericProvider([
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

        // store access token
        $this->accessToken = AworkaAccessToken::create([
            'access_token' => $accessToken->access_token
        ]);

        return $this->accessToken;
    }


    private function setFrequencyRules(JobSpec $jobSpec, Job $job, $data): void
    {
        $freq = strtolower(trim($jobSpec->getFrequency()));
        $nextDue = Carbon::createFromFormat('Y-m-d', $jobSpec->getNextDue());

        $allowedDays = isset($data->allowed_days) ? explode(',',  $data->allowed_days) : null;
        if ($allowedDays) $allowedDays = $this->transformAllowedDays($allowedDays);

        $fqInDb = FrequencyRule::where('text', 'like', "%{$freq} on {$nextDue->copy()->format('l')}%")->first();

        if ($fqInDb) {
            FrequencyRuleJob::create([
                'job_id' => $job->id,
                'frequency_rule_id' => $fqInDb->id,
                'effective_from' => $job->first_service_date,
            ]);
        } else {
            // $weekDaySmall = strtoupper(substr($nextDue->copy()->format('l'), 0, 2));

            $parser = new FrequencyParser($freq);
            $matches = $parser->getMatches();

            foreach ($matches as $matchFreq) {
                $fqInDb = FrequencyRule::create([
                    'freq' => $matchFreq['frequency'], // change this
                    'interval' => $matchFreq['interval'], // change this
                    'week_days' => $allowedDays ? (!empty($allowedDays->toArray()) ? $allowedDays->toArray() : [$nextDue->copy()->format('l')]) : null,
                    'json_week_days' => $allowedDays ? (!empty($allowedDays->toArray()) ? json_encode($allowedDays->toArray()) : [$nextDue->copy()->format('l')]) : null, // change this

                    'company_id' => 1,
                    'text' => "{$freq} on {$nextDue->copy()->format('l')}",
                    'setpos' => $matchFreq['setpos'],
                    'count' => !empty($matchFreq['count']) ? $matchFreq['count'] : null,
                ]);

                FrequencyRuleJob::create([
                    'job_id' => $job->id,
                    'frequency_rule_id' => $fqInDb->id,
                    'effective_from' => $job->first_service_date,
                ]);
            }
        }
    }

    public function transformAllowedDays(array $days)
    {
        $newDays = collect();
        foreach ($days as $day) {
            if ($day == 'Mon') $newDays->push('MO');
            elseif ($day == 'Tue') $newDays->push('TU');
            elseif ($day == 'Wed') $newDays->push('WE');
            elseif ($day == 'Thu') $newDays->push('TH');
            elseif ($day == 'Fri') $newDays->push('FR');
            elseif ($day == 'Sat') $newDays->push('SA');
            elseif ($day == 'Sun') $newDays->push('SU');
        }

        return $newDays;
    }
}
