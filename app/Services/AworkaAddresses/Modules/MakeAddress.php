<?php

namespace App\Services\AworkaAddresses\Modules;

use App\Models\Address;
use App\Models\Company;

class MakeAddress
{

    protected $address;

    protected $payload;

    protected $components;

    protected $company;

    public function __construct(string $address, Company $company)
    {
        $this->address = $address;
        $this->company = $company;
    }


    public function breakdown(): array
    {
        $this->components = explode(',', $this->address);
        return $this->components;
    }

    public function makeAddress(): Address
    {
        $this->breakdown();

        // generate digital signature of the address to find the same one;
        $hashed = hash('sha256', $this->address);

        // do reverse mapping
        // set address header as address_line_1
        $subaddress = $this->isPostalCodeOnlyAddress($this->components[0]);

        return Address::firstOrCreate([
            'address_hash_id' => $hashed
        ], [
            'address_payload' => json_encode($this->components),
            'country_code'   => $this->getCountry(),
            'address_line_1' => $subaddress['address_line_1'],
            'postcode'  => $subaddress['postcode'],
        ]);
    }


    // sometimes if address is just integer
    public function isPostalCodeOnlyAddress($address): array
    {
        // integer only address
        if (preg_match('/^\d+$/', trim($address))) {
            return [
                'postcode' => $address,
                'address_line_1' => null
            ];
        } else {
            return [
                'postcode' => null,
                'address_line_1' => $address,
            ];
        }
    }


    public function getCountry()
    {
        if (strpos(trim(strtolower($this->address)), 'au') >= 0 || strpos(trim(strtolower($this->address)), 'australia') >= 0) {
            return 'AU';
        } else if (strpos(trim(strtolower($this->address)), 'nz') >= 0 || strpos(trim(strtolower($this->address)), 'new zealand') >= 0) {
            return 'NZ';
        } else {
            return $this->company->country == 'Australia' ? 'AU' : 'NZ';
        }
    }
}
