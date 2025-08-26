<?php

namespace App\Http\ViewComposers;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorsComposer
{
    /**
     * A collection of all the vendors in the company
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $vendors;

    /**
     * Create a new view composer instance.
     *
     * @return void
     */
    public function __construct(Request $request)
    {
        if ($request->user()->hasRole(['owner', 'admin', 'manager'])) {
            // Get the user's company choice
            $company = $request->user()->companyChoice->company;

            // Get all the active vendors in the selected company
            // $this->vendors = $company->vendors()->where('is_active', true)
            //     ->with('user')
            //     ->get();
        }
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // if (request()->user()->hasRole(['owner', 'admin', 'manager'])) {
        // Send the data to the view
        // $view->with('vendors', $this->vendors);
        // }
    }
}
