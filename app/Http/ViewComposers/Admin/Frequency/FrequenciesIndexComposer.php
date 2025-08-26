<?php

namespace App\Http\ViewComposers\Admin\Frequency;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\FrequencyRules;
use Illuminate\View\View;
use App\Models\Company;
use Recurr\Transformer\TextTransformer;
use Recurr\Rule;

class FrequenciesIndexComposer
{
    /**
     * An instance of the Company
     *
     * @var App\Models\Company
     */
    private $company;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get an instance of the user making the request
        $user = $request->user()->load('companyChoice');
        // Get the user's company choice
        $companyChoice = $user->companyChoice;
        // Get the id of the company choice
        $companyId = $companyChoice ? $companyChoice->company_id : null;
        // Get the company we're showing the data for
        $this->company = Company::withTrashed()
                                ->where('id', $companyId)
                                ->with('organisation')
                                ->with('frequencyRules.jobs')
                                ->first();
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
        // The organisation this company belongs to
        $organisation = $company ? $company->organisation : [];
        // The frequency rules belonging to this company
        $frequencies = $company ? $company->frequencyRules : [];
        // Send the data
        return compact('company', 'organisation', 'frequencies');
    }
}
