<?php

namespace App\Http\Controllers\BaseControllers;

use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\UserCreate;
use App\Http\Requests\UserUpdate;
use App\Http\Requests\SelectCompany;
use App\Models\Company;
use App\Models\User;
use App\Models\Role;
use App\Models\CompanyChoice;
use Auth;

class UsersBaseController extends Controller
{
    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive'])->except(['join']);
        // Only owner, admin, and manager can make a company selection
        $this->middleware('role:owner|admin|manager')
            ->only([
                'select'
            ]);
        // Restrict access to the edit/update methods if the
        // user is not editable
        $this->middleware('editableSettings')->only('edit', 'update');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($client, $userId)
    {
        $companies = Company::get();
        return view(Route::currentRouteName(), compact('companies'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $userId)
    {
        $companies = Company::get();
        return view(Route::currentRouteName(), compact('companies'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdate $request)
    {
        // Get an instance of the user
        $user = User::find($request->userId);
        // Update the user
        $user->fill($request->input('user'))->save();
        // Update the user role
        $user->roles()->sync($request->input('role_id'));
        // Redirect to the right page
        return redirect()->back()
            ->with('success', trans('messages.users.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * NOTE: It is important to NOT call delete() on the user model
     * to avoid the delete() event being fired and the role getting deleted.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // Soft delete the user
        User::find($request->userId)->delete();
        // Redirect to the right page
        return back()->with('success', trans('messages.users.deleted'));
    }

    /**
     * Restore the specified deleted resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function restore(Request $request)
    {
        // Restore a soft deleted user
        User::find($request->userId)->restore();
        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.restored'));
    }

    /**
     * Activate the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activate(Request $request)
    {
        // Deactivate a user
        User::find($request->userId)->fill(['is_active' => TRUE])->save();
        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.activated'));
    }

    /**
     * Deactivate the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Request $request)
    {
        // Deactivate a user
        User::find($request->userId)->fill(['is_active' => FALSE])->save();
        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.deactivated'));
    }

    /**
     * Select a company and populate the app with data related
     * to that company.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function select(SelectCompany $request)
    {
        // The company choice Id
        $companyId = $request->input('company_id');
        // Change the user's company choice
        $companyChoice = CompanyChoice::updateOrCreate(
            ['user_id'    => $request->user()->id],
            ['company_id' => $companyId]
        );
        // Load the company choice
        Auth::user()->company_id = $companyId;
        return response()->json(['message' => $companyChoice], 201);
    }
}
