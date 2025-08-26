<?php

namespace App\Observers;

use App\Models\Company;

class CompanyObserver
{
    /**
     * Listen to the Company created event.
     *
     * @param  App\Models\Company  $company
     * @return void
     */
    public function created(Company $company)
    {
        // Get the organisation this company belongs to
        $organisation = $company->organisation()->withTrashed()->first();
        // Update the status of the company
        $company->fill(['status' => $organisation->getOriginal('status')])->save();
        // If the parent organisation is disabled, disable the company
        if ($organisation->trashed()) {
            $company->delete();
        }
    }

    /**
     * Listen to the Company deleting event.
     *
     * @param  App\Models\Company  $company
     * @return void
     */
    public function deleting(Company $company)
    {
        // Change the status of the company
        $company->fill(['status' => 'incative'])->save();
        // Soft delete its address
        $company->address->delete();
    }

    /**
     * Listen to the Company restore event.
     *
     * @param  App\Models\Company  $company
     * @return void
     */
    public function restored(Company $company)
    {
        // Change the status of the company
        $company->fill(['status' => 'active'])->save();
        // Restore its address
        $company->address()->withTrashed()->restore();
    }
}
