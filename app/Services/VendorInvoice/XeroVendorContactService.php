<?php

namespace App\Services\VendorInvoice;

use App\Models\Address;
use App\Models\Company;
use App\Models\User;
use App\Models\Vendor;
use App\Models\XeroToken;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\Address as AccountingAddress;
use XeroPHP\Models\Accounting\Contact;
use XeroPHP\Models\Accounting\Phone;

class XeroVendorContactService
{
    protected $vendor;

    private $xero;

    public function __construct(Vendor $vendor, XeroToken $xeroToken, Company $company)
    {
        $this->vendor = $vendor;
        $this->xero = new Application($xeroToken->access_token, $company->xeroTenant->xero_tenant_id);
    }


    public function createContact(): Contact
    {
        $contact = new Contact($this->xero);
        if (!empty($this->vendor->vendor_name))
            $contact->setName("{$this->vendor->vendor_name}.");
        else
            $contact->setName("{$this->vendor->user->first_name} {$this->vendor->user->last_name}.");

        $contact->setEmailAddress($this->vendor->user->email);
        if (!empty($this->vendor->abn)) $contact->setTaxNumber($this->vendor->abn);

        if ($this->vendor->address && !empty($this->vendor->address->address_line_1)) $contact->addAddress($this->getAddress($this->vendor->address));

        if (!empty($this->vendor->user->phone)) $contact->addPhone($this->getPhone($this->vendor->user));

        $response = $contact->save();
        $contactId = collect($response->getElements())->first()['ContactID'];

        $this->vendor->xero_contact_id = $contactId;
        $this->vendor->save();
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

    public function getPhone(User $user): Phone
    {
        $phone = new Phone;
        $phone->setPhoneNumber($user->phone);
        $phone->setPhoneType(Phone::PHONE_TYPE_MOBILE);
        return $phone;
    }
}
