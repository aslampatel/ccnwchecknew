<?php

namespace App\Http\Services;
use App\Models\JobType;

class JobTypesService
{
    /**
     * Return an array of all the job types and their code.
     *
     * @return array
     */
    public function getJobTypes() : array
    {
        return [
            "Inside" => "Inside",
            "Outside" => "Outside",
            "Inside & Outside" => "Inside & Outside",
        ];
    }

    /**
     * Get the name of a job type based on its code.
     *
     * @param  string  $countryCode
     * @return string
     */
    public function getJobTypeByCode(string $code)
    {
        return $this->getJobTypes()[$code];
    }

    /**
     * Get all the job codes available
     *
     * @return array
     */
    public function getJobTypeCodes()
    {
        return array_keys($this->getJobTypes());
    }

    /**
     * Generate a Job Type code
     *
     * @return string
     */
    public function randomCountryCode()
    {
        // Get all the job type codes
        $codes = $this->getJobTypeCodes();
        // return a random job type code
        return $codes[mt_rand(0, count($codes) - 1)];
    }
}
