<?php

namespace App\Http\ViewComposers;

use App\Http\Services\CountryService;
use Illuminate\View\View;

class CountriesComposer
{
    /**
     * Store an instance of the country service
     *
     * @var App\Http\Services\CountryService
     */
    private $countryService;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(CountryService $countryService)
    {
        // Store an instance of the country service
        $this->countryService = $countryService;
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        $view->with('countries', $this->countryService->getCountries());
    }
}
