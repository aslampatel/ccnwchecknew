<?php

namespace App\Services\VendorInvoice;

use App\Models\Company;
use App\Models\Vendor;
use App\Models\VendorInvoice;
use App\Models\XeroToken;
use Carbon\Carbon;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\Contact;
use XeroPHP\Models\Accounting\Invoice;
use XeroPHP\Models\Accounting\Invoice\LineItem;
use XeroPHP\Models\Accounting\TaxType;

class SubmitBill
{
    protected $vendor;

    protected $vendorInvoice;

    protected $company;

    private $xero;

    public function __construct(Vendor $vendor, VendorInvoice $vendorInvoice, XeroToken $xeroToken, Company $company)
    {
        $this->vendor = $vendor;
        $this->vendorInvoice = $vendorInvoice;
        $this->company = $company;
        $this->xero = new Application($xeroToken->access_token, $company->xeroTenant->xero_tenant_id);
    }


    public function createBill()
    {
        $invoice = new Invoice($this->xero);
        $invoice = $invoice->setInvoiceNumber($this->vendorInvoice->id)
            ->setType('ACCPAY')
            ->setDate(new Carbon($this->vendorInvoice->created_date))
            ->setDueDate(new Carbon($this->vendorInvoice->due_date))
            ->setCurrencyCode($this->company->country == 'Australia' ? 'AUD' : 'NZD')
            ->setLineAmountType(Invoice::LINEAMOUNT_TYPE_INCLUSIVE)
            ->setStatus('DRAFT')
            ->setContact($this->getContact());

        $lineItem = $this->createBillLineItem();
        $invoice->addLineItem($lineItem);

        $response = $invoice->save();

        // get id and save
        $this->vendorInvoice->payload = json_encode($response->getElements());
        $element = collect($response->getElements())->first();
        $this->vendorInvoice->xero_id = $element['InvoiceID'];
        $this->vendorInvoice->save();
    }


    public function getContact(): Contact
    {
        return $this->xero->loadByGUID(Contact::class, $this->vendor->xero_contact_id);
    }


    public function createBillLineItem(): LineItem
    {
        $chargeRate = $this->vendorInvoice->chargeRateValue;

        $lineItem = new LineItem($this->xero);

        $dateString = (new Carbon($this->vendorInvoice->created_date))->format('m Y');

        // Setting up Xero Invoice Line
        $lineItem->setDescription("Job Done on Period {$dateString}");
        $lineItem->setQuantity(1);

        $lineItem->setUnitAmount($chargeRate->value);

        if ($this->vendor->company_id == 1) $lineItem->setAccountCode(1927); // au company

        if ($this->vendor->gst) {
            if ($this->company->country == 'Australia') {
                $lineItem->setTaxType(TaxType::AUSTRALIAN_INPUT);
            } else {
                $lineItem->setTaxType(TaxType::NEW_ZEALAND_INPUT2);
            }
        } else {
            if ($this->company->country == 'Australia') {
                $lineItem->setTaxType(TaxType::AUSTRALIAN_EXEMPTEXPENSES);
            } else {
                $lineItem->setTaxType(TaxType::NEW_ZEALAND_NONE);
            }
        }

        return $lineItem;
    }
}
