<?php

namespace App\Services\Xero\Modules\Rounding;

use App\Models\Company;
use App\Models\Invoice;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\Invoice as AccountingInvoice;
use XeroPHP\Models\Accounting\LineItem;
use XeroPHP\Models\Accounting\CreditNote;

class XeroRoundingLineItemService
{
    protected $invoice;
    protected $xero;
    protected $company;

    public function __construct(Application $xero, Invoice $invoice, Company $company)
    {
        $this->invoice = $invoice;
        $this->xero = $xero;
        $this->company = $company;
    }

    private function getInvoiceTotal()
    {
        $subtotal = 0;
        $totalTaxes = 0;
        $rate =  $this->company->tax / 100;
        foreach ($this->invoice->invoiceJobRecords as $record) {
            $subtotal += $record->subtotal;
            $totalTaxes += $record->subtotal * $rate;
        }

        $total = $subtotal + $totalTaxes;

        return $total;
    }

    public function getRoundingValue($response, $isCreditNote = false)
    {
        $actualTotal = $this->getInvoiceTotal();
        if ($isCreditNote) $actualTotal *= -1; // reverse it to positive if credit note

        $response = json_decode($response);
        if (isset($response->Total)) {
            $xeroTotal = (float) $response->Total;
            $roundingTotal =  $xeroTotal - $actualTotal;
            return -1 * $roundingTotal;
        }

        return null;
    }


    public function getRoundingLineItem(float $roundingValue): LineItem
    {
        $lineItem = new LineItem($this->xero);

        $lineItem->setAccountCode(860);
        $lineItem->setDescription("Rounding Error Normalisation (for Accounting Purposes)");
        $lineItem->setQuantity(1);
        $lineItem->setUnitAmount($roundingValue);
        return $lineItem;
    }


    public function updateInvoice(AccountingInvoice $invoice, Invoice $xeroInvoice, float $value)
    {
        $invoice->addLineItem($this->getRoundingLineItem($value));
        $invoice->setStatus(AccountingInvoice::INVOICE_STATUS_AUTHORISED); //make it
        $response = $invoice->save();

        if ($response) {

            // save the detail back to the xeroInvoice
            $xeroInvoice->payload = json_encode($response->getElements());
            $xeroInvoice->save();
        }
    }


    public function updateCreditNote(CreditNote $invoice, Invoice $xeroInvoice, float $value)
    {
        $invoice->addLineItem($this->getRoundingLineItem($value));
        $invoice->setStatus(AccountingInvoice::INVOICE_STATUS_AUTHORISED); //make it
        $response = $invoice->save();

        if ($response) {

            // save the detail back to the xeroInvoice
            $xeroInvoice->payload = json_encode($response->getElements());
            $xeroInvoice->save();
        }
    }
}
