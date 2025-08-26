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
use XeroPHP\Models\Accounting\Invoice as AccountingInvoice;
use XeroPHP\Models\Accounting\LineItem;
use XeroPHP\Remote\Response;
use Log;

class XeroInvoiceService extends BaseXeroInvoiceService
{
    public function __construct(Invoice $invoice, XeroToken $xeroToken, Company $company)
    {
        parent::__construct($invoice, $xeroToken, $company);
    }


    public function createInvoice()
    {
        $invoice = new AccountingInvoice($this->xero);
        //\Log::debug('INVOICE NUMBER GENERATED');
       //\Log::debug($this->invoice->client);
       //\Log::debug($this->invoice->entity);
        $invoice = $invoice->setInvoiceNumber($this->invoice->id)
            ->setType('ACCREC')
            ->setDate(new Carbon($this->invoice->created_date))
            ->setDueDate(new Carbon($this->invoice->due_date))
            //->setUrl(route('frontend.v2.invoices.show', ['invoice' => $this->invoice]))
            ->setCurrencyCode($this->company->country == 'Australia' ? 'AUD' : 'NZD')
            ->setLineAmountType(LineItem::TYPE_EXCLUSIVE)
            ->setStatus(AccountingInvoice::INVOICE_STATUS_DRAFT)
            ->setContact($this->getContact($this->invoice->client, $this->invoice->entity ?? null));

            //\Log::debug('INVOICE DRAFT CREATED');
        $lineItemService = new XeroLineItemService($this->invoice, $this->company);
        foreach ($this->invoice->invoiceJobRecords as $record) {
            $lineItem = $lineItemService->constructInvoiceLineItem($this->xero, $record);
            $invoice->addLineItem($lineItem);
        }

       // \Log::debug('forEach completed');

        try {
            // $xero->save($invoice);
            $response = $invoice->save();
        } catch (BadRequestException $exception) {
            echo $exception->getMessage();
            die();
        }

        // $response = $invoice->save();
        //\Log::debug('XERO RESPONSE');
        // get id and save
        $this->invoice->payload = json_encode($response->getElements());
        
        $element = collect($response->getElements())->first();
        $this->invoice->xero_id = $element['InvoiceID'];
       // \Log::debug('XERO ID');
//\Log::debug($element['InvoiceID']); 
       // $this->info('XERO ID:' . $element['InvoiceID']);
        $this->invoice->save();


        // connect to the rounding service
        $roundingService = new XeroRoundingLineItemService($this->xero, $this->invoice, $this->company);
        $roundingValue = $roundingService->getRoundingValue(json_encode($element));

        if ($roundingValue && round((float) $roundingValue, 2) != 0) {
            // do rounding if possible
            $roundingService->updateInvoice($this->getXeroInvoice(), $this->invoice, $roundingValue);
        } else {
            // if no rounding needed
            $this->authorisedInvoice();
        }

        return $this->invoice;
    }


    public function voidInvoice()
    {
        $xeroInvoice = $this->getXeroInvoice();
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
        //\Log::debug('INSIDE AUTHORISED SEND INVOICE');
        $xeroInvoice = $this->getXeroInvoice();
        $xeroInvoice->setStatus(AccountingInvoice::INVOICE_STATUS_AUTHORISED);
        //\Log::debug('BEFORE SAVE');
        $response = $xeroInvoice->save();
       // \Log::debug('$response');

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function updateInvoice(string $reference)
    {
        $xeroInvoice = $this->getXeroInvoice();
        $xeroInvoice->setReference($reference);
        $response = $xeroInvoice->save();

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function updateDueDate($dueDate)
    {
        $xeroInvoice = $this->getXeroInvoice();
        $xeroInvoice->setDueDate(new Carbon($dueDate));
        $response = $xeroInvoice->save();

        if ($response) {
            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function updateLineItems()
    {
        $xeroInvoice = $this->getXeroInvoice();
        $lineItemService = new XeroLineItemService($this->invoice, $this->company);

        // need to remove all line items and add the new ones;
        $xeroInvoice->getLineItems()->removeAll();
        foreach ($this->invoice->invoiceJobRecords as $record) {
            $lineItem = $lineItemService->constructInvoiceLineItem($this->xero, $record);
            $xeroInvoice->addLineItem($lineItem);
        }

        $response = $xeroInvoice->save();
        if ($response) {

            $this->invoice->payload = json_encode($response->getElements());
            $this->invoice->save();
        }

        return $response;
    }


    public function getContact(Client $client, Entity $entity = null): Contact
    {
       // \Log::debug('Inside getContact');
        if ($entity) {
           // \Log::debug('Inside entity');
          //  \Log::debug(var_dump($entity));
          //  \Log::debug('Object ID');
           // \Log::debug(var_dump($entity->xero_contact_id));
            //\Log::debug('Array ID');
            //Log::debug(var_dump($entity['xero_contact_id']));
            $ent = $this->xero->loadByGUID(Contact::class, $entity->xero_contact_id);
            //Log::debug(var_dump($ent));
            return $ent;
        }
       // \Log::debug('rest case getContact');

        return $this->xero->loadByGUID(Contact::class, $client->xero_contact_id);
    }


    public function normaliseRounding()
    {
       // \Log::debug('INSIDE NORMALISE ROUNDING');
        $xeroPayload = json_decode($this->invoice->payload);
        $xeroPayload = $xeroPayload[0];

        // connect to the rounding service
        $roundingService = new XeroRoundingLineItemService($this->xero, $this->invoice, $this->company);
       // \Log::debug('$rounding Service');
        $roundingValue = $roundingService->getRoundingValue(json_encode($xeroPayload));

       // \Log::debug('$rounding Value');

        if ($roundingValue && round((float) $roundingValue, 2) != 0) {
            // do rounding if possible
            \Log::debug('$roundingValue if');
            $roundingService->updateInvoice($this->getXeroInvoice(), $this->invoice, $roundingValue);
        } else {
            // if no rounding needed
          //  \Log::debug('$roundingValue else');
            $this->authorisedInvoice();
        }
    }
}
