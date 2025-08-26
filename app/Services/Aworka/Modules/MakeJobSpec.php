<?php

namespace App\Services\Aworka\Modules;

use App\Services\Aworka\Models\JobSpec;

class MakeJobSpec
{
    protected $line;

    public function __construct(array $line)
    {
        $this->line = $line;
    }

    public function makeJobSpec()
    {
        $jobSpec = new JobSpec;
        $jobSpec->setCustomerName($this->line[0]); // use as client name
        $jobSpec->setCustomerCompany($this->line[1]); // use as entity name
        $jobSpec->setCustomerAddress($this->line[2]);
        $jobSpec->setCustomerPostcode($this->line[3]);  // no value
        $jobSpec->setCustomerPhone1($this->line[4]);
        $jobSpec->setCustomerPhone2($this->line[5]);
        $jobSpec->setCustomerPhone3($this->line[6]);
        $jobSpec->setCustomerEmail($this->line[7]);

        $jobSpec->setCustomerLat($this->line[8]);
        $jobSpec->setCustomerLong($this->line[9]);
        $jobSpec->setCustomerRef($this->line[10]);

        $jobSpec->setPaymentMethod($this->line[11]);

        $jobSpec->setPaymentFrequency($this->line[12]);

        $jobSpec->setGoCardlessMandate($this->line[14]);

        $jobSpec->setCustomerNotes($this->line[15]);

        $jobSpec->setStartingBalance($this->line[16]);

        $jobSpec->setStartingBalanceDate($this->line[17]);

        $jobSpec->setBalance($this->line[18]);
        $jobSpec->setBalanceDate($this->line[19]);

        $jobSpec->setUser($this->line[20]); //vendor
        $jobSpec->setRound($this->line[21]); // round

        $jobSpec->setRoundAddress($this->line[22]);

        $jobSpec->setDay($this->line[23]);
        $jobSpec->setRoundIndex($this->line[24]);
        $jobSpec->setReference($this->line[25]);
        $jobSpec->setJobContactName($this->line[26]);
        $jobSpec->setJobCompany($this->line[27]);
        $jobSpec->setJobAddress($this->line[28]);

        $jobSpec->setStoreCode($this->line[29]);

        $jobSpec->setJobPostcode($this->line[30]);
        $jobSpec->setJobPhone1($this->line[31]);
        $jobSpec->setJobPhone2($this->line[32]);
        $jobSpec->setJobPhone3($this->line[33]);
        $jobSpec->setJobEmail($this->line[34]);
        $jobSpec->setJobLat($this->line[35]);
        $jobSpec->setJobLong($this->line[36]);
        $jobSpec->setTask($this->line[37]);
        $jobSpec->setDescription($this->line[38]);
        $jobSpec->setNotes($this->line[39]);
        $jobSpec->setPrice($this->line[40]);
        $jobSpec->setSalesTax($this->line[41]);
        $jobSpec->setAllowedDays($this->line[42]);
        $jobSpec->setFrequency($this->line[43]);
        $jobSpec->setTimeRequired($this->line[44]);
        $jobSpec->setStatus($this->line[45]);
        $jobSpec->setAppointments($this->line[46]);
        $jobSpec->setStartDate($this->line[47]);
        $jobSpec->setLastDoneOrSkipped($this->line[48]);
        $jobSpec->setNextDue($this->line[49]);
        $jobSpec->setSalesSource($this->line[50]);
        $jobSpec->setSalesSourceRef($this->line[51]);
        $jobSpec->setPriceSince($this->line[52]);
        $jobSpec->setAworkaId($this->line[53]);

        return $jobSpec;
    }
}
