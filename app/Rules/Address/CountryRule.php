<?php

namespace App\Rules\Address;

use App\Http\Services\CountryService;
use Illuminate\Validation\Rule;

class CountryRule extends Rule
{
    /**
     * Determine if the validation rule passes.
     * @return bool
     */
    public static function validCountry()
    {
        // Create a new instance of the country service
        $countryService = new CountryService();
        // Get all the country codes
        $countryCodes = array_keys($countryService->getCountries());
        return self::in($countryCodes);
    }
}
