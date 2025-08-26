<?php

namespace App\Services\Aworka\Models;

class LuxotticaModel extends BaseModel
{

    protected $client;
    protected $entity;
    protected $address1;
    protected $suburb;
    protected $state;
    protected $postcode;
    protected $emailAddress;
    protected $name;
    protected $storeCode;
    protected $round;
    protected $price;
    protected $frequency;
    protected $day;
    protected $nextDue;
    protected $notes;


    public function __construct()
    {
        $this->arrayable = [
            'client' => 'client',
            'entity' => 'entity',
            'address1' => 'address1',
            'suburb' => 'suburb',
            'state' => 'state',
            'postcode' => 'postcode',
            'emailAddress' => 'emailAddress',
            'name' => 'name',
            'storeCode' => 'storeCode',
            'round' => 'round',
            'price' => 'price',
            'frequency' => 'frequency',
            'day' => 'day',
            'next_due' => 'nextDue',
            'notes' => 'notes',
        ];
    }


    /**
     * Get the value of client
     */
    public function getClient()
    {
        return $this->client;
    }

    /**
     * Set the value of client
     *
     * @return  void
     */
    public function setClient(string $client): void
    {
        $this->client = $client;
    }

    /**
     * Get the value of entity
     */
    public function getEntity(): string
    {
        return $this->entity;
    }

    /**
     * Set the value of entity
     *
     * @return  void
     */
    public function setEntity(string $entity): void
    {
        $this->entity = $entity;
    }

    /**
     * Get the value of address1
     */
    public function getAddress1(): string
    {
        return $this->address1;
    }

    /**
     * Set the value of address1
     *
     * @return  void
     */
    public function setAddress1(string $address1): void
    {
        $this->address1 = $address1;
    }

    /**
     * Get the value of suburb
     */
    public function getSuburb(): string
    {
        return $this->suburb;
    }

    /**
     * Set the value of suburb
     *
     * @return  void
     */
    public function setSuburb(string $suburb): void
    {
        $this->suburb = $suburb;
    }

    /**
     * Get the value of state
     */
    public function getState(): string
    {
        return $this->state;
    }

    /**
     * Set the value of state
     *
     * @return  void
     */
    public function setState(string $state): void
    {
        $this->state = $state;
    }

    /**
     * Get the value of postcode
     */
    public function getPostcode(): int
    {
        return $this->postcode;
    }

    /**
     * Set the value of postcode
     *
     * @return  void
     */
    public function setPostcode(int $postcode): void
    {
        $this->postcode = $postcode;
    }

    /**
     * Get the value of emailAddress
     */
    public function getEmailAddress(): string
    {
        return $this->emailAddress;
    }

    /**
     * Set the value of emailAddress
     *
     * @return  void
     */
    public function setEmailAddress(string $emailAddress): void
    {
        $this->emailAddress = $emailAddress;
    }

    /**
     * Get the value of name
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Set the value of name
     *
     * @return  void
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Get the value of storeCode
     */
    public function getStoreCode()
    {
        return $this->storeCode;
    }

    /**
     * Set the value of storeCode
     *
     * @return  void
     */
    public function setStoreCode($storeCode): void
    {
        $this->storeCode = $storeCode;
    }

    /**
     * Get the value of round
     */
    public function getRound(): string
    {
        return $this->round;
    }

    /**
     * Set the value of round
     *
     * @return  void
     */
    public function setRound(string $round): void
    {
        $this->round = $round;
    }

    /**
     * Get the value of price
     */
    public function getPrice()
    {
        return $this->price;
    }

    /**
     * Set the value of price
     *
     * @return  void
     */
    public function setPrice($price): void
    {
        $this->price = $price;
    }

    /**
     * Get the value of frequency
     */
    public function getFrequency(): string
    {
        return $this->frequency;
    }

    /**
     * Set the value of frequency
     *
     * @return  void
     */
    public function setFrequency(string $frequency): void
    {
        $this->frequency = $frequency;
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
     * @return  void
     */
    public function setNotes($notes): void
    {
        $this->notes = $notes;
    }

    /**
     * Get the value of nextDue
     */
    public function getNextDue()
    {
        return $this->nextDue;
    }

    /**
     * Set the value of nextDue
     *
     * @return  void
     */
    public function setNextDue($nextDue): void
    {
        $this->nextDue = $nextDue;
    }

    /**
     * Get the value of day
     */
    public function getDay()
    {
        return $this->day;
    }

    /**
     * Set the value of day
     *
     * @return  void
     */
    public function setDay($day): void
    {
        $this->day = $day;
    }
}
