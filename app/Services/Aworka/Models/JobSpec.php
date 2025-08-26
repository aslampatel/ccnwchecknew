<?php

namespace App\Services\Aworka\Models;

use App\Services\CsvSchedule\Models\BaseModel;

class JobSpec extends BaseModel
{
    protected $customerName;
    protected $customerCompany;
    protected $customerAddress;
    protected $customerPostcode;
    protected $customerPhone1;
    protected $customerPhone2;
    protected $customerPhone3;
    protected $customerEmail;
    protected $customerRef;
    protected $customerLat;
    protected $customerLong;
    protected $paymentMethod;
    protected $paymentFrequency;
    protected $goCardlessMandate;
    protected $customerNotes;
    protected $startingBalance;
    protected $startingBalanceDate;
    protected $balance;
    protected $balanceDate;
    protected $user;
    protected $round;
    protected $roundAddress;
    protected $day;
    protected $roundIndex;
    protected $reference;
    protected $jobContactName;
    protected $jobCompany;
    protected $jobAddress;
    protected $storeCode;
    protected $jobPostcode;
    protected $jobPhone1;
    protected $jobPhone2;
    protected $jobPhone3;
    protected $jobEmail;
    protected $jobLat;
    protected $jobLong;
    protected $task;
    protected $description;
    protected $notes;
    protected $price;
    protected $salesTax;
    protected $allowedDays;
    protected $frequency;
    protected $timeRequired;
    protected $status;
    protected $appointments;
    protected $startDate;
    protected $lastDoneOrSkipped;
    protected $nextDue;
    protected $salesSource;
    protected $salesSourceRef;
    protected $priceSince;
    protected $aworkaId;
    protected $aworkaVendorId;
    protected $aworkaCustomerId;


    public function __construct()
    {
        $this->arrayable = [
            'customerName' => 'customerName',
            'customerCompany' => 'customerCompany',
            'customerAddress' => 'customerAddress',
            'customerPostcode' => 'customerPostcode',
            'customerPhone1' => 'customerPhone1',
            'customerPhone2' => 'customerPhone2',
            'customerPhone3' => 'customerPhone3',
            'customerEmail' => 'customerEmail',
            'customerRef' => 'customerRef',
            'customerLat' => 'customerLat',
            'customerLong' => 'customerLong',
            'paymentMethod' => 'paymentMethod',
            'paymentFrequency' => 'paymentFrequency',
            'goCardlessMandate' => 'goCardlessMandate',
            'customerNotes' => 'customerNotes',
            'startingBalance' => 'startingBalance',
            'startingBalanceDate' => 'startingBalanceDate',
            'balance' => 'balance',
            'balanceDate' => 'balanceDate',
            'user' => 'user',
            'round' => 'round',
            'roundAddress' => 'roundAddress',
            'reference' => 'reference',
            'jobContactName' => 'jobContactName',
            'jobCompany' => 'jobCompany',
            'jobAddress' => 'jobAddress',
            'storeCode'  => 'storeCode',
            'jobPostcode' => 'jobPostcode',
            'jobPhone1' => 'jobPhone1',
            'jobPhone2' => 'jobPhone2',
            'jobPhone3' => 'jobPhone3',

            'jobEmail' => 'jobEmail',
            'jobLat' => 'jobLat',
            'jobLong' => 'jobLong',
            'task' => 'task',
            'description' => 'description',
            'notes' => 'notes',
            'price' => 'price',
            'salesTax' => 'salesTax',
            'allowedDays' => 'allowedDays',
            'frequency' => 'frequency',
            'timeRequired' => 'timeRequired',
            'status' => 'status',
            'appointments' => 'appointments',
            'startDate' => 'startDate',
            'lastDoneOrSkipped' => 'lastDoneOrSkipped',
            'nextDue'   => 'nextDue',
            'salesSource' => 'salesSource',
            'salesSourceRef' => 'salesSourceRef',
            'priceSince' => 'priceSince',
            'aworkaId' => 'aworkaId',
            'aworkaVendorId' => 'aworkaVendorId',
            'aworkaCustomerId' => 'aworkaCustomerId',
        ];
    }

