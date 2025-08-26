<?php

namespace App\Http\ViewComposers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RoundsComposer
{
    /**
     * A collection of all the rounds in the company
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $rounds;

    /**
     * Create a new view composer instance.
     *
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get all the frequency rules in the user's selected company
        $this->rounds = $request->user()->companyChoice->company->rounds;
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
        $view->with('rounds', $this->rounds);
    }
}
