<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invite;
use App\Models\Job;
use App\Models\User;
use App\Models\ClientUser;
use App\Models\CompanyUser;
use App\Models\Client;
use App\Models\Role;
use App\Models\Reviewer;
use Carbon\Carbon;
use Auth;
use App\Http\Requests\InviteCreate;
use App\Events\InviteCreated;

class ClientUserController extends Controller
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware('auth');    
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $authUser = Auth::user();
        $authUser->clientUser;

        $clientUsers = ClientUser::where('client_id', $authUser->clientUser->client_id)->get();
        $reviewers = Reviewer::where('client_id', $authUser->clientUser->client_id)->get();
        $users = array();
        foreach($clientUsers as $clientUser){
            $user = User::find($clientUser->user_id);
            if (!$user->hasRole(['owner', 'admin', 'client-reviewer', 'manager'])){
                array_push($users, $user);
            }
        }

        foreach($reviewers as $reviewer){
        	$user = User::find($reviewer->user_id);
            $user->job_id = $reviewer->job_id;
        	array_push($users, $user);
        }

        $roles = Role::whereIn('name', ['client-admin', 'client-reviewer'])->get();

        $clientUsers = ClientUser::where('user_id', $authUser->id)->get();
        $jobs = array();
        foreach($clientUsers as $clientUser){
            $entities = $clientUser->client->entities;
            foreach($entities as $entity){
                $jobz = Job::where('entity_id', $entity->id)->get();
                foreach ($jobz as $job) {
                    array_push($jobs, $job);
                }
            }
        }

        return view('admin.users.index', compact('users', 'roles', 'jobs'));
    }	 

    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function update($userId, Request $request)
    {
        $authUser = Auth::user();
        $input = $request->all();

        if ($authUser->hasRole(['client-admin'])){
            $clientId = $authUser->clientUser->client_id;
        }else{
            $clientId = $input['client_id'];
        }
        $user = User::find($userId);
        $input['email'] = $input['user_email'];
        $user->fill($input);
        $user->save();
        $user->roles()->sync($request->input('role_id'));
        $role = Role::find($input['role_id']);

        // Changing role to client reviewer
        if ($role->name == 'client-reviewer'){
            $reviewer = Reviewer::where('user_id', $user->id)->first();
            if(isset($reviewer)){
                $reviewer->fill(['job_id' => $input['job_id']])->save();
            }else{
                Reviewer::create(['user_id' => $user->id, 'job_id' => $input['job_id'], 'client_id' => $clientId]);
            }
            // ClientUser::where('user_id', $user->id)->delete();
        }   

        // Changing role to client admin
        if ($role->name == 'client-admin'){
            $clientUser = ClientUser::where('user_id', $user->id)->first();
            if (!isset($clientUser)) ClientUser::create(['user_id' => $user->id, 'client_id' => $clientId]);
            Reviewer::where('user_id', $user->id)->delete();
        } 
        return back()->with('success', trans('messages.users.updated'));

    }
       
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InviteCreate  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Create an active user account for the new vendor
        $input = $request->all();
        // return $input;
        $authUser = Auth::user();

        if ($authUser->hasRole(['client-admin'])){
            $clientId = $authUser->clientUser->client_id;
        }else{
            $clientId = $input['client_id'];
        }
        
        $client = Client::find($clientId);
        $user = User::where('email', $input['user_email'])->first();
        if (!isset($user)){
            $input['email'] = $input['user_email'];
            $input['password'] = \Hash::make($input['password']);
            $input['is_active'] = true;
            $user = User::create($input);
            $user->roles()->sync($request->input('role_id'));

            $role = Role::find($input['role_id']);
            // if ($role->name == 'client-admin')     ClientUser::create(['user_id' => $user->id, 'client_id' => $clientId]);
            if ($role->name == 'client-reviewer') Reviewer::create(['user_id' => $user->id, 'job_id' => $input['job_id'], 'client_id' => $clientId]);
                
            
            ClientUser::create(['user_id' => $user->id, 'client_id' => $clientId]);
            CompanyUser::create(['user_id' => $user->id, 'company_id' => $client->company_id]);
            return back()->with('success', trans('messages.users.created'));
        }else{
            return back()->withErrors('User already exists. Turn off autofill.');
        }

        // Redirect back with the success message
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $userId)
    {
        $authUser = Auth::user();
        // return $authUser;
        // return $authUser->companyChoice;
        // Get an instance of the company we are deleting the user from
        $client = Client::findOrFail($authUser->clientUser->client_id);
        $company = Company::findOrFail($authUser->companyChoice->company_id);

        ClientUser::where('user_id', $userId)->where('client_id', $client->id)->delete();
        Reviewers::where('user_id', $userId)->where('client_id', $client->id)->delete();

        // Delete the user from the company
        $company->users()->detach($userId);

        // Delete the user's invites within the specified company
        $company->invites()
                ->where('user_id', $userId)
                ->forceDelete();

        // Redirect to the right page
        return back()->with('success', trans('messages.companies.users.removed'));

        // return redirect()
        //         ->route('admin.companies.users.index', [
        //             'organisationId' => $request->organisationId,
        //             'companyId'      => $request->companyId
        //         ])
        //         ->with('success', trans('messages.companies.users.removed'));
    }

    /**
     * Activate the specified resource within a specific company
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activate($userId, Request $request)
    {
        // Set the user as active for the specified company
        $user = User::findOrFail($userId);
        $user->is_active = true;
        $user->save();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.activated'));
    }

    /**
     * Deactivate the specified resource within a specified company.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deactivate($userId, Request $request)
    {
        // Set the user as inactive for the specified company
        $user = User::findOrFail($userId);
        $user->is_active = false;
        $user->save();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.users.actions.deactivated'));
    }
}
