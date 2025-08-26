<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseControllers\UsersBaseController;
use App\Http\Requests\UserCreate;
use App\Http\Requests\UserUpdate;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Invite;
use App\Models\User;
use Carbon\Carbon;


class OrganisationUserController extends UsersBaseController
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

        if (request('user.company_ids')) {
            $user->companies()->sync(explode(',', request('user.company_ids')));
        }

        // Route params
        $params = $request->route()->parameters();

        // Redirect to the right page
        return redirect()->route('admin.organisations.users.show', $params)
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
        // Get an instance of the organisation we are deleting the user from
        $organisation = Organisation::findOrFail($request->organisationId);

        // Delete the user from the organisation
        $organisation->users()->detach($request->userId);

        // Delete the user's invites within the specified organisation
        $organisation->invites()
            ->where('user_id', $request->userId)
            ->forceDelete();

        // Redirect to the right page
        return redirect()
            ->route('admin.organisations.users.index', $request->organisationId)
            ->with('success', trans('messages.organisations.users.removed'));
    }

    /**
     * Activate the specified resource within a specific oragnisation
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activate(Request $request)
    {
        // Set the user as active for the specified organisation
        $user = User::findOrFail($request->userId)->organisations()
            ->syncWithoutDetaching([
                $request->organisationId => ['is_active' => true]
            ]);

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.activated'));
    }

    /**
     * Deactivate the specified resource within a specified organisation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Request $request)
    {
        // Set the user as inactive for the specified organisation
        $user = User::findOrFail($request->userId)->organisations()
            ->syncWithoutDetaching([
                $request->organisationId => ['is_active' => false]
            ]);

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.deactivated'));
    }

    /**
     * Allows a user to join an organisation.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function join(Request $request, $organisationId, $userId)
    {
        // Attempt to find the user
        $user = User::withTrashed()
            ->where('id', $userId)
            ->firstOrFail();

        // Attempt to find the invite
        $invite = Invite::where('token', $request->token)
            ->whereNull('accepted_at')
            ->firstOrfail();

        // If both were found, compare emails for extra security
        if ($user->email != $invite->email) {
            abort(404);
        }

        // Attach the user to the organisation
        $user->organisations()->attach($organisationId);

        // Update the invite
        $invite->fill([
            'user_id'     => $user->id,
            'accepted_at' => Carbon::now()
        ])->save();

        // Show the success page
        return view('admin.join')->with('joined', 'organisation');
    }
}
