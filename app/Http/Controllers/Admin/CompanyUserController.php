<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseControllers\UsersBaseController;
use App\Http\Requests\UserCreate;
use App\Http\Requests\UserUpdate;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invite;
use App\Models\User;
use Carbon\Carbon;

class CompanyUserController extends UsersBaseController
{
    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdate $request)
    {
        // Get an instance of the user
        $user = User::findOrFail($request->userId);

        // Update the user
        $user->fill($request->input('user'))->save();

        // Update the user role
        $user->roles()->sync($request->input('role_id'));

        // Route params
        $params = $request->route()->parameters();

        // Redirect to the right page
        return redirect()->route('admin.companies.users.show', $params)
                         ->with('success', trans('messages.users.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // Get an instance of the company we are deleting the user from
        $company = Company::findOrFail($request->companyId);

        // Delete the user from the company
        $company->users()->detach($request->userId);

        // Delete the user's invites within the specified company
        $company->invites()
                ->where('user_id', $request->userId)
                ->forceDelete();

        // Redirect to the right page
        return redirect()
                ->route('admin.companies.users.index', [
                    'organisationId' => $request->organisationId,
                    'companyId'      => $request->companyId
                ])
                ->with('success', trans('messages.companies.users.removed'));
    }

    /**
     * Activate the specified resource within a specific company
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activate(Request $request)
    {
        // Set the user as active for the specified company
        $user = User::findOrFail($request->userId)->companies()
                    ->syncWithoutDetaching([
                        $request->companyId => ['is_active' => TRUE]
                    ]);

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.activated'));
    }

    /**
     * Deactivate the specified resource within a specified company.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Request $request)
    {
        // Set the user as inactive for the specified company
        $user = User::findOrFail($request->userId)->companies()
                    ->syncWithoutDetaching([
                        $request->companyId => ['is_active' => FALSE]
                    ]);

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.deactivated'));
    }

    /**
     * Allows a user to join an company.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function join(Request $request, $organisationId, $companyId, $userId)
    {
        // Attempt to find the user
        $user = User::withTrashed()
                    ->where('id', $userId)
                    ->firstOrFail();

        // Attempt to find the invite
        $invite = Invite::where('token', $request->token)
                        ->whereNull('accepted_at')
                        ->firstOrFail();

        // If both were found, compare emails for extra security
        if ($user->email != $invite->email) { abort(404); }

        // Attach the user to the organisation
        $user->organisations()->syncWithoutDetaching($organisationId);

        // Attach the user to the company
        $user->companies()->attach($companyId);

        // Update the invite
        $invite->fill([
            'user_id'     => $user->id,
            'accepted_at' => Carbon::now()
        ])->save();

        // Show the success page
        return view('admin.join')->with('joined', 'organisation');
    }
}
