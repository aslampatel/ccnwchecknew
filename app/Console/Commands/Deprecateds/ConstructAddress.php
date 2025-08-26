<?php

namespace App\Console\Commands\Deprecateds;

use App\Models\Address;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Spatie\Geocoder\Geocoder;

class ConstructAddress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'address:construct';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reconstructing address';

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
        $addresses = Address::whereNull('google_address_payload')->get();

        $gClient = new Client;
        $geocoder = new Geocoder($gClient);
        $geocoder->setApiKey(config('geocoder.key'));
        $geocoder->setCountry(config('geocoder.country', 'AU'));
        foreach ($addresses as $address) {
            $payload = json_decode($address->address_payload);
            if ($payload) {
                $addressString = implode(',', $payload);

                if ($address->country_code == 'NZ') $geocoder->setCountry('NZ'); // set to nz if address belongs to nz
                $gAddress = $geocoder->getCoordinatesForAddress($addressString);
                if ($gAddress && isset($gAddress['address_components'])) {
                    $components = $gAddress['address_components'];
                    $addressLine = [];
                    foreach ($components as $component) {

                        if (in_array('subpremise', $component->types)) $addressLine[] = $component->short_name;

                        if (in_array('premise', $component->types)) $addressLine[] = $component->short_name;

                        if (in_array('street_number', $component->types)) $addressLine[] = $component->short_name;

                        if (in_array('route', $component->types)) $addressLine[] = $component->short_name;

                        if (in_array('administrative_area_level_1', $component->types)) $address->state = $component->short_name;
                        else if (in_array('locality', $component->types)) $address->suburb = $component->long_name;
                        else if (in_array('postal_code', $component->types)) $address->postcode = $component->long_name;

                        // line 2
                        if (in_array('establishment', $component->types)) $address->address_line_2 =  $component->short_name;
                    }

                    // save the lat and lng value
                    $address->lat = $gAddress['lat'];
                    $address->lng = $gAddress['lng'];
                    $address->google_address_payload = json_encode($gAddress);

                    if (!preg_match('/^\d+$/', trim($address->address_line_1))) $address->address_line_1 = implode(' ', $addressLine);
                    $address->save();

                    // process the rooftop data detail
                    if (isset($gAddress['accuracy']) && $gAddress['accuracy'] == 'ROOFTOP') $this->getRooftopDetails($address);
                }
            }
        }
    }

    public function getRooftopDetails($address)
    {
        $chunks = collect(json_decode($address->address_payload));
        $shopData = $chunks->filter(function ($value, $key) {
            $chunk = trim(strtolower($value));
            return strpos($chunk, 'lvl') !== false || strpos($chunk, 'level') !== false || strpos($chunk, 'shop') !== false;
        });

        if ($shopData->isNotEmpty()) {
            $shopDataText =  implode(' ', $shopData->all());
            $line1 = strtolower(trim($address->address_line_1));
            if (strpos($line1, 'lvl') === false || strpos($line1, 'level') === false || strpos($line1, 'shop') === false) {
                $line2 = $address->address_line_2;

                // if line 2 has data
                if ($line2) $line2 .= ", {$shopDataText}";
                else $line2 = $shopDataText;

                $address->address_line_2 = $line2;
                $address->save();
            }
        }
    }
}