    /**
     * Get the value of customerName
     */
    public function getCustomerName()
    {
        return $this->customerName;
    }

    /**
     * Set the value of customerName
     *
     * @return  void
     */
    public function setCustomerName($customerName)
    {
        $this->customerName = $customerName;
    }

    /**
     * Get the value of customerCompany
     */
    public function getCustomerCompany()
    {
        return $this->customerCompany;
    }

    /**
     * Set the value of customerCompany
     *
     * @return  void
     */
    public function setCustomerCompany($customerCompany)
    {
        $this->customerCompany = $customerCompany;
    }

    /**
     * Get the value of customerAddress
     */
    public function getCustomerAddress()
    {
        return $this->customerAddress;
    }

    /**
     * Set the value of customerAddress
     *
     * @return  void
     */
    public function setCustomerAddress($customerAddress)
    {
        $this->customerAddress = $customerAddress;
    }

    /**
     * Get the value of customerPostcode
     */
    public function getCustomerPostcode()
    {
        return $this->customerPostcode;
    }

    /**
     * Set the value of customerPostcode
     *
     * @return  void
     */
    public function setCustomerPostcode($customerPostcode)
    {
        $this->customerPostcode = $customerPostcode;
    }

    /**
     * Get the value of customerPhone1
     */
    public function getCustomerPhone1()
    {
        return $this->customerPhone1;
    }

    /**
     * Set the value of customerPhone1
     *
     * @return  void
     */
    public function setCustomerPhone1($customerPhone1)
    {
        $this->customerPhone1 = $customerPhone1;
    }

    /**
     * Get the value of customerPhone2
     */
    public function getCustomerPhone2()
    {
        return $this->customerPhone2;
    }

    /**
     * Set the value of customerPhone2
     *
     * @return  void
     */
    public function setCustomerPhone2($customerPhone2)
    {
        $this->customerPhone2 = $customerPhone2;
    }

    /**
     * Get the value of customerPhone3
     */
    public function getCustomerPhone3()
    {
        return $this->customerPhone3;
    }

    /**
     * Set the value of customerPhone3
     *
     * @return  void
     */
    public function setCustomerPhone3($customerPhone3)
    {
        $this->customerPhone3 = $customerPhone3;
    }

    /**
     * Get the value of customerEmail
     */
    public function getCustomerEmail()
    {
        return $this->customerEmail;
    }

    /**
     * Set the value of customerEmail
     *
     * @return  void
     */
    public function setCustomerEmail($customerEmail)
    {
        $this->customerEmail = $customerEmail;
    }

    /**
     * Get the value of customerRef
     */
    public function getCustomerRef()
    {
        return $this->customerRef;
    }

    /**
     * Set the value of customerRef
     *
     * @return  void
     */
    public function setCustomerRef($customerRef)
    {
        $this->customerRef = $customerRef;
    }

    /**
     * Get the value of customerLat
     */
    public function getCustomerLat()
    {
        return $this->customerLat;
    }

    /**
     * Set the value of customerLat
     *
     * @return  void
     */
    public function setCustomerLat($customerLat)
    {
        $this->customerLat = $customerLat;
    }

    /**
     * Get the value of customerLong
     */
    public function getCustomerLong()
    {
        return $this->customerLong;
    }

    /**
     * Set the value of customerLong
     *
     * @return  void
     */
    public function setCustomerLong($customerLong)
    {
        $this->customerLong = $customerLong;
    }

    /**
     * Get the value of paymentMethod
     */
    public function getPaymentMethod()
    {
        return $this->paymentMethod;
    }

