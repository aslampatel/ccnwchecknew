<?php

namespace App\Http\ViewComposers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class EntitiesComposer
{
    /**
     * A collection of all the clients and entities in the company
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $clients;

    /**
     * Create a new view composer instance.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get an instance of the user's selected company
        $company = $request->user()->companyChoice->company;
        // Get all the clients within the company
        $this->clients = $company->clients()->with('entities')->get();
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
        $view->with('clients', $this->clients);
    }
}
