<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes...
$this->get('login', 'Auth\LoginController@showLoginForm')->name('login');
$this->post('login', 'Auth\LoginController@login');
$this->post('logout', 'Auth\LoginController@logout')->name('logout');

// Registration Routes...
$this->get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
$this->post('register', 'Auth\RegisterController@register');

// Password Reset Routes...
$this->get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
$this->post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
$this->get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
$this->post('password/reset', 'Auth\ResetPasswordController@reset');

Route::get('/home', 'HomeController@index')->name('captya');
Route::get('/auth/xero/login', 'XeroAuthenticationController@authenticate')->name('xero.login.auth');


Route::get('/i/{record}', 'Admin\Job\Record\RecordsController@proofOfWork')->name('admin.job.record.proof_of_work');
Route::get('/download', 'DownloadController@index')->name('frontend.subcontractor.download');

/** Store the company selection of owner, admin, and manager **/
Route::group(['namespace' => 'BaseControllers'], function () {
    Route::post('/select-company', 'UsersBaseController@select')->name('company.select');
});

Route::middleware(['redirectIfSubcontractor'])->group(function () {
    Route::get('/', 'HomeController@index')->name('captya');
    Route::get('/dashboard', 'HomeController@index')->name('home');
    Route::group(['namespace' => 'Admin', 'as' => 'admin.'], function () {
        /** These are the global settings routes **/
        Route::group(['prefix' => 'organisations'], function () {
            /** ORGANISATION ROUTES **/
            Route::group(['as' => 'organisations.'], function () {
                Route::get('/', 'OrganisationController@index')->name('index');
                Route::get('/create', 'OrganisationController@create')->name('create');
                Route::post('/', 'OrganisationController@store')->name('store');
                Route::get('/{organisationId}/edit', 'OrganisationController@edit')->name('edit');
                Route::get('/{organisationId}', 'OrganisationController@show')->name('show');

                Route::get('/{organisation}/attachments', 'OrganisationController@files')->name('files');
                Route::post('/{organisation}/attachments', 'OrganisationController@upload')->name('upload');
                Route::delete('/{organisation}/attachments/{attachment}', 'OrganisationController@deleteUpload')->name('upload.destroy');

                Route::put('/{organisationId}', 'OrganisationController@update')->name('update');
                Route::delete('/{organisationId}/delete', 'OrganisationController@destroy')->name('destroy');
                Route::patch('/{organisationId}/activate', 'OrganisationController@activate')->name('activate');
                Route::patch('/{organisationId}/deactivate', 'OrganisationController@deactivate')->name('deactivate');

                // Organisation Level Users
                Route::group(['as' => 'users.'], function () {
                    Route::get('/{organisationId}/admins', 'OrganisationUserController@index')->name('index');
                    Route::get('/{organisationId}/admins/{userId}', 'OrganisationUserController@show')->name('show');
                    Route::get('/{organisationId}/admins/{userId}/edit', 'OrganisationUserController@edit')->name('edit');
                    Route::put('/{organisationId}/admins/{userId}', 'OrganisationUserController@update')->name('update');
                    Route::delete('/{organisationId}/admins/{userId}/delete', 'OrganisationUserController@destroy')->name('destroy');
                    Route::patch('/{organisationId}/admins/{userId}/restore', 'OrganisationUserController@restore')->name('restore');
                    Route::patch('/{organisationId}/admins/{userId}/activate', 'OrganisationUserController@activate')->name('activate');
                    Route::patch('/{organisationId}/admins/{userId}/deactivate', 'OrganisationUserController@deactivate')->name('deactivate');
                    Route::get('/{organisationId}/admin/{userId}/join', 'OrganisationUserController@join')->name('join');

                    // Organisation Level User Invitations
                    Route::group(['as' => 'invite.'], function () {
                        Route::post('/{organisationId}/admins/invite', 'InvitesController@store')->name('store');
                        Route::delete('/{organisationId}/admins/invite/{inviteId}', 'InvitesController@destroy')->name('destroy');
                        Route::patch('/{organisationId}/admins/invite/{inviteId}', 'InvitesController@resend')->name('resend');
                    });
                });
            });

            /** COMPANY ROUTES **/
            Route::group(['as' => 'companies.'], function () {
                Route::get('{organisationId}/companies/create', 'CompanyController@create')->name('create');
                Route::post('{organisationId}/', 'CompanyController@store')->name('store');
                Route::get('/{organisationId}/companies/{companyId}/edit', 'CompanyController@edit')->name('edit');
                Route::get('/{organisationId}/companies/{companyId}', 'CompanyController@show')->name('show');

                Route::get('/{organisation}/companies/{company}/attachments', 'CompanyController@files')->name('files');
                Route::post('/{organisation}/companies/{company}/attachments', 'CompanyController@upload')->name('upload');
                Route::delete('/{organisation}/companies/{company}/attachments/{attachment}', 'CompanyController@deleteUpload')->name('upload.destroy');

                Route::put('/{organisationId}/companies/{companyId}', 'CompanyController@update')->name('update');
                Route::delete('/{organisationId}/companies/{company}', 'CompanyController@destroy')->name('destroy');
                Route::patch('/{organisation}/companies/{company}/activate', 'CompanyController@activate')->name('activate');
                Route::patch('/{organisation}/companies/{company}/deactivate', 'CompanyController@deactivate')->name('deactivate');

                // Company Level Users
                Route::group(['as' => 'users.'], function () {
                    Route::get('/{organisationId}/companies/{companyId}/managers/', 'CompanyUserController@index')->name('index');
                    Route::get('/{organisationId}/companies/{companyId}/managers/{userId}/edit', 'CompanyUserController@edit')->name('edit');
                    Route::get('/{organisationId}/companies/{companyId}/managers/{userId}', 'CompanyUserController@show')->name('show');
                    Route::put('/{organisationId}/companies/{companyId}/managers/{userId}', 'CompanyUserController@update')->name('update');
                    Route::delete('/{organisationId}/companies/{companyId}/managers/{userId}', 'CompanyUserController@destroy')->name('destroy');
                    Route::patch('/{organisationId}/companies/{companyId}/managers/{userId}/restore', 'CompanyUserController@restore')->name('restore');
                    Route::patch('/{organisationId}/companies/{companyId}/managers/{userId}/activate', 'CompanyUserController@activate')->name('activate');
                    Route::patch('/{organisationId}/companies/{companyId}/managers/{userId}/deactivate', 'CompanyUserController@deactivate')->name('deactivate');
                    Route::get('/{organisationId}/companies/{companyId}/managers/{userId}/join', 'CompanyUserController@join')->name('join');

                    // Company Level Invitations
                    Route::group(['as' => 'invite.'], function () {
                        Route::post('/{organisationId}/companies/{companyId}/managers/invite', 'InvitesController@store')->name('store');
                        Route::delete('/{organisationId}/companies/{companyId}/managers/invite/{inviteId}', 'InvitesController@destroy')->name('destroy');
                        Route::patch('/{organisationId}/companies/{companyId}/managers/invite/{inviteId}', 'InvitesController@resend')->name('resend');
                    });
                });
            });
        });

        // quotes features
        Route::group(["prefix" => "quotes"], function () {
            Route::group(['as' => 'quotes.'], function () {
                Route::get('/{quote}', 'QuoteController@show')->name('show');
                Route::get('/image/{quote}', 'QuoteController@render')->name('render');
                Route::post('/reply', 'QuoteController@reply')->name('reply');
            });
        });

        /** Company Clients **/
        Route::group(['prefix' => 'clients'], function () {
            // Clients
            Route::group(['as' => 'clients.', 'namespace' => 'Client'], function () {
                Route::get('/', 'ClientsController@index')->name('index');
                Route::get('/data', 'ClientsController@indexData')->name('index.data');

                Route::get('/{client}/edit', 'ClientsController@edit')->name('edit');
                Route::put('/{client}', 'ClientsController@update')->name('update');
                Route::get('/create', 'ClientsController@create')->name('create');
                Route::post('/', 'ClientsController@store')->name('store');
                Route::get('/{client}', 'ClientsController@show')->name('show');
                Route::get('/{client}/attachments', 'ClientsController@files')->name('files');
                Route::post('/{client}/attachments', 'ClientsController@upload')->name('upload');
                Route::delete('/{client}/attachments/{attachment}', 'ClientsController@deleteUpload')->name('upload.destroy');
                Route::patch('/{client}/activate', 'ClientsController@activate')->name('activate');
                Route::patch('/{client}/deactivate', 'ClientsController@deactivate')->name('deactivate');
                Route::delete('/{client}/delete', 'ClientsController@destroy')->name('destroy');
                Route::post('/{client}/notes', 'ClientsController@addRevision')->name('notes.store');
                // Route::delete('/{client}/notes/{revision}', 'ClientsController@destroyRevision')->name('notes.destroy');

                // Client Level Users
                Route::group(['as' => 'users.'], function () {
                    Route::get('/{client}/users', 'ClientUserController@index')->name('index');
                    Route::get('/{client}/users/{user}', 'ClientUserController@show')->name('show');
                    Route::get('/{client}/users/{user}/edit', 'ClientUserController@edit')->name('edit');
                    Route::put('/{client}/users/{user}', 'ClientUserController@update')->name('update');
                    Route::delete('/{client}/users/{user}/delete', 'ClientUserController@destroy')->name('destroy');
                    Route::patch('/{client}/users/{user}/restore', 'ClientUserController@restore')->name('restore');
                    Route::patch('/{client}/users/{user}/activate', 'ClientUserController@activate')->name('activate');
                    Route::patch('/{client}/users/{user}/deactivate', 'ClientUserController@deactivate')->name('deactivate');
                    Route::get('/{client}/users/{user}/join', 'ClientUserController@join')->name('join');

                    // Client Level User Invitations
                    Route::group(['as' => 'invite.'], function () {
                        Route::post('/{client}/users/invite', 'InvitesController@store')->name('store');
                        Route::delete('/{client}/users/invite/{inviteId}', 'InvitesController@destroy')->name('destroy');
                        Route::patch('/{client}/users/invite/{inviteId}', 'InvitesController@resend')->name('resend');
                    });
                });

                // Entities
                Route::group(['as' => 'entities.', 'namespace' => 'Entity'], function () {
                    Route::get('/{client}/entities/{entity}/edit', 'EntitiesController@edit')->name('edit');
                    Route::put('/{client}/entities/{entity}', 'EntitiesController@update')->name('update');
                    Route::get('/{client}/entities/create', 'EntitiesController@create')->name('create');
                    Route::post('/{client}', 'EntitiesController@store')->name('store');
                    Route::get('/{client}/entities/{entity}', 'EntitiesController@show')->name('show');

                    Route::get('/{client}/entities/{entity}/jobs', 'EntitiesController@getJobs')->name('show.jobs');

                    Route::get('/{client}/entities/{entity}/attachments', 'EntitiesController@files')->name('files');
                    Route::post('/{client}/entities/{entity}/attachments', 'EntitiesController@upload')->name('upload');
                    Route::delete('/{client}/entities/{entity}/attachments/{attachment}', 'EntitiesController@deleteUpload')->name('upload.destroy');

                    Route::patch('/{client}/entities/{entity}/activate', 'EntitiesController@activate')->name('activate');
                    Route::patch('/{client}/entities/{entity}/deactivate', 'EntitiesController@deactivate')->name('deactivate');
                    Route::delete('/{client}/entities/{entity}/delete', 'EntitiesController@destroy')->name('destroy');
                    Route::post('/{client}/entities/{entity}/notes', 'EntitiesController@addRevision')->name('notes.store');
                    // Route::delete('/{client}/entities/{entity}/notes/{revision}', 'EntitiesController@destroyRevision')->name('notes.destroy');

                    // Jobs
                    Route::group(['as' => 'jobs.', 'namespace' => 'Job'], function () {
                        Route::get('/{client}/entities/{entity}/jobs/{job}/edit', 'JobsController@edit')->name('edit');
                        Route::put('/{client}/entities/{entity}/jobs/{job}', 'JobsController@update')->name('update');
                        Route::get('{client}/entities/{entity}/jobs/create', 'JobsController@create')->name('create');
                        Route::post('/{client}/entities/{entity}', 'JobsController@store')->name('store');
                        Route::get('/{client}/entities/{entity}/jobs/{job}', 'JobsController@show')->name('show');

                        Route::get('/{client}/entities/{entity}/jobs/{job}/attachments', 'JobsController@files')->name('files');
                        Route::post('/{client}/entities/{entity}/jobs/{job}/attachments', 'JobsController@upload')->name('upload');
                        Route::delete('/{client}/entities/{entity}/jobs/{job}/attachments/{attachment}', 'JobsController@deleteUpload')->name('upload.destroy');

                        Route::patch('/{client}/entities/{entity}/jobs/{job}/activate', 'JobsController@activate')->name('activate');
                        Route::patch('/{client}/entities/{entity}/jobs/{job}/pause', 'JobsController@pause')->name('pause');
                        Route::patch('/{client}/entities/{entity}/jobs/{job}/cancel', 'JobsController@cancel')->name('cancel');
                        Route::patch('/{client}/entities/{entity}/jobs/{job}/deactivate', 'JobsController@deactivate')->name('deactivate');
                        Route::delete('/{client}/entities/{entity}/jobs/{job}/delete', 'JobsController@destroy')->name('destroy');
                        Route::post('/{client}/entities/{entity}/jobs/{job}/notes', 'JobsController@addRevision')->name('notes.store');
                        // Route::delete('/{client}/entities/{entity}/jobs/{job}/notes/{revision}', 'JobsController@destroyRevision')->name('notes.destroy');

                        Route::get('/{client}/entities/{entity}/jobs/{job}/rules', 'JobsController@showRule')->name('rules');
                        Route::get('/{client}/entities/{entity}/jobs/{job}/rules/{id}', 'JobsController@editRule')->name('rules.edit');
                        Route::patch('/{client}/entities/{entity}/jobs/{job}/rules/{id}', 'JobsController@updateRule')->name('rules.update');
                        Route::post('/{client}/entities/{entity}/jobs/{job}/rules', 'JobsController@attachRule')->name('attach');
                        Route::delete('/{client}/entities/{entity}/jobs/{job}/rules', 'JobsController@detachRule')->name('detach');

                        Route::group(['as' => 'records.', 'namespace' => 'Record'], function () {
                            Route::get('{client}/entities/{entity}/jobs/{job}/records/{record}', 'RecordsController@show')->name('show');
                            // Route::get('{client}/entities/{entity}/jobs/{job}/records/{record}/edit', 'RecordsController@edit')->name('edit');
                            // Route::put('{client}/entities/{entity}/jobs/{job}/records/{record}', 'RecordsController@update')->name('update');
                            // Route::get('{client}/entities/{entity}/jobs/{job}/records/create', 'RecordsController@create')->name('create');
                            // Route::post('{client}/entities/{entity}/jobs/{job}', 'RecordsController@store')->name('store');
                            // Route::delete('{client}/entities/{entity}/jobs/{job}/records/{record}/delete', 'RecordsController@destroy')->name('destroy');
                        });
                    });
                });
            });
        });

        /** Company Vendors **/
        Route::group(['prefix' => 'vendors', 'namespace' => 'Vendor'], function () {
            // Vendors
            Route::group(['as' => 'vendors.'], function () {
                Route::get('/', 'VendorsController@index')->name('index');
                Route::get('/data', 'VendorsController@indexData')->name('index.data');
                Route::get('/{vendor}/edit', 'VendorsController@edit')->name('edit');
                Route::put('/{vendor}', 'VendorsController@update')->name('update');
                Route::get('/create', 'VendorsController@create')->name('create');
                Route::post('/', 'VendorsController@store')->name('store');
                Route::get('/{vendor}', 'VendorsController@show')->name('show');

                Route::get('/{vendor}/attachments', 'VendorsController@files')->name('files');
                Route::post('/{vendor}/attachments', 'VendorsController@upload')->name('upload');
                Route::delete('/{vendor}/attachments/{attachment}', 'VendorsController@deleteUpload')->name('upload.destroy');

                Route::patch('/{vendor}/activate', 'VendorsController@activate')->name('activate');
                Route::patch('/{vendor}/deactivate', 'VendorsController@deactivate')->name('deactivate');
                Route::delete('/{vendor}/delete', 'VendorsController@destroy')->name('destroy');
                Route::post('/{vendor}/notes', 'VendorsController@addRevision')->name('notes.store');
                // Route::delete('/{vendor}/notes/{revision}', 'VendorsController@destroyRevision')->name('notes.destroy');


                Route::get('{vendor}/schedules', 'CsvController@index')->name('schedules.download');
            });
        });

        Route::group(['prefix' => 'subcontractors', 'as' => 'subcontractors.'], function () {
            // Subcontractors
            Route::group(['namespace' => 'Subcontractor'], function () {
                Route::get('/', 'SubcontractorsController@index')->name('index');
                Route::get('/{subcontractor}', 'SubcontractorsController@show')->name('show');
                Route::get('/{subcontractor}/edit', 'SubcontractorsController@edit')->name('edit');
                Route::put('/{subcontractor}', 'SubcontractorsController@update')->name('update');
                Route::patch('/{subcontractor}/deactivate', 'SubcontractorsController@deactivate')->name('deactivate');
                Route::patch('/{subcontractor}/activate', 'SubcontractorsController@activate')->name('activate');
                Route::delete('/{subcontractor}', 'SubcontractorsController@destroy')->name('destroy');
            });

            Route::group(['prefix' => 'invites', 'as' => 'invites.'], function () {
                Route::post('/', 'InvitesController@store')->name('create');
                Route::delete('/{inviteId}', 'InvitesController@destroy')->name('destroy');
            });
        });

        /** Company Rounds **/
        Route::group(['prefix' => 'rounds', 'namespace' => 'Round'], function () {
            // Rounds
            Route::group(['as' => 'rounds.'], function () {
                Route::patch('/{round}/assign', 'RoundsController@assign2');
                Route::put('/{round}/unassign', 'RoundsController@unassign');

                Route::get('/', 'RoundsController@index')->name('index');
                Route::get('/map', 'RoundsController@showMap')->name('map');
                Route::get('/{round}/edit', 'RoundsController@edit')->name('edit');
                Route::put('/{round}', 'RoundsController@update')->name('update');
                Route::get('/create', 'RoundsController@create')->name('create');
                Route::get('/data', 'RoundsController@indexData')->name('data.index');
                Route::post('/', 'RoundsController@store')->name('store');
                Route::get('/{round}', 'RoundsController@show')->name('show');
                Route::get('/{round}/jobs', 'RoundsController@getJobs')->name('show.jobs');
                Route::get('/{round}/attachments', 'RoundsController@files')->name('files');
                Route::post('/{round}/attachments', 'RoundsController@upload')->name('upload');
                Route::delete('{round}/attachments/{attachment}', 'RoundsController@deleteUpload')->name('upload.destroy');

                Route::get('/{round}/forecast', 'RoundsController@forecast')->name('forecast');
                // Route::get('/{round}/forecast/table', 'CalendarController@forecastData')->name('forecast.table');
                // Route::get('/{round}/forecast/data', 'CalendarController@forecastData')->name('forecast.data');
                Route::patch('/{round}/pause', 'RoundsController@pause')->name('pause');
                Route::patch('/{round}/activate', 'RoundsController@activate')->name('activate');
                Route::patch('/{round}/deactivate', 'RoundsController@deactivate')->name('deactivate');
                Route::delete('/{round}/delete', 'RoundsController@destroy')->name('destroy');
                Route::post('/{round}/notes', 'RoundsController@addRevision')->name('notes.store');
                // Route::delete('/{round}/notes/{revision}', 'RoundsController@destroyRevision')->name('notes.destroy');

                // Offers
                Route::group(['as' => 'offers.', 'namespace' => 'Offer'], function () {
                    // Route::get('/{round}/offers/{offer}/edit', 'OffersController@edit')->name('edit'); // no method exist
                    // Route::put('/{round}/offers/{offer}', 'OffersController@update')->name('update'); // no method exist
                    Route::get('/{round}/offers/create', 'OffersController@create')->name('create');
                    Route::post('/{round}/offers', 'OffersController@store')->name('store');
                    Route::patch('/{round}/offers/{offer}/accept', 'OffersController@accept')->name('accept');
                    Route::patch('/{round}/offers/{offer}/assign', 'OffersController@assign')->name('assign');
                    Route::delete('/{round}/offers/{offer}/delete', 'OffersController@destroy')->name('destroy');
                });

                // Jobs
                Route::group(['as' => 'jobs.', 'namespace' => 'Job'], function () {
                    Route::get('/{round}/jobs/{job}/edit', 'JobsController@edit')->name('edit');
                    Route::put('/{round}/jobs/{job}', 'JobsController@update')->name('update');
                    Route::get('/{round}/jobs/create', 'JobsController@create')->name('create');
                    Route::post('/{round}/jobs', 'JobsController@store')->name('store');
                    Route::get('/{round}/jobs/{job}', 'JobsController@show')->name('show');

                    Route::get('/{round}/jobs/{job}/attachments', 'JobsController@files')->name('files');
                    Route::post('/{round}/jobs/{job}/attachments', 'JobsController@upload')->name('upload');
                    Route::delete('{round}/jobs/{job}/attachments/{attachment}', 'JobsController@deleteUpload')->name('upload.destroy');

                    Route::patch('/{round}/jobs/{job}/activate', 'JobsController@activate')->name('activate');
                    Route::patch('/{round}/jobs/{job}/pause', 'JobsController@pause')->name('pause');
                    Route::patch('/{round}/jobs/{job}/cancel', 'JobsController@cancel')->name('cancel');
                    Route::patch('/{round}/jobs/{job}/deactivate', 'JobsController@deactivate')->name('deactivate');
                    Route::delete('/{round}/jobs/{job}/delete', 'JobsController@destroy')->name('destroy');
                    Route::post('/{round}/jobs/{job}/notes', 'JobsController@addRevision')->name('notes.store');
                    // Route::delete('/{round}/jobs/{job}/notes/{revision}', 'JobsController@destroyRevision')->name('notes.destroy');

                    Route::get('/{round}/jobs/{job}/rules', 'JobsController@showRule')->name('rules');
                    Route::get('/{round}/jobs/{job}/rules/{id}', 'JobsController@editRule')->name('rules.edit');
                    Route::patch('/{round}/jobs/{job}/rules/{id}', 'JobsController@updateRule')->name('rules.update');
                    Route::post('/{round}/jobs/{job}/rules', 'JobsController@attachRule')->name('attach');
                    Route::delete('/{round}/jobs/{job}/rules', 'JobsController@detachRule')->name('detach');

                    Route::group(['as' => 'records.', 'namespace' => 'Record'], function () {
                        Route::get('/{round}/jobs/{job}/records/{record}', 'RecordsController@show')->name('show');
                        // Route::get('/{round}/jobs/{job}/records/{record}/edit', 'RecordsController@edit')->name('edit');
                        // Route::put('/{round}/jobs/{job}/records/{record}', 'RecordsController@update')->name('update');
                        // Route::get('/{round}/jobs/{job}/records/create', 'RecordsController@create')->name('create');
                        // Route::post('/{round}/jobs/{job}', 'RecordsController@store')->name('store');
                        // Route::delete('/{round}/jobs/{job}/records/{record}/delete', 'RecordsController@destroy')->name('destroy');
                    });
                });
            });
        });
        Route::group(['namespace' => 'Job'], function () {
            Route::group(['prefix' => 'jobs', 'as' => 'jobs.'], function () {
                Route::get('/', 'JobsController@index')->name('index');
                // pass in the datatables api endpoint here
                Route::get('/data', 'JobsController@indexData')->name('index.data');

                Route::get('/{job}/edit', 'JobsController@edit')->name('edit');
                Route::put('/{job}', 'JobsController@update')->name('update');
                Route::get('/create', 'JobsController@create')->name('create');
                Route::post('/', 'JobsController@store')->name('store');
                Route::get('/{job}', 'JobsController@show')->name('show');

                Route::get('/{job}/attachments', 'JobsController@files')->name('files');
                Route::post('/{job}/attachments', 'JobsController@upload')->name('upload');
                Route::delete('/{job}/attachments/{attachment}', 'JobsController@deleteUpload')->name('upload.destroy');

                Route::patch('/{job}/activate', 'JobsController@activate')->name('activate');
                Route::patch('/{job}/pause', 'JobsController@pause')->name('pause');
                Route::patch('/{job}/cancel', 'JobsController@cancel')->name('cancel');
                Route::patch('/{job}/deactivate', 'JobsController@deactivate')->name('deactivate');
                Route::delete('/{job}/delete', 'JobsController@destroy')->name('destroy');
                Route::post('/{job}/notes', 'JobsController@addRevision')->name('notes.store');
                // Route::delete('/{job}/notes/{revision}', 'JobsController@destroyRevision')->name('notes.destroy');

                Route::get('/{job}/rules', 'JobsController@showRule')->name('rules');
                Route::get('/{job}/rules/{id}', 'JobsController@editRule')->name('rules.edit');
                Route::patch('/{job}/rules/{id}', 'JobsController@updateRule')->name('rules.update');
                Route::post('/{job}/rules', 'JobsController@attachRule')->name('attach');
                Route::delete('/{job}/rules', 'JobsController@detachRule')->name('detach');

                Route::group(['as' => 'records.', 'namespace' => 'Record'], function () {
                    Route::get('/{job}/records/{record}', 'RecordsController@show')->name('show');
                    Route::post('/records/image-upload/{record}', 'RecordsController@proofImageUpload')->name('proofimageupload');
                    Route::post('/records/update-data/{record}', 'RecordsController@updateData')->name('updatedata');
                    Route::post('/records/update-vendor-data/{record}', 'RecordsController@updateVendorData')->name('updatevendordata');

                    // Route::get('/{job}/records/{record}/edit', 'RecordsController@edit')->name('edit');
                    // Route::put('/{job}/records/{record}', 'RecordsController@update')->name('update');
                    // Route::get('/{job}/records/create', 'RecordsController@create')->name('create');
                    // Route::post('/{job}', 'RecordsController@store')->name('store');
                    // Route::delete('/{job}/records/{record}/delete', 'RecordsController@destroy')->name('destroy');
                });
            });
        });

        Route::group(['namespace' => 'Entity'], function () {
            Route::group(['prefix' => 'entities', 'as' => 'entities.'], function () {
                Route::get('/', 'EntitiesController@index')->name('index');
                Route::get('/data', 'EntitiesController@indexData')->name('index.data');

                Route::get('/{entity}/edit', 'EntitiesController@edit')->name('edit');
                Route::put('/{entity}', 'EntitiesController@update')->name('update');
                Route::get('/create', 'EntitiesController@create')->name('create');
                Route::post('/', 'EntitiesController@store')->name('store');
                Route::get('/{entity}', 'EntitiesController@show')->name('show');

                Route::get('/{entity}/jobs', 'EntitiesController@getJobs')->name('show.jobs');

                Route::get('/{entity}/attachments', 'EntitiesController@files')->name('files');
                Route::post('/{entity}/attachments', 'EntitiesController@upload')->name('upload');
                Route::delete('/{entity}/attachments/{attachment}', 'EntitiesController@deleteUpload')->name('upload.destroy');

                Route::patch('/{entity}/activate', 'EntitiesController@activate')->name('activate');
                Route::patch('/{entity}/pause', 'EntitiesController@pause')->name('pause');
                Route::patch('/{entity}/cancel', 'EntitiesController@cancel')->name('cancel');
                Route::patch('/{entity}/deactivate', 'EntitiesController@deactivate')->name('deactivate');
                Route::delete('/{entity}/delete', 'EntitiesController@destroy')->name('destroy');
                Route::post('/{entity}/notes', 'EntitiesController@addRevision')->name('notes.store');
                // Route::delete('/{entity}/notes/{revision}', 'EntitiesController@destroyRevision')->name('notes.destroy');

                Route::group(['as' => 'jobs.', 'namespace' => 'Job'], function () {
                    Route::get('/{entity}/jobs/{job}/edit', 'JobsController@edit')->name('edit');
                    Route::put('/{entity}/jobs/{job}', 'JobsController@update')->name('update');
                    Route::get('/{entity}/jobs/create', 'JobsController@create')->name('create');
                    Route::post('/{entity}', 'JobsController@store')->name('store');
                    Route::get('/{entity}/jobs/{job}', 'JobsController@show')->name('show');

                    Route::get('/{entity}/jobs/{job}/attachments', 'JobsController@files')->name('files');
                    Route::post('/{entity}/jobs/{job}/attachments', 'JobsController@upload')->name('upload');
                    Route::delete('/{entity}/jobs/{job}/attachments/{attachment}', 'JobsController@deleteUpload')->name('upload.destroy');

                    Route::patch('/{entity}/jobs/{job}/activate', 'JobsController@activate')->name('activate');
                    Route::patch('/{entity}/jobs/{job}/pause', 'JobsController@pause')->name('pause');
                    Route::patch('/{entity}/jobs/{job}/cancel', 'JobsController@cancel')->name('cancel');
                    Route::patch('/{entity}/jobs/{job}/deactivate', 'JobsController@deactivate')->name('deactivate');
                    Route::delete('/{entity}/jobs/{job}/delete', 'JobsController@destroy')->name('destroy');
                    Route::post('/{entity}/jobs/{job}/notes', 'JobsController@addRevision')->name('notes.store');

                    // Route::delete('/{entity}/jobs/{job}/notes/{revision}', 'JobsController@destroyRevision')->name('notes.destroy');

                    Route::get('/{entity}/jobs/{job}/rules', 'JobsController@showRule')->name('rules');
                    Route::get('/{entity}/jobs/{job}/rules/{id}', 'JobsController@editRule')->name('rules.edit');
                    Route::patch('/{entity}/jobs/{job}/rules/{id}', 'JobsController@updateRule')->name('rules.update');
                    Route::post('/{entity}/jobs/{job}/rules', 'JobsController@attachRule')->name('attach');
                    Route::delete('/{entity}/jobs/{job}/rules', 'JobsController@detachRule')->name('detach');

                    Route::group(['as' => 'records.', 'namespace' => 'Record'], function () {
                        Route::get('/{entity}/jobs/{job}/records/{record}', 'RecordsController@show')->name('show');
                        // Route::get('/{entity}/jobs/{job}/records/{record}/edit', 'RecordsController@edit')->name('edit');
                        // Route::put('/{entity}/jobs/{job}/records/{record}', 'RecordsController@update')->name('update');
                        // Route::get('/{entity}/jobs/{job}/records/create', 'RecordsController@create')->name('create');
                        // Route::post('/{entity}/jobs/{job}', 'RecordsController@store')->name('store');
                        // Route::delete('/{entity}/jobs/{job}/records/{record}/delete', 'RecordsController@destroy')->name('destroy');
                    });
                });
            });
        });

        /** Settings Section **/
        Route::group(['prefix' => 'settings'], function () {
            /** frequencies Section **/
            Route::group(['as' => 'frequencies.'], function () {
                Route::get('/frequencies', 'FrequencyRuleController@index')->name('index');
                Route::get('/frequencies/create', 'FrequencyRuleController@create')->name('create');
                Route::post('/frequencies', 'FrequencyRuleController@store')->name('store');
                Route::get('/frequencies/{frequencyId}', 'FrequencyRuleController@show')->name('show');
                Route::get('/frequencies/{frequencyId}/edit', 'FrequencyRuleController@edit')->name('edit');
                Route::put('/frequencies/{frequencyId}', 'FrequencyRuleController@update')->name('update');
                Route::delete('/frequencies/{frequencyId}', 'FrequencyRuleController@destroy')->name('destroy');
            });

            /** Questions Section **/
            Route::group(['prefix' => 'questions', 'as' => 'questions'], function () {
                Route::get('/', 'ReviewQuestionController@index')->name('index');
                Route::post('/', 'ReviewQuestionController@store')->name('store');
            });
        });

        /** Client Users Section **/
        Route::group(['prefix' => 'users', 'as' => 'users'], function () {
            Route::get('/', 'ClientUserController@index')->name('index');
            Route::post('/', 'ClientUserController@store')->name('store');
            Route::patch('/{userId}', 'ClientUserController@update')->name('update');
            Route::patch('/{userId}/activate', 'ClientUserController@activate')->name('activate');
            Route::patch('/{userId}/deactivate', 'ClientUserController@deactivate')->name('deactivate');
            Route::delete('/{userId}', 'ClientUserController@destroy')->name('destroy');
        });
        
        Route::group(['prefix' => 'paused', 'as' => 'paused.'], function () {
            Route::get('/', 'PausedJobsController@index')->name('index');
        });


        /** Invoice **/
        Route::group(['prefix' => 'invoices', 'as' => 'invoices.'], function () {
            Route::get('/', 'InvoiceController@index')->name('index');
            Route::post('/', 'InvoiceController@store')->name('store');
            Route::get('/create', 'InvoiceController@create')->name('create');
            Route::get('/{invoice}', 'InvoiceController@show')->name('show');
            Route::get('/{invoice}/pos', 'InvoiceController@pos')->name('pos');
            Route::get('/{invoice}/print', 'InvoiceController@print')->name('print');
        });

        /** Invoice Vendor **/
        Route::group(['prefix' => 'vendor_invoices', 'as' => 'vendor_invoices.'], function () {
            Route::get('/', 'VendorInvoiceController@index')->name('index');
            Route::get('/{vendorInvoiceId}', 'VendorInvoiceController@show')->name('show');
            Route::get('/{vendorInvoiceId}/pos', 'VendorInvoiceController@pos')->name('pos');
            Route::get('/{vendorInvoiceId}/print', 'VendorInvoiceController@print')->name('print');
        });

        /** Invoice Subcontractors **/
        Route::group(['prefix' => 'sub_invoices', 'as' => 'sub_invoices'], function () {
            Route::get('/', 'SubcontractorInvoiceController@index')->name('index');
            Route::get('/{subInvoiceId}', 'SubcontractorInvoiceController@show')->name('show');
            // Route::get('/{subInvoiceId}/pos', 'SubcontractorInvoiceController@pos')->name('pos');
            // Route::get('/{subInvoiceId}/print', 'SubcontractorInvoiceController@print')->name('print');
            Route::get('/{subInvoiceId}/paid', 'SubcontractorInvoiceController@paid')->name('paid');
        });

        /** Quality **/
        Route::group(['prefix' => 'qualities', 'as' => 'qualities'], function () {
            Route::get('/', 'QualityController@index')->name('index');
            Route::put('/{record}', 'QualityController@update')->name('update');
        });

        /** Month End Process **/
        Route::group(['prefix' => 'month-end-process', 'as' => 'month-end-process'], function () {
            Route::get('/', 'MonthEndProcessController@index')->name('index');
            Route::post('start/{type}', 'MonthEndProcessController@startProcess')->name('start');
        });


        Route::group(['prefix' => 'v2', 'as' => 'v2.', 'namespace' => 'v2'], function () {
            Route::group(['prefix' => 'records', 'as' => 'records.', 'namespace' => 'Record'], function () {
                Route::put('/{record}', 'RecordController@update')->name('update');
            });

            Route::group(['prefix' => 'clients/{client}', 'as' => 'clients.', 'namespace' => 'Client'], function () {
                Route::get('entities', 'ClientController@entities')->name('entities');
                Route::resource('histories', 'HistoryController', ['only' => ['index']]);
            });

            Route::get('/paused-jobs', 'Jobs\PausedJobsController@index')->name('index');

            Route::group(['as' => 'jobs.', 'namespace' => 'Jobs', 'prefix' => 'jobs'], function () {
                Route::put('pause', 'JobsController@pause')->name('pause');
                Route::put('activate', 'JobsController@activate')->name('activate');
                Route::put('cancel', 'JobsController@cancel')->name('cancel');
                Route::put('/', 'JobsController@update')->name('update');
                Route::get('/', 'JobsController@index')->name('index');

                Route::group(['as' => 'frequency_rules.', 'prefix' => '{job}/frequency_rules'], function () {
                    Route::put('/{frequencyRule}', 'FrequencyRuleController@update')->name('update');
                    Route::delete('/{frequencyRule}', 'FrequencyRuleController@destroy')->name('destroy');
                    Route::post('/', 'FrequencyRuleController@store')->name('store');
                });

                Route::group(['namespace' => 'Record'], function () {
                    Route::resource('{job}/records', 'RecordController', ['only' => ['index']]);
                });

                Route::resource('{job}/histories', 'HistoryController', ['only' => ['index']]);
            });

            Route::group(['namespace' => 'Vendor'], function () {
                Route::resource('vendors', 'VendorController', ['only' => ['show']]);

                Route::group(['prefix' => 'vendors/{vendor}', 'as' => 'vendors.',], function () {
                    Route::group(['prefix' => 'missed_jobs', 'as' => 'missed_jobs.'], function () {
                        Route::get('/', 'MissedJobsController@index')->name('index');
                        Route::get('/csv', 'MissedJobsController@downloadCsv')->name('download_csv');
                    });

                    Route::group(['namespace' => 'MCR',], function () {
                        Route::resource('mcrs', 'MCRController', ['only' => ['index']]);
                        Route::get('mcrs/csv', 'MCRController@download')->name('mcrs.csv');
                    });

                    /** Subcontrator */
                    Route::group(['namespace' => 'Subcontractor'], function () {
                        Route::resource('subcontractors', 'SubcontractorController', ['only' => ['index']]);
                    });

                    Route::resource('histories', 'HistoryController', ['only' => ['index']]);

                    Route::group(['namespace' => 'Forecast',], function () {
                        Route::resource('forecast_exports', 'ForecastExportController', ['only' => ['index',]]);
                        Route::get('forecast_exports/{period}', 'ForecastExportController@show');
                    });
                });
            });



            Route::group(['prefix' => 'dashboard', 'as' => 'dashboard.', 'namespace' => 'Dashboard'], function () {
                Route::group(['prefix' => 'vendors', 'as' => 'vendors.'], function () {
                    Route::get('/{vendor}/monthly-forecasts', 'DashboardController@monthlyForecast')->name('monthlyForecast');
                    Route::get('/{vendor}/last-invoice-jobs', 'DashboardController@previousMonthJobs')->name('previousMonthJobs');
                });

                Route::group(['prefix' => 'companies/{company}', 'as' => 'companies.', 'namespace' => 'Company'], function () {
                    Route::group(['namespace' => 'Admin', 'prefix' => 'admin', 'as' => 'admin.'], function () {
                        Route::resource('jobs', 'JobController', ['only' => ['index']]);
                        Route::resource('notifications', 'NotificationController', ['only' => ['index']]);
                        Route::resource('problem_records', 'ProblemRecordController', ['only' => ['index']]);
                    });
                    Route::group(['namespace' => 'Subcontractor', 'prefix' => 'subcontractors', 'as' => 'subcontractors.'], function () {
                        Route::resource('jobs', 'JobController', ['only' => ['index']]);
                        Route::resource('notifications', 'NotificationController', ['only' => ['index']]);
                    });
                    Route::group(['namespace' => 'Vendor', 'prefix' => 'vendors', 'as' => 'vendors.'], function () {
                        Route::resource('jobs', 'JobController', ['only' => ['index']]);
                        Route::resource('notifications', 'NotificationController', ['only' => ['index']]);
                    });
                });
            });

            Route::group(['namespace' => 'Invoice'], function () {
                Route::resource('invoices', 'InvoiceController', ['only' => ['show', 'store', 'destroy', 'update']]);

                Route::group(['prefix' => 'invoices', 'as' => 'invoices.'], function () {

                    Route::get('/{monthDate}/{status}/data', 'InvoiceController@index')->name('index');
                    Route::get('/{invoice}/csv', 'InvoiceController@downloadCsv')->name('download.csv');
                    Route::put('/{invoice}/restore', 'InvoiceController@restore')->name('restore');
                    Route::delete('/{invoice}/force_delete', 'InvoiceController@forceDelete')->name('force_delete');

                    Route::group(['prefix' => '{invoice}', 'namespace' => 'InvoiceJobRecord'], function () {
                        Route::resource('invoice_job_records', 'InvoiceJobRecordController');
                    });
                });

                Route::resource('invoice_groups', 'InvoiceGroupController', ['only' => ['store']]);
            });

            Route::group(['prefix' => 'frequency_rules', 'as' => 'frequency_rules.', 'namespace' => 'FrequencyRule'], function () {
                Route::get('/', 'FrequencyRuleController@index')->name('index');
            });

            Route::group(['prefix' => 'companies/{company}', 'as' => 'companies.'], function () {
                Route::group(['namespace' => 'VendorQueue'], function () {
                    Route::resource('/vendor_queues', 'VendorQueueController', ['only' => [
                        'index', 'store', 'create', 'destroy'
                    ]]);
                });

                Route::group(['namespace' => 'User', 'as' => 'users.', 'prefix' => 'users/{user}'], function () {
                    Route::resource('vendors', 'VendorController', ['only' => ['store']]);
                });
            });

            Route::group(['namespace' => 'Company'], function () {
                Route::resource('companies', 'CompanyController', ['only' => ['index']]);
                Route::group(['prefix' => 'companies/{company}', 'as' => 'companies.'], function () {
                    Route::resource('safeties', 'SafetyController', ['only' => ['index', 'show']]);
                    Route::resource('vendors', 'VendorController', ['only' => ['index']]);
                });
            });

            Route::group(['namespace' => 'Round', 'as' => 'rounds.', 'prefix' => 'rounds/{round}'], function () {
                Route::resource('histories', 'HistoryController', ['only' => ['index']]);
            });

            Route::group(['namespace' => 'Entity', 'as' => 'entities.', 'prefix' => 'entities/{entity}'], function () {
                Route::resource('histories', 'HistoryController', ['only' => ['index']]);
            });

            Route::resource('revisions', 'HistoryController', ['only' => ['destroy']]);


            Route::group(['prefix' => 'organisations/{organisation}', 'namespace' => 'Organisation', 'as' => 'organisations.'], function () {
                Route::resource('users', 'UserController', ['only' => ['index']]);
            });
        });
    });

    Route::group(['namespace' => 'Vendor\v1', 'as' => 'vendor.', 'prefix' => 'v1/vendors/{vendor}'], function () {
        Route::group(['namespace' => 'MCR'], function () {
            Route::resource('mcrs', 'MCRController', ['only' => ['index',]]);
            Route::get('mcrs/csv', 'MCRController@download')->name('mcrs.csv');
        });

        Route::group(['namespace' => 'Forecast'], function() {
            Route::resource('forecasts', 'ForecastController', ['only' => ['index',]]);
            Route::get('forecasts/{period}', 'ForecastController@show')->name('forecasts.show');
        });
    });
});

Route::resource('job-type', 'BaseControllers\JobsTypeController');


Route::get('frontend/invoices/{invoice}', 'Admin\v2\Invoice\InvoiceController@show')->name('frontend.v2.invoices.show');
Route ::get('test-email','TestController@sendEmail');