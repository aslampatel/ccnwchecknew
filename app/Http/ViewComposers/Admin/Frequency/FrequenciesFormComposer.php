<?php

namespace App\Http\ViewComposers\Admin\Frequency;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Company;

class FrequenciesFormComposer
{
    /**
     * An instance of the Company
     *
     * @var App\Models\Company
     */
    private $company;

    /**
     * The frequencies to be displayed in the form
     *
     * @var array
     */
    const FREQ = ['YEARLY', 'MONTHLY', 'WEEKLY', 'DAILY'];

    /**
     * The week days to be displayed in the form
     *
     * @var array
     */
    const WEEK_DAYS = [
        'MO' => 'Monday',
        'TU' => 'Tuesday',
        'WE' => 'Wednesday',
        'TH' => 'Thursday',
        'FR' => 'Friday',
        'SA' => 'Saturday',
        'SU' => 'Sunday',
    ];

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
        // Get the id of the frequency being edited
        $frequencyId = $request->frequencyId;
        // Get the company we're showing the data for
        $this->company = Company::withTrashed()
                                ->where('id', $user->companyChoice->company_id)
                                ->with('organisation')
                                ->with(['frequencyRules' => function($query) use ($frequencyId) {
                                    $query->where('frequency_rules.id', $frequencyId);
                                }])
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
        $organisation = $company->organisation;
        // The rule being edited
        $rule = $company->frequencyRules->first();
        // The week days to be displayed
        $week_days = self::WEEK_DAYS;
        // The frequencies to be displayed
        $frequencies = self::FREQ;

        $editable = true;
        switch($routeName) {
            case 'admin.frequencies.create':
                return compact('company', 'organisation', 'week_days', 'frequencies');
            case 'admin.frequencies.edit':
                return compact('company', 'organisation', 'rule', 'week_days', 'frequencies');
            case 'admin.frequencies.show':
                return compact('company', 'organisation', 'rule', 'week_days', 'frequencies');
        }
    }
}
