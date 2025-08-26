<?php

namespace App\Observers;

use App\Models\Organisation;
use Illuminate\Support\Facades\DB;

class OrganisationObserver
{
    /**
     * Listen to the Organisation deleting event.
     *
     * @param  App\Models\Organisation  $organisation
     * @return void
     */
    public function deleting(Organisation $organisation)
    {
        // Change the status of the organisation
        $organisation->fill(['is_active' => FALSE])->save();
        // Update the status of all the users belonging to the
        // deleted organisation
        DB::table('users')
            ->select('users.name as user_name', 'roles.name as role_name', 'users.is_active', 'organisation_user.organisation_id')
            ->join('organisation_user', 'users.id', '=', 'organisation_user.user_id')
            ->join('organisations', 'organisations.id', '=', 'organisation_user.organisation_id')
            ->join('role_user', 'role_user.user_id', '=', 'users.id')
            ->join('roles', 'roles.id', '=', 'role_user.role_id')
            ->where('organisation_id', $organisation->id)
            ->where('roles.name', '<>', 'owner')
            ->update([
                'organisations.is_active' => false
            ]);
        // Get all the child companies of the organisation
        $companies = $organisation->companies;
        // This is inefficient, but has to be done in a loop or
        // else the delete event won't fire on a comnpany.
        foreach ($companies as $company) {
            $company->delete();
        }
    }

    /**
     * Listen to the Organisation restore event.
     *
     * @param  App\Models\Organisation  $organisation
     * @return void
     */
    public function restored(Organisation $organisation)
    {
        // Get all the child companies of the organisation
        $companies = $organisation->companies()->withTrashed()->get();
        // This is inefficient, but has to be done in a loop or
        // else the restore event won't fire on a comnpany.
        foreach ($companies as $company) {
            $company->restore();
        }
    }
}
