<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        /** Company Select Form Composer **/
        View::composer(
            [
                'includes.companySelection',
            ],
            'App\Http\ViewComposers\CompanySelectComposer'
        );

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRATOR related view composers
        |--------------------------------------------------------------------------
        |
        | These composers are responsible for populating all the admin user views
        | with data.
        |
        */

        /** Organisations Index page **/
        View::composer(
            [
                'admin.organisations.index',
            ],
            'App\Http\ViewComposers\Admin\Organisation\OrganisationsIndexPageComposer'
        );

        /** Organisations Forms **/
        View::composer(
            [
                'admin.organisations.create',
                'admin.organisations.edit',
                'admin.organisations.show',
            ],
            'App\Http\ViewComposers\Admin\Organisation\OrganisationsFormComposer'
        );

        /** Companies Forms **/
        View::composer(
            [
                'admin.companies.create',
                'admin.companies.edit',
                'admin.companies.show',
            ],
            'App\Http\ViewComposers\Admin\Company\CompaniesFormComposer'
        );

        /** Organisation Level Users (i.e. admins) Index **/
        View::composer(
            [
                'admin.organisations.users.index',
            ],
            'App\Http\ViewComposers\Admin\Organisation\UsersIndexPageComposer'
        );

        /** Organisation Level Users (i.e. admins) Forms **/
        View::composer(
            [
                'admin.organisations.users.create',
                'admin.organisations.users.edit',
                'admin.organisations.users.show',
            ],
            'App\Http\ViewComposers\Admin\Organisation\UsersFormComposer'
        );

        /** Company Level Users (i.e. managers) Index **/
        View::composer(
            [
                'admin.companies.users.index',
            ],
            'App\Http\ViewComposers\Admin\Company\UsersIndexPageComposer'
        );

        /** Company Level Users (i.e. managers) Forms **/
        View::composer(
            [
                'admin.companies.users.create',
                'admin.companies.users.edit',
                'admin.companies.users.show',
            ],
            'App\Http\ViewComposers\Admin\Company\UsersFormComposer'
        );

        /*
        |--------------------------------------------------------------------------
        | COMPANY level views
        |--------------------------------------------------------------------------
        |
        | These composers are responsible for populating all the views with data
        | specific to the user's selected company.
        |
        */

        /** Job rules **/
        View::composer(
            [
                'admin.frequencies.index',
            ],
            'App\Http\ViewComposers\Admin\Frequency\FrequenciesIndexComposer'
        );

        /** Job rules **/
        View::composer(
            [
                'admin.frequencies.create',
                'admin.frequencies.edit',
                'admin.frequencies.show',
            ],
            'App\Http\ViewComposers\Admin\Frequency\FrequenciesFormComposer'
        );



        /** Load Client Users **/
        View::composer(
            [
                'admin.clients.users.index',
            ],
            'App\Http\ViewComposers\ClientUsersComposer'
        );


        /** Load Countries **/
        View::composer(
            [
                'admin.clients.create',
                'admin.clients.edit',
                'admin.entities.create',
                'admin.entities.edit',
                'admin.jobs.create',
                'admin.jobs.edit',
                'admin.vendors.create',
                'admin.vendors.edit',
                'admin.rounds.create',
                'admin.rounds.edit',
            ],
            'App\Http\ViewComposers\CountriesComposer'
        );

        /** Load Rules **/
        View::composer(
            [
                'admin.jobs.create',
                'admin.jobs.edit',
                'admin.jobs.createSchedule',
            ],
            'App\Http\ViewComposers\RulesComposer'
        );

        /** Load Rounds **/
        View::composer(
            [
                'admin.jobs.create',
                'admin.jobs.edit',
            ],
            'App\Http\ViewComposers\RoundsComposer'
        );

        /** Load Roles **/
        View::composer(
            [
                'admin.vendors.create',
                'admin.vendors.edit',
            ],
            'App\Http\ViewComposers\RolesComposer'
        );

        /** Load Vendors **/
        View::composer(
            [
                'admin.rounds.create',
                'admin.rounds.edit',
                'admin.rounds.show',
                'admin.offers.create',
                'admin.jobs.create',
                'admin.jobs.show',
                'admin.jobs.edit'
            ],
            'App\Http\ViewComposers\VendorsComposer'
        );

        /** Load Clients and their entities **/
        View::composer(
            [
                'admin.jobs.create',
                'admin.jobs.edit',
            ],
            'App\Http\ViewComposers\EntitiesComposer'
        );

        /** Load Clients **/
        View::composer(
            [
                'admin.entities.create',
                'admin.entities.edit',
            ],
            'App\Http\ViewComposers\ClientsComposer'
        );

        /** Load Job Types **/
        View::composer(
            [
                'admin.jobs.create',
                'admin.jobs.edit',
                'admin.jobs.show'
            ],
            'App\Http\ViewComposers\JobTypesComposer'
        );

        /** Load History Notes Contexts */
        View::composer(
            [
                'includes.modals.addHistoryNotes',
            ],
            'App\Http\ViewComposers\HistoryContextsComposer'
        );
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
