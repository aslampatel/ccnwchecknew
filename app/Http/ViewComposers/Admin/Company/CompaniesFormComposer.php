<?php

namespace App\Http\ViewComposers\Admin\Company;

use Illuminate\Support\Facades\Route;
use App\Http\Services\CountryService;
use App\Http\Services\CurrencyService;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Company;
use Illuminate\View\View;
use Auth;

class CompaniesFormComposer
{
    /**
     * Store the company
     *
     * @var App\Models\Company
     */
    private $company;

    /**
     * Store the organisation
     *
     * @var App\Models\Organisation
     */
    private $organisation;

    /**
     * Store an instance of the country service
     *
     * @var App\Http\Services\CountryService
     */
    private $countryService;

    /**
     * Store an instance of the currency service
     *
     * @var App\Http\Services\CurrencyService
     */
    private $currencyService;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(Request $request, CountryService $countryService, CurrencyService $currencyService)
    {
        // Get an instance of the company with its address
        $this->company = Company::withTrashed()
                                ->where('id', $request->companyId)
                                ->with(['address' => function($query) {
                                    $query->withTrashed();
                                }])
                                ->first();
        // Get an instance of the organisation
        $this->organisation = Organisation::withTrashed()
                                          ->where('id', $request->organisationId)
                                          ->first();
        // Store an instance of the company service
        $this->countryService = $countryService;
        // Store an instance of the currency service
        $this->currencyService = $currencyService;
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Get the current route name
        $currentRoute = Route::currentRouteName();
        // Get the data to be sent to the views
        $data = $this->getViewData($currentRoute);
        // Send the data to the view
        $view->with($data);
    }

    /**
     * Get the data to be sent to the view based on the
     * current route name.
     *
     * @param  string $routeName
     * @return Illuminate\Database\Eloquent\Builder
     */
    protected function getViewData(string $routeName)
    {
        // The company
        $company = $this->company;
        // Its organisation
        $organisation = $this->organisation;
        // A list of all the countries
        $countries = $this->countryService->getCountries();
        // A list of all the currencies
        $currencies = $this->currencyService->getCurrencies();

        switch($routeName) {
            case 'admin.companies.create':
                return compact('organisation', 'countries', 'currencies');
            case 'admin.companies.edit':
                return compact('organisation', 'company', 'countries', 'currencies');
            case 'admin.companies.show':
                // Check if the company is editable
                $editable = $organisation->getOriginal('is_active')
                                    && $company->getOriginal('is_active');
                return compact('organisation', 'company', 'editable');
        }
    }
}
