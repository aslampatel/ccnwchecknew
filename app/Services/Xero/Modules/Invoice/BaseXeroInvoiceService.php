<?php

namespace App\Services\Xero\Modules\Invoice;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\XeroToken;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\CreditNote;
use XeroPHP\Models\Accounting\Invoice as AccountingInvoice;

class BaseXeroInvoiceService
{
    protected $invoice;
    protected $xero;
    protected $company;

    public function __construct(Invoice $invoice,  XeroToken $xeroToken, Company $company)
    {
        $this->invoice = $invoice;
        $this->company = $company;
        $this->xero = new Application($xeroToken->access_token, $company->xeroTenant->xero_tenant_id);
        $this->xero->setConfigOption('xero', 'unitdp', 4); // set the floating point precision
    }


    public function getXeroCreditNote(): CreditNote
    {
        return $this->xero->loadByGUID(CreditNote::class, $this->invoice->xero_id);
    }

    public function getXeroInvoice(): AccountingInvoice
    {
        $xeroInvoice = $this->xero->loadByGUID(AccountingInvoice::class, $this->invoice->xero_id);

        return $xeroInvoice;
    }
}
