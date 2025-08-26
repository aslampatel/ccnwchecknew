<?php

namespace App\Services\Xero\Modules;

use App\Models\Client;
use App\Models\Company;
use App\Models\Entity;
use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\Invoice\BaseXeroInvoiceService;
use App\Services\Xero\Modules\LineItem\XeroLineItemService;
use App\Services\Xero\Modules\Rounding\XeroRoundingLineItemService;
use Carbon\Carbon;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\Contact;
use XeroPHP\Models\Accounting\CreditNote;
use XeroPHP\Models\Accounting\Invoice as AccountingInvoice;

class XeroCreditNoteService extends BaseXeroInvoiceService
{
    public function __construct(Invoice $invoice,  XeroToken $xeroToken, Company $company)
    {
        parent::__construct($invoice, $xeroToken, $company);
    }


    public function sendInvoice()
    {
        $creditNote = new CreditNote($this->xero);
        $creditNote = $creditNote
            ->setType('ACCRECCREDIT')
            ->setDate(new Carbon($this->invoice->created_date))
            ->setLineAmountType('Exclusive')
            ->setCreditNoteNumber($this->invoice->id)
            ->setCurrencyCode($this->company->country == 'Australia' ? 'AUD' : 'NZD')
            ->setStatus(AccountingInvoice::INVOICE_STATUS_AUTHORISED)
            ->setContact($this->getContact($this->invoice->client, $this->invoice->entity ?? null));

        $xeroLineItemService = new XeroLineItemService($this->invoice, $this->company);
        $lineItem = $xeroLineItemService->constructCreditNoteLineItem($this->xero, $xeroLineItemService->getCreditNoteTotal());
        $creditNote->addLineItem($lineItem);

        $response = $creditNote->save();

        // get id and save
        $this->invoice->payload = json_encode($response->getElements());
        $element = collect($response->getElements())->first();
        $this->invoice->xero_id = $element['CreditNoteID'];
        $this->invoice->save();

        // rounding
        $roundingService = new XeroRoundingLineItemService($this->xero, $this->invoice, $this->company);
        $roundingValue = $roundingService->getRoundingValue(json_encode($element), true);

        if ($roundingValue && round((float) $roundingValue, 2) != 0) {
            // do rounding if possible
            $roundingService->updateCreditNote($this->getXeroCreditNote(), $this->invoice, $roundingValue);
        } else {
            // if no rounding needed
            $this->authorisedInvoice();
        }


        return $this->invoice;
    }


    public function getContact(Client $client, Entity $entity = null): Contact
    {
        if ($entity) {
            return $this->xero->loadByGUID(Contact::class, $entity->xero_contact_id);
        }

        return $this->xero->loadByGUID(Contact::class, $client->xero_contact_id);
    }


    /**
     * reconfigure credit note's line item to make it correct
     */
    public function updateLineItems()
    {
        $xeroInvoice = $this->getXeroCreditNote();
        $lineItemService = new XeroLineItemService($this->invoice, $this->company);

        // need to remove all line items and add the new ones;
        $xeroInvoice->getLineItems()->removeAll();

        $lineItem = $lineItemService->constructCreditNoteLineItem($this->xero, $lineItemService->getCreditNoteTotal());
        $xeroInvoice->addLineItem($lineItem);

        $response = $xeroInvoice->save();

        if ($response) {
            // save the payload back
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function updateInvoice(string $reference)
    {
        $xeroInvoice = $this->getXeroCreditNote();
        $xeroInvoice->setReference($reference);
        $response = $xeroInvoice->save();

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function voidInvoice()
    {
        $xeroInvoice =  $this->getXeroCreditNote();
        $xeroInvoice->setStatus(AccountingInvoice::INVOICE_STATUS_VOIDED);
        $response = $xeroInvoice->save();

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->is_xero_voided = true;
            $this->invoice->save();
        }

        return $response;
    }


    public function authorisedInvoice()
    {
        $xeroInvoice = $this->getXeroCreditNote();
        $xeroInvoice->setStatus(AccountingInvoice::INVOICE_STATUS_AUTHORISED);
        $response = $xeroInvoice->save();

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function normaliseRounding()
    {
        $xeroPayload = json_decode($this->invoice->payload);
        $xeroPayload = $xeroPayload[0];

        // connect to the rounding service
        $roundingService = new XeroRoundingLineItemService($this->xero, $this->invoice, $this->company);
        $roundingValue = $roundingService->getRoundingValue(json_encode($xeroPayload));

        if ($roundingValue && round((float) $roundingValue, 2) != 0) {
            // do rounding if possible
            $roundingService->updateCreditNote($this->getXeroCreditNote(), $this->invoice, $roundingValue);
        } else {
            // if no rounding needed
            $this->authorisedInvoice();
        }
    }
}
