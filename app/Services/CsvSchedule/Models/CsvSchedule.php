<?php

namespace App\Services\CsvSchedule\Models;

use App\Services\CsvSchedule\Models\BaseModel;

class CsvSchedule extends BaseModel
{
    protected $invoiceNumber;
    protected $paid;
    protected $shop;
    protected $notes;
    protected $frequencyOut;
    protected $frequencyIn;
    protected $extraOut;
    protected $datesOut;
    protected $datesIn;
    protected $extraIn;

    public function __construct()
    {
        $this->arrayable = [
            'shop' => 'shop',
            'invoiceNumber' => 'invoiceNumber',
            'paid' => 'paid',
            'notes' => 'notes',

            'frequencyOut' => 'frequencyOut',
            'extraOut' => 'extraOut',
            'datesOut' => 'datesOut',

            'frequencyIn' => 'frequencyIn',
            'extraIn' => 'extraIn',
            'datesIn' => 'datesIn',

        ];
    }

    /**
     * @return array
     */
    public function getArrayable(): array
    {
        return $this->arrayable;
    }


    /**
     * Get the value of invoiceNumber
     */
    public function getInvoiceNumber()
    {
        return $this->invoiceNumber;
    }

    /**
     * Set the value of invoiceNumber
     *
     * @return  self
     */
    public function setInvoiceNumber($invoiceNumber)
    {
        $this->invoiceNumber = $invoiceNumber;

        return $this;
    }

    /**
     * Get the value of invoicePrice
     */
    public function getPaid()
    {
        return $this->paid;
    }

    /**
     * Set the value of invoicePrice
     *
     * @return  self
     */
    public function setPaid($paid)
    {
        $this->paid = $paid;

        return $this;
    }

    /**
     * Get the value of shop
     */
    public function getShop()
    {
        return $this->shop;
    }

    /**
     * Set the value of shop
     *
     * @return  self
     */
    public function setShop($shop)
    {
        $this->shop = $shop;

        return $this;
    }

    /**
     * Get the value of notes
     */
    public function getNotes()
    {
        return $this->notes;
    }

    /**
     * Set the value of notes
     *
     * @return  self
     */
    public function setNotes($notes)
    {
        $this->notes = $notes;

        return $this;
    }

    /**
     * Get the value of frequencyOut
     */
    public function getFrequencyOut()
    {
        return $this->frequencyOut;
    }

    /**
     * Set the value of frequencyOut
     *
     * @return  self
     */
    public function setFrequencyOut($frequencyOut)
    {
        $this->frequencyOut = $frequencyOut;

        return $this;
    }

    /**
     * Get the value of frequencyIn
     */
    public function getFrequencyIn()
    {
        return $this->frequencyIn;
    }

    /**
     * Set the value of frequencyIn
     *
     * @return  self
     */
    public function setFrequencyIn($frequencyIn)
    {
        $this->frequencyIn = $frequencyIn;

        return $this;
    }

    /**
     * Get the value of extraOut
     */
    public function getExtraOut()
    {
        return $this->extraOut;
    }

    /**
     * Set the value of extraOut
     *
     * @return  self
     */
    public function setExtraOut($extraOut)
    {
        $this->extraOut = $extraOut;

        return $this;
    }

    /**
     * Get the value of extraIn
     */
    public function getExtraIn()
    {
        return $this->extraIn;
    }

    /**
     * Set the value of extraIn
     *
     * @return  self
     */
    public function setExtraIn($extraIn)
    {
        $this->extraIn = $extraIn;

        return $this;
    }

    /**
     * Get the value of datesOut
     */
    public function getDatesOut()
    {
        return $this->datesOut;
    }

    /**
     * Set the value of datesOut
     *
     * @return  self
     */
    public function setDatesOut($datesOut)
    {
        $this->datesOut = $datesOut;

        return $this;
    }

    /**
     * Get the value of datesIn
     */
    public function getDatesIn()
    {
        return $this->datesIn;
    }

    /**
     * Set the value of datesIn
     *
     * @return  self
     */
    public function setDatesIn($datesIn)
    {
        $this->datesIn = $datesIn;

        return $this;
    }
}
