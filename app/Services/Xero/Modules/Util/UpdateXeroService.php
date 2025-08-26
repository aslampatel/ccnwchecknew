<?php

namespace App\Services\Xero\Modules\Util;

use App\Jobs\ChangeXeroCreditNoteStatus;
use App\Jobs\ChangeXeroInvoiceStatus;
use App\Jobs\UpdateXeroJob;
use App\Jobs\Xero\UpdateXeroCreditNoteJob;
use App\Models\Invoice;

class UpdateXeroService
{
    private $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }


    public function dispatchUpdate(bool $updateLineItem)
    {
        if ($this->invoice->type == Invoice::REGULAR_INVOICE) {
            if ($this->invoice->xero_id && !$this->invoice->is_xero_voided) dispatch(new UpdateXeroJob($this->invoice, $updateLineItem));
        } elseif ($this->invoice->type == Invoice::CREDIT_NOTE) {
            // add a support for credit note
            if ($this->invoice->xero_id && !$this->invoice->is_xero_voided) dispatch(new UpdateXeroCreditNoteJob($this->invoice, $updateLineItem));
        }
    }



    public function dispatchDelete()
    {
        if ($this->invoice->xero_id && !$this->invoice->is_xero_voided) {
            if ($this->invoice->type == Invoice::REGULAR_INVOICE) {
                dispatch(new ChangeXeroInvoiceStatus($this->invoice, Invoice::XERO_DELETED));
            } elseif ($this->invoice->type == Invoice::CREDIT_NOTE) {
                dispatch(new ChangeXeroCreditNoteStatus($this->invoice, Invoice::XERO_DELETED));
            }
        }
    }
}
