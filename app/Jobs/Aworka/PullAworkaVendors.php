<?php

namespace App\Jobs\Aworka;

use App\Models\AworkaAccessToken;
use App\Models\Company;
use App\Models\User;
use App\Models\Vendor;
use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Hash;

class PullAworkaVendors implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $aworkaAccessToken;
    protected $company;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(AworkaAccessToken $aworkaAccessToken, Company $company)
    {
        //
        $this->aworkaAccessToken = $aworkaAccessToken;
        $this->company = $company;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $client = new Client(['headers' => ['Authorization' => 'Bearer ' . $this->aworkaAccessToken->access_token, 'Accept' => 'application/json']]);

        $result = $client->get('https://app.aworka.com/api/v1/vendors');
        $vendors = json_decode($result->getBody())->vendors;

        foreach ($vendors as $vendor) {
            $v  = Vendor::where('aworka_slug', $vendor->id)->first();
            if (!isset($v)) {
                $names = collect(explode(' ', $vendor->name));

                $user = User::firstOrCreate(
                    ['email' => $vendor->id . '.vendor@aworka.io'],
                    [
                        'first_name'    => $names->first(),
                        'last_name'     => implode(' ', $names->splice(1)->all()),
                        'password'      => Hash::make('secret'),
                        'is_active'     => 1,
                    ]
                );

                $rate = floatval(str_replace('%', '', trim($vendor->charge_rate)));
                $hasRatePlus = preg_match('/\((.*?)\)/', trim($vendor->charge_rate_calc), $ratePluses);

                $ratePlus = strtolower(trim(collect($ratePluses)->last()));
                $ratePlus = $ratePlus == 'fixed' ? 0 : str_replace('+', '', str_replace('%', '', $ratePlus));

                Vendor::create([
                    'aworka_slug'   => $vendor->id,
                    'is_active'     => 1,
                    'rate'          => $rate,
                    'rate_plus'     => $hasRatePlus ? $ratePlus : 0,
                    'gst'           => isset($this->vendor->tax_rate) ? 1 : 0,
                    'company_id'    => $this->company->id,
                    'user_id'       => $user->id,
                    'address_id'    => 1,
                    'aworka_json'   => json_encode($vendor),
                    'tax_rate'      => isset($vendor->tax_rate) ? floatval(str_replace('%', '', $vendor->tax_rate)) : 0,
                    'vendor_name'   => $vendor->name,
                ]);
            }
        }
    }
}
