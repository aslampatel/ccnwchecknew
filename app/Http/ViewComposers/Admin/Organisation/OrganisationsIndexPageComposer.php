<?php

namespace App\Http\ViewComposers\Admin\Organisation;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Organisation;
use Auth;

class OrganisationsIndexPageComposer
{
    /**
     * An instance of the user making the request
     *
     * @var App\Models\User
     */
    private $user;

    /**
     * Instantiate the composer
     *
     * @param Illuminate\Http\Request  $request
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get an instance of the user making the request
        $this->user = $request->user()->load('organisations');
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Get the data to be sent to the views
        $data = $this->getViewData();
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
    protected function getViewData()
    {
        // Check if the authenticated user is an owner
        $isOwner = $this->user->hasRole('owner');
        // Get all the user's organisations
        $organisations = $this->user->organisations;
        // Check if the user has an active organisation
        $activeOrganisation = $this->user->organisations()
                                         ->where('organisations.is_active', TRUE)
                                         ->first();
        return compact('organisations', 'activeOrganisation', 'isOwner');
    }
}
