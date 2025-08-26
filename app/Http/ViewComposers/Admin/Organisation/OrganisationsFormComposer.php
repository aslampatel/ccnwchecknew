<?php

namespace App\Http\ViewComposers\Admin\Organisation;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Organisation;
use Illuminate\View\View;
use App\Models\User;
use Auth;

class OrganisationsFormComposer
{
    /**
     * Store the organisation instance
     *
     * @var App\Models\Organisation
     */
    private $organisation;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get an instance of the organisation
        $this->organisation = Organisation::withTrashed()
                                          ->where('id', $request->organisationId)
                                          ->with('companies')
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
        // The organisation instance
        $organisation = $this->organisation;

        switch($routeName) {
            case 'admin.organisations.create':
                return null;
            case 'admin.organisations.edit':
                return compact('organisation');
            case 'admin.organisations.show':
                // Check whether items under this organisation are editable
                $editable = $organisation->getOriginal('is_active');
                return compact('organisation', 'editable');
        }
    }
}
