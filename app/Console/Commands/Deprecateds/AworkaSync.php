<?php

namespace App\Console\Commands\Deprecateds;

use App\Jobs\Aworka\PullAworkaVendors;
use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\AworkaAccessToken;
use App\Models\Company;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use League\OAuth2\Client\Provider\GenericProvider;

class AworkaSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'aworka:sync {company_id=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Pull down aworka pants';

    protected $provider;

    protected $accessToken;

    protected $client;

    protected $company;

    protected $SLEEP_INIT = 2;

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
        $start = Carbon::now()->toString();
        Log::critical("///***---START RUN HERE at {$start} ---***///");
        //
        $this->company = Company::find($this->argument('company_id'));
        $this->renewProvider();

        dispatch((new PullAworkaVendors($this->accessToken, $this->company)));

        $end = Carbon::now()->toString();
        Log::critical("///***---END RUN HERE {$end}---***///");
    }


    private function renewProvider(): void
    {
        $this->provider = new GenericProvider([
            'clientId'                => '66fac6e3064ea1634b062480c25316fa9cadded6541de5df2001800130668f48',    // The client ID assigned to you by the provider
            'clientSecret'            => 'd2f7eecc3373d9726a18882791baf94b6171d895252ae41789dbd81e3837f064',   // The client password assigned to you by the provider
            'redirectUri'             => 'http://captya.2mm.io',
            'urlAuthorize'            => 'https://app.aworka.com/oauth/authorize',
            'urlAccessToken'          => 'https://app.aworka.com/oauth/token',
            'urlResourceOwnerDetails' => ''
        ]);

        $accessToken = json_decode(json_encode($this->provider->getAccessToken('password', [
            'username' => $this->company->country == 'AU' ? env('AWORKA_USERNAME') : env('AWORKA_NZ_USERNAME'),
            'password' => $this->company->country == 'AU' ? env('AWORKA_PASSWORD') : env('AWORKA_NZ_PASSWORD')
        ])));

        // store access token
        $this->accessToken = AworkaAccessToken::create([
            'access_token' => $accessToken->access_token
        ]);

        $this->client = new Client(['headers' => ['Authorization' => 'Bearer ' . $accessToken->access_token, 'Accept' => 'application/json']]); //GuzzleHttp\Client
    }
}
