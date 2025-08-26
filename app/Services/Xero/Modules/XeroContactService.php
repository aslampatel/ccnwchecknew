<?php

namespace App\Services\Xero\Modules;

use App\Models\Address;
use App\Models\Client;
use App\Models\Company;
use App\Models\Entity;
use App\Models\Invoice;
use App\Models\XeroToken;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\Address as AccountingAddress;
use XeroPHP\Models\Accounting\Contact;

class XeroContactService
{
    protected $client;
    protected $entity;

    private $xero;

    public function __construct(Client $client, Entity $entity = null, XeroToken $xeroToken, Company $company)
    {
        $this->client = $client;
        $this->entity = $entity;
        $this->xero = new Application($xeroToken->access_token, $company->xeroTenant->xero_tenant_id);
    }


    public function createContact(): Contact
    {
        $contact = new Contact($this->xero);
        $contact->setName($this->entity ? $this->entity->name : $this->client->name);

        $email = trim(collect(explode(',', $this->client->acc_email))->first());
        $contact->setEmailAddress($email);

        if ($this->entity && $this->entity->abn)
            $contact->setTaxNumber($this->entity->abn);
        else if ($this->client->abn)
            $contact->setTaxNumber($this->client->abn);

        if ($this->entity && $this->entity->address && !empty($this->entity->address->address_line_1)) {
            $address = $this->getAddress($this->entity->address);
            $contact->addAddress($address);
        } elseif ($this->client && $this->client->address && !empty($this->client->address->address_line_1)) {
            $address = $this->getAddress($this->client->address);
            $contact->addAddress($address);
        }


        $response = $contact->save();
        var_dump($response);
        $contactId = collect($response->getElements())->first()['ContactID'];

        if ($this->entity) {
            $this->entity->xero_contact_id = $contactId;
            $this->entity->save();
        } else {
            $this->client->xero_contact_id = $contactId;
            $this->client->save();
        }
        return $contact;
    }


    public function updateContact()
    {
        $contact = $contact = $this->xero->loadByGUID(Contact::class, $this->entity ? $this->entity->xero_contact_id : $this->client->xero_contact_id);


        if ($this->entity && $this->entity->abn)
            $contact->setTaxNumber($this->entity->abn);
        else if ($this->client->abn)
            $contact->setTaxNumber($this->client->abn);

        if ($this->entity && $this->entity->address && !empty($this->entity->address->address_line_1)) {
            $contact->getAddresses()->removeAll();
            $address = $this->getAddress($this->entity->address);
            $contact->addAddress($address);
        } elseif ($this->client && $this->client->address && !empty($this->client->address->address_line_1)) {
            $contact->getAddresses()->removeAll();
            $address = $this->getAddress($this->client->address);
            $contact->addAddress($address);
        }

        $response = $contact->save();
        return $contact;
    }

    public function getAddress(Address $address): AccountingAddress
    {
        $xeroAddress = new AccountingAddress;
        $xeroAddress->setAddressLine1($address->address_line_1);
        $xeroAddress->setAddressLine2($address->address_line_2);
        $xeroAddress->setPostalCode($address->postcode);
        $xeroAddress->setCity($address->suburb);
        $xeroAddress->setRegion($address->state);
        $xeroAddress->setCountry($address->country);
        $xeroAddress->setAddressType(strpos(strtolower($address->address_line_1), 'po box') !== false ? AccountingAddress::ADDRESS_TYPE_POBOX : AccountingAddress::ADDRESS_TYPE_STREET);
        return $xeroAddress;
    }
}
