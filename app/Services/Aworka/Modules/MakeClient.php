<?php

namespace App\Services\Aworka\Modules;

use App\Models\Address;
use App\Models\Client;
use App\Models\Company;
use App\Models\Entity;
use App\Services\Aworka\Models\JobSpec;
use App\Services\AworkaAddresses\Modules\MakeAddress;

class MakeClient
{
    protected $jobSpec;
    protected $address;
    protected $company;


    public function __construct(JobSpec $jobSpec, Company $company)
    {
        $this->jobSpec = $jobSpec;
        $this->company = $company;
        $this->makeAddress();
    }


    public function makeClient(): Client
    {
        $client = Client::firstOrCreate([
            'name'          => $this->jobSpec->getCustomerName(),
            'company_id'    => $this->company->id,
        ], [
            'address_id'    => $this->address->id,
            'name'          => $this->jobSpec->getCustomerName(),
            'acc_email'     => $this->jobSpec->getCustomerEmail(),
            'auto_invoice'  => 1,
            'is_active'     => 1,
            'abn'           => '',
            'slug'          => $this->jobSpec->getCustomerName() . '-' . rand(),
        ]);

        return $client;
    }



    public function makeEntity(): Entity
    {
        $client = $this->makeClient();

        return Entity::firstOrCreate([
            'name'          => $this->jobSpec->getCustomerCompany() ? $this->jobSpec->getCustomerCompany() : $this->jobSpec->getCustomerName(),
            'client_id'     => $client->id,
        ], [
            'is_active'     => 1,
            'abn'           => '',
            'address_id'    => $this->address->id,
        ]);
    }


    public function makeAddress(): Address
    {
        $makeAddress = new MakeAddress($this->jobSpec->getCustomerAddress(), $this->company);
        $this->address = $makeAddress->makeAddress();
        return $this->address;
    }
}
