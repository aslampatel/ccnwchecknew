<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\User;
use App\Models\Client;

class MainPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can create clients.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function modify(User $user)
    {
        // Load all the required data
        $user = $user->load(['companyChoice.company.organisation', 'roles']);

        // Get an instance of the user's company choice if they have one
        if (isset($user->companyChoice)) { // This is for owners and admins
            $company = $user->companyChoice->company;
        }

        if($user->hasRole(['vendor'])) {
            $company = $user->vendor->company;
        }

        if($user->hasRole(['subcontractor'])) {
            $company = $user->subcontractor->vendor->company;
        }

        // Get an instance of the company's organisation
        $organisation = $company->organisation;

        // The company choice and its organisation should be active
        return $company->getOriginal('is_active') &&
               $organisation->getOriginal('is_active');
    }
}
