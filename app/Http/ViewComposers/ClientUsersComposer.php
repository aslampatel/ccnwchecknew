<?php

namespace App\Http\ViewComposers;

use App\Models\Role;
use App\Models\Client;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class ClientUsersComposer
{
    /**
     * Store an instance of the client
     *
     * @var App\Models\Client
     */
    private $client;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->client = Client::whereId($request->client->id)->with(['invites' => function($query) {
                            return $query->where('role_id', Role::whereName('client-admin')->first()->id)
                                         ->orWhere('role_id', Role::whereName('client-reviewer')->first()->id);
                        }])->withUsersByRole(['client-admin', 'client-reviewer'])->first();

        // Get a collection of roles to be used in the form
        $this->roles = Role::whereIn('name', ['client-admin'])->get();
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // The company
        $client = $this->client;
        // The client users
        $users = $client->users;
        // The invites
        $invites = $client->invites;
        // The roles to choose from
        $roles = $this->roles;
        // Send the data to the view
        $view->with(compact(
            'client',
            'users',
            'invites',
            'roles'));
    }
}
