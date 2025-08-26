<?php

namespace App\Services\Xero\Modules\JobHandler;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroContactService;
use App\Services\Xero\Modules\XeroInvoiceService;

class CreateXeroInvoiceHandler
{
    private $invoice;
    private $token;

    public function __construct(Invoice $invoice, XeroToken $token)
    {
        $this->invoice = $invoice;
        $this->token = $token;
    }

    public function createXeroInvoice()
    {
        $this->createXeroContact();

        $xeroInvoiceService = new XeroInvoiceService($this->invoice, $this->token, $this->invoice->client->company);
        $xeroInvoiceService->createInvoice();
    }


    public function updateXeroInvoiceRounding()
    {
        $xeroInvoiceService = new XeroInvoiceService($this->invoice, $this->token, $this->invoice->client->company);
        $xeroInvoiceService->normaliseRounding();
    }


    public function createXeroContact()
    {
        // check contact first
        if ($this->invoice->entity) {
            // use entity case
            if (!$this->invoice->entity->xero_contact_id) {
                $xeroContactService = new XeroContactService($this->invoice->client, $this->invoice->entity, $this->token, $this->invoice->client->company);
                $xeroContactService->createContact();
            }
        } else {
            if (!$this->invoice->client->xero_contact_id) {
                $xeroContactService = new XeroContactService($this->invoice->client, null, $this->token, $this->invoice->client->company);
                $xeroContactService->createContact();
            }
        }
    }
}
