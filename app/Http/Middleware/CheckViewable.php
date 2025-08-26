<?php

namespace App\Http\Middleware;

use Closure;

class CheckViewable
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
     public function handle($request, Closure $next)
     {
         $message = 'Unauthorised request';

         // If the user is trying to view/edit a company
         if ($request->organisationId) {
            $organisation = $this->CheckOrganisationViewable($request);

            if (!$organisation) { return back()->withErrors($message); }
         }

         if ($request->companyId) {
             $company = $this->checkCompanyViewable($request);

             if (!$company) { return back()->withErrors($message); }
         }

        return $next($request);
     }


     /**
      * Check that the user has the permission to view the organisation
      *
      * @param  \Illuminate\Http\Request  $request
      * @return boolean
      */
     private function checkOrganisationViewable($request)
     {
         // The organisation Id
         $organisationId = $request->organisationId;

         // Get the user making the request with the organisation
         $user = $request->user()->load([
             'organisations' => function($query) use ($organisationId) {
                 $query->where('organisation_user.organisation_id', $organisationId);
             }
         ]);

         return $user->organisations->isNotEmpty();
     }

     /**
      * Check that the user has the permission to view the company
      *
      * @param  \Illuminate\Http\Request  $request
      * @return boolean
      */
     private function checkCompanyViewable($request)
     {
         // The organisation Id
         $organisationId = $request->organisationId;
         // The company ID
         $companyId = $request->companyId;

         // Get the user making the request with the organisation and company
         $user = $request->user()->load([
             'organisations' => function($query) use ($organisationId, $companyId) {
                 $query->where('organisation_user.organisation_id', $organisationId)
                       ->with([
                           'companies' => function($query) use ($companyId) {
                               $query->where('companies.id', $companyId);
                           }
                       ]);
                   }
               ]);

        return $user->organisations->first()->companies->isNotEmpty();
     }
}