    /**
     * Set the value of paymentMethod
     *
     * @return  void
     */
    public function setPaymentMethod($paymentMethod)
    {
        $this->paymentMethod = $paymentMethod;
    }

    /**
     * Get the value of goCardlessMandate
     */
    public function getGoCardlessMandate()
    {
        return $this->goCardlessMandate;
    }

    /**
     * Set the value of goCardlessMandate
     *
     * @return  void
     */
    public function setGoCardlessMandate($goCardlessMandate)
    {
        $this->goCardlessMandate = $goCardlessMandate;
    }

    /**
     * Get the value of customerNotes
     */
    public function getCustomerNotes()
    {
        return $this->customerNotes;
    }

    /**
     * Set the value of customerNotes
     *
     * @return  void
     */
    public function setCustomerNotes($customerNotes)
    {
        $this->customerNotes = $customerNotes;
    }

    /**
     * Get the value of startingBalance
     */
    public function getStartingBalance()
    {
        return $this->startingBalance;
    }

    /**
     * Set the value of startingBalance
     *
     * @return  void
     */
    public function setStartingBalance($startingBalance)
    {
        $this->startingBalance = $startingBalance;
    }

    /**
     * Get the value of startingBalanceDate
     */
    public function getStartingBalanceDate()
    {
        return $this->startingBalanceDate;
    }

    /**
     * Set the value of startingBalanceDate
     *
     * @return  void
     */
    public function setStartingBalanceDate($startingBalanceDate)
    {
        $this->startingBalanceDate = $startingBalanceDate;
    }

    /**
     * Get the value of user
     */
    public function getUser()
    {
        return $this->user;
    }

    /**
     * Set the value of user
     *
     * @return  void
     */
    public function setUser($user)
    {
        $this->user = $user;
    }

    /**
     * Get the value of round
     */
    public function getRound()
    {
        return $this->round;
    }

