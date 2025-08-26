<?php

namespace App\Http\ViewComposers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RulesComposer
{
    /**
     * A collection of all the rules in the company
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $rules;

    /**
     * Create a new view composer instance.
     *
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get all the frequency rules in the user's selected company
        $this->rules = $request->user()->companyChoice->company->frequencyRules;
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Send the data to the view
        $view->with('rules', $this->rules);
    }
}
