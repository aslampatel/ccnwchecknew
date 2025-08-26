<?php

namespace App\Services\Invoice\Email;

use App\Models\User;
use App\Models\Invoice;
use App\Notifications\SendInvoice;


class TriggerEmailService
{
    protected $invoice;
    private $send_csv;
    private $send_pdf;

    public function __construct(Invoice $invoice, $send_pdf = false, $send_csv = false)
    {
        $this->invoice = $invoice;
        $this->send_pdf = $send_pdf;
        $this->send_csv = $send_csv;
    }

    /**
     * send invoice to entity
     */
    public function sendToEntity()
    {
        if (!empty($this->invoice->entity->email) && !empty(trim($this->invoice->entity->email))) {
            $emails = explode(',', $this->invoice->entity->email);
            if (!empty($emails)) {
                ((new User)->fill(['email' => $emails]))->notify(new SendInvoice($this->invoice, $this->send_pdf, $this->send_csv));
            }
        } else {
            $this->sendToClient();
        }
    }


    /**
     * send invoice to client
     */
    public function sendToClient()
    {
        if (!empty($this->invoice->client->acc_email) && !empty(trim($this->invoice->client->acc_email))) {
            $emails = explode(',', $this->invoice->client->acc_email);
            if (!empty($emails)) {
                ((new User)->fill(['email' => $emails]))->notify(new SendInvoice($this->invoice, $this->send_pdf, $this->send_csv));
            }
        }
    }
}