    /**
     * Set the value of round
     *
     * @return  void
     */
    public function setRound($round)
    {
        $this->round = $round;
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
    public function setDay($day)
    {
        $this->day = $day;
    }

    /**
     * Get the value of roundIndex
     */
    public function getRoundIndex()
    {
        return $this->roundIndex;
    }

    /**
     * Set the value of roundIndex
     *
     * @return  void
     */
    public function setRoundIndex($roundIndex)
    {
        $this->roundIndex = $roundIndex;
    }

    /**
     * Get the value of reference
     */
    public function getReference()
    {
        return $this->reference;
    }

    /**
     * Set the value of reference
     *
     * @return  void
     */
    public function setReference($reference)
    {
        $this->reference = $reference;
    }

    /**
     * Get the value of jobContactName
     */
    public function getJobContactName()
    {
        return $this->jobContactName;
    }

    /**
     * Set the value of jobContactName
     *
     * @return  void
     */
    public function setJobContactName($jobContactName)
    {
        $this->jobContactName = $jobContactName;
    }

    /**
     * Get the value of jobCompany
     */
    public function getJobCompany()
    {
        return $this->jobCompany;
    }

    /**
     * Set the value of jobCompany
     *
     * @return  void
     */
    public function setJobCompany($jobCompany)
    {
        $this->jobCompany = $jobCompany;
    }

    /**
     * Get the value of jobAddress
     */
    public function getJobAddress()
    {
        return $this->jobAddress;
    }

    /**
     * Set the value of jobAddress
     *
     * @return  void
     */
    public function setJobAddress($jobAddress)
    {
        $this->jobAddress = $jobAddress;
    }

    /**
     * Get the value of jobPostcode
     */
    public function getJobPostcode()
    {
        return $this->jobPostcode;
    }

    /**
     * Set the value of jobPostcode
     *
     * @return  void
     */
    public function setJobPostcode($jobPostcode)
    {
        $this->jobPostcode = $jobPostcode;
    }

    /**
     * Get the value of jobPhone1
     */
    public function getJobPhone1()
    {
        return $this->jobPhone1;
    }

    /**
     * Set the value of jobPhone1
     *
     * @return  void
     */
    public function setJobPhone1($jobPhone1)
    {
        $this->jobPhone1 = $jobPhone1;
    }

    /**
     * Get the value of jobPhone2
     */
    public function getJobPhone2()
    {
        return $this->jobPhone2;
    }

    /**
     * Set the value of jobPhone2
     *
     * @return  void
     */
    public function setJobPhone2($jobPhone2)
    {
        $this->jobPhone2 = $jobPhone2;
    }

    /**
     * Get the value of jobPhone3
     */
    public function getJobPhone3()
    {
        return $this->jobPhone3;
    }

    /**
     * Set the value of jobPhone3
     *
     * @return  void
     */
    public function setJobPhone3($jobPhone3)
    {
        $this->jobPhone3 = $jobPhone3;
    }

    /**
     * Get the value of jobEmail
     */
    public function getJobEmail()
    {
        return $this->jobEmail;
    }

    /**
     * Set the value of jobEmail
     *
     * @return  void
     */
    public function setJobEmail($jobEmail)
    {
        $this->jobEmail = $jobEmail;
    }

    /**
     * Get the value of jobLat
     */
    public function getJobLat()
    {
        return $this->jobLat;
    }

    /**
     * Set the value of jobLat
     *
     * @return  void
     */
    public function setJobLat($jobLat)
    {
        $this->jobLat = $jobLat;
    }

    /**
     * Get the value of jobLong
     */
    public function getJobLong()
    {
        return $this->jobLong;
    }

    /**
     * Set the value of jobLong
     *
     * @return  void
     */
    public function setJobLong($jobLong)
    {
        $this->jobLong = $jobLong;
    }

    /**
     * Get the value of task
     */
    public function getTask()
    {
        return $this->task;
    }

    /**
     * Set the value of task
     *
     * @return  void
     */
    public function setTask($task)
    {
        $this->task = $task;
    }

    /**
     * Get the value of description
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set the value of description
     *
     * @return  void
     */
    public function setDescription($description)
    {
        $this->description = $description;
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
    public function setNotes($notes)
    {
        $this->notes = $notes;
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
    public function setPrice($price)
    {
        $this->price = $price;
    }

    /**
     * Get the value of salesTax
     */
    public function getSalesTax()
    {
        return $this->salesTax;
    }

    /**
     * Set the value of salesTax
     *
     * @return  void
     */
    public function setSalesTax($salesTax)
    {
        $this->salesTax = $salesTax;
    }

    /**
     * Get the value of allowedDays
     */
    public function getAllowedDays()
    {
        return $this->allowedDays;
    }

    /**
     * Set the value of allowedDays
     *
     * @return  void
     */
    public function setAllowedDays($allowedDays)
    {
        $this->allowedDays = $allowedDays;
    }

    /**
     * Get the value of frequency
     */
    public function getFrequency()
    {
        return $this->frequency;
    }

    /**
     * Set the value of frequency
     *
     * @return  void
     */
    public function setFrequency($frequency)
    {
        $this->frequency = $frequency;
    }

    /**
     * Get the value of timeRequired
     */
    public function getTimeRequired()
    {
        return $this->timeRequired;
    }

    /**
     * Set the value of timeRequired
     *
     * @return  void
     */
    public function setTimeRequired($timeRequired)
    {
        $this->timeRequired = $timeRequired;
    }

    /**
     * Get the value of status
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Set the value of status
     *
     * @return  void
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /**
     * Get the value of appointments
     */
    public function getAppointments()
    {
        return $this->appointments;
    }

    /**
     * Set the value of appointments
     *
     * @return  void
     */
    public function setAppointments($appointments)
    {
        $this->appointments = $appointments;
    }

    /**
     * Get the value of startDate
     */
    public function getStartDate()
    {
        return $this->startDate;
    }

    /**
     * Set the value of startDate
     *
     * @return  void
     */
    public function setStartDate($startDate)
    {
        $this->startDate = $startDate;
    }

    /**
     * Get the value of lastDoneOrSkipped
     */
    public function getLastDoneOrSkipped()
    {
        return $this->lastDoneOrSkipped;
    }

    /**
     * Set the value of lastDoneOrSkipped
     *
     * @return  void
     */
    public function setLastDoneOrSkipped($lastDoneOrSkipped)
    {
        $this->lastDoneOrSkipped = $lastDoneOrSkipped;
    }

    /**
     * Get the value of salesSource
     */
    public function getSalesSource()
    {
        return $this->salesSource;
    }

    /**
     * Set the value of salesSource
     *
     * @return  void
     */
    public function setSalesSource($salesSource)
    {
        $this->salesSource = $salesSource;
    }

    /**
     * Get the value of salesSourceRef
     */
    public function getSalesSourceRef()
    {
        return $this->salesSourceRef;
    }

    /**
     * Set the value of salesSourceRef
     *
     * @return  void
     */
    public function setSalesSourceRef($salesSourceRef)
    {
        $this->salesSourceRef = $salesSourceRef;
    }

    /**
     * Get the value of priceSince
     */
    public function getPriceSince()
    {
        return $this->priceSince;
    }

    /**
     * Set the value of priceSince
     *
     * @return  void
     */
    public function setPriceSince($priceSince)
    {
        $this->priceSince = $priceSince;
    }

    /**
     * Get the value of aworkaId
     */
    public function getAworkaId()
    {
        return $this->aworkaId;
    }

    /**
     * Set the value of aworkaId
     *
     * @return  void
     */
    public function setAworkaId($aworkaId)
    {
        $this->aworkaId = $aworkaId;
    }

    /**
     * Get the value of balance
     */
    public function getBalance()
    {
        return $this->balance;
    }

    /**
     * Set the value of balance
     *
     * @return  void
     */
    public function setBalance($balance)
    {
        $this->balance = $balance;
    }

    /**
     * Get the value of balanceDate
     */
    public function getBalanceDate()
    {
        return $this->balanceDate;
    }

    /**
     * Set the value of balanceDate
     *
     * @return  void
     */
    public function setBalanceDate($balanceDate)
    {
        $this->balanceDate = $balanceDate;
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
    public function setNextDue($nextDue)
    {
        $this->nextDue = $nextDue;
    }

    /**
     * Get the value of aworkaVendorId
     */
    public function getAworkaVendorId()
    {
        return $this->aworkaVendorId;
    }

    /**
     * Set the value of aworkaVendorId
     *
     * @return  void
     */
    public function setAworkaVendorId($aworkaVendorId)
    {
        $this->aworkaVendorId = $aworkaVendorId;
    }

    /**
     * Get the value of aworkaCustomerId
     */
    public function getAworkaCustomerId()
    {
        return $this->aworkaCustomerId;
    }

    /**
     * Set the value of aworkaCustomerId
     *
     * @return  void
     */
    public function setAworkaCustomerId($aworkaCustomerId)
    {
        $this->aworkaCustomerId = $aworkaCustomerId;
    }

    /**
     * Get the value of paymentFrequency
     */
    public function getPaymentFrequency()
    {
        return $this->paymentFrequency;
    }

    /**
     * Set the value of paymentFrequency
     *
     * @return  void
     */
    public function setPaymentFrequency($paymentFrequency)
    {
        $this->paymentFrequency = $paymentFrequency;
    }

    /**
     * Get the value of roundAddress
     */
    public function getRoundAddress()
    {
        return $this->roundAddress;
    }

    /**
     * Set the value of roundAddress
     *
     * @return  void
     */
    public function setRoundAddress($roundAddress)
    {
        $this->roundAddress = $roundAddress;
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
    public function setStoreCode($storeCode)
    {
        $this->storeCode = $storeCode;
    }
}
