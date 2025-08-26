<?php

namespace App\Services\Xero\Modules\LineItem;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use XeroPHP\Application;
use XeroPHP\Models\Accounting\LineItem;
use XeroPHP\Models\Accounting\TaxType;

class XeroLineItemService
{
    private $invoice;
    private $company;

    public function __construct(Invoice $invoice, Company $company)
    {
        $this->invoice = $invoice;
        $this->company = $company;
    }


    public function getCreditNoteTotal(): float
    {
        $subtotal = 0;
        foreach ($this->invoice->invoiceJobRecords as $record) {
            $subtotal += $record->subtotal;
        }
        return $subtotal;
    }

    /**
     * abstraction of meta data
     */
    protected function constructLineItemMeta(LineItem $lineItem): LineItem
    {
        $lineItem->setQuantity(1);
        $lineItem->setAccountCode($this->company->id == 1 ? 560 : 200);

        if ($this->company->country == 'Australia') {
            $lineItem->setTaxType(TaxType::AUSTRALIAN_OUTPUT);
        } else {
            $lineItem->setTaxType(TaxType::NEW_ZEALAND_OUTPUT2);
        }

        return $lineItem;
    }


    public function constructCreditNoteLineItem(Application $xero, float $subtotal): LineItem
    {
        $lineItem = new LineItem($xero);

        // Setting up Xero Invoice Line
        $creditNoteLink = route('admin.invoices.show', ['invoice' => $this->invoice->id]);
        $lineItem->setDescription("Credit note for invoice #{$this->invoice->id}. Please refer to this link: {$creditNoteLink}");

        // normalise in xero
        $subtotal = -1 * $subtotal;
        $lineItem->setUnitAmount($subtotal);

        // $rate =  $this->company->tax / 100;
        // $lineItem->setTaxAmount($subtotal * $rate);

        $lineItem = $this->constructLineItemMeta($lineItem);
        return $lineItem;
    }


    public function constructInvoiceLineItem(Application $xero, InvoiceJobRecord $record): LineItem
    {
        $lineItem = new LineItem($xero);
        // Setting up Xero Invoice Line
        if ($record->job) {
            $lineItem->setDescription("{$record->job->name} (ID: {$record->job->id})");
        } else {
            $lineItem->setDescription($record->notes);
        }

        $lineItem->setUnitAmount($record->subtotal);

        $rate =  $this->company->tax / 100;
        $tax =  ($record->subtotal) * $rate;
        $lineItem->setTaxAmount($tax);

        // $lineItem->setLineAmount($record->total);

        $lineItem = $this->constructLineItemMeta($lineItem);
        return $lineItem;
    }
}
