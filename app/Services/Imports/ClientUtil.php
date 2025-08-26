<?php

namespace App\Services\Imports;

use App\Models\Address;
use App\Models\Client;
use App\Models\Company;
use App\Services\Aworka\Models\LuxotticaModel;

class ClientUtil
{
    protected $company;

    public function __construct(Company $company)
    {
        $this->company = $company;
    }

    public function findOrCreate(LuxotticaModel $model): Client
    {
        $client = Client::where('name', trim($model->getClient()))->where('company_id', $this->company->id)->first();

        if (!$client) {
            $clientAddress = new Address();
            $clientAddress->address_line_1 = $model->getAddress1();
            $clientAddress->suburb = $model->getSuburb();
            $clientAddress->postcode = $model->getPostcode();
            $clientAddress->state = $model->getState();
            $clientAddress->country_code = 'AU';
            $clientAddress->save();

            $client = Client::create(
                [
                    'name' =>  trim($model->getClient()),
                    'company_id' => $this->company->id,
                    'address_id' => $clientAddress->id,
                    'acc_email' => $model->getEmailAddress(),
                    'is_active' =>  true,
                    'auto_invoice' => true,
                ]
            );
        }

        return $client;
    }
}
