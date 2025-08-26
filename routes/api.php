<?php


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();I you you heheh... weee bbbad me bohnbossss i        
// });
Route::group(['namespace' => 'Api'], function () {
    Route::post("/quote", "QuoteController@postQuote");
    Route::get("/quote", "QuoteController@getQuote");

    Route::delete("/quote", "QuoteController@deleteQuote");

    Route::post('users/login', 'AuthController@login');
    Route::post('users', 'AuthController@register');

    Route::get('user', 'UsersController@index');
    Route::match(['put', 'patch'], 'user', 'UsersController@update');

    /** Round-related Routes **/
    Route::group(['prefix' => 'rounds'], function () {
        Route::get('/', 'RoundsController@index');
        Route::get('/{round}', 'RoundsController@show');
        Route::post('/sort_update', 'RoundsController@sortUpdate');
        Route::post('/{round}/assign', 'RoundsController@assign');
        Route::post('/{round}/unassign', 'RoundsController@unassign');
        Route::match(['put', 'patch'], '/{round}', 'RoundsController@updateAssignment');
    });

    /** Job-related Routes **/
    Route::group(['prefix' => 'jobs'], function () {
        Route::get('/', 'JobsController@index');
        Route::get('/{job}', 'JobsController@show');
        Route::get('/{job}/records', 'JobsController@showRecords');
        Route::post('/sort_update', 'JobsController@sortUpdate');
    });
    Route::group(['prefix' => 'missedjob'], function () {
        Route::get('/', 'MisseJobsController@missed_job');
        Route::get('/list', 'MisseJobsController@index');
    });

    /** subcontractors-related Routes **/
    Route::group(['prefix' => 'subcontractors'], function () {
        Route::get('/', 'RoundsController@getSubcontractors');
    });

    /** Record-related Routes **/
    Route::group(['prefix' => 'records'], function () {
        Route::get('/', 'RecordsController@index');
        // Route::get('/missed', 'RecordsController@missed');
        Route::get('/raised', 'RecordsController@raised');
        Route::get('/{record}', 'RecordsController@show');
        Route::put('/{record}', 'RecordsController@update');
    });

    /** Chat-record-related Routes **/
    Route::group(['prefix' => 'records'], function () {
        Route::post('/{record}/chat', 'ChatsController@store');
        Route::get('/{record}/resolved', 'ChatsController@resolved');
    });

    /** Notification-related Routes **/
    Route::group(['prefix' => 'notifications'], function () {
        Route::get('/', 'NotificationsController@index');
    });

    /** Offers-related Routes **/
    Route::group(['prefix' => 'offers'], function () {
        Route::get('/{offerId}', 'OffersController@show');
        Route::put('/{offerId}', 'OffersController@update');
    });

    /** Invitation-related Routes **/
    Route::group(['prefix' => 'invites'], function () {
        Route::post('/', 'InvitesController@store');
        Route::delete('/{invite}', 'InvitesController@destroy');
    });

    // v2
    Route::group(['prefix' => 'v2', 'namespace' => 'v2'], function () {
        Route::put('/records/{record}', 'RecordsController@update');
        Route::get('/records/{record}', 'RecordsController@show');
        Route::apiResource('jobs', 'RecordsController', ['only' => ['show']]);
        Route::apiResource('dashboards', 'DashboardController', ['only' => ['index']]);
    });

    /** Review APP Routes **/
    Route::group(['prefix' => 'review'], function () {
        Route::get('/jobs', 'ReviewJobsController@index');
        Route::get('/jobs/{jobId}', 'ReviewJobsController@show');

        /** Records-related Routes **/
        Route::group(['prefix' => 'records'], function () {
            Route::get('/', 'ReviewRecordsController@index');
            Route::post('/{recordId}/submit', 'ReviewRecordsController@submit');
        });

        /** Records-related Routes **/
        Route::group(['prefix' => 'regionals'], function () {
            Route::get('/', 'RegionalReviewController@index');
            Route::post('/{jobId}/submit', 'RegionalReviewController@submit');
        });
    });
    /** Version v3 **/
    Route::group(['prefix' => 'v3'], function () {
        Route::group(['prefix' => 'jobs'], function () {
            Route::get('/', 'JobsController@index');
        });

    });
});
