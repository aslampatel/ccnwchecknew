<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Invite;
use App\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the application registration form for invited users.
     *
     * @param  Illuminate\Http\Request
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm(Request $request)
    {
        // Try to get an instance of the invite (without trashed)
        try {
            $invite = Invite::where('token', $request->token)
                            ->with(['organisation', 'company'])
                            ->whereNull('accepted_at')
                            ->firstOrFail();
        } catch (Exception $e) {
            // If it isn't found redirect to 404 page
            abort(404);
        }
        // The registration form
        return view('auth.register')->with(compact('invite'));
    }


    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data)
    {
        // Get an instance of the invite
        $invite = Invite::whereToken($data['invite_token'])->firstOrFail();

        // Create a new user and get an instance
        $user = User::getInstance($data);

        // Attach the role to the user
        $user->attachRole($invite->role_id);

        // Attach the user to an organisation
        $user->organisations()->attach($invite->organisation->first()
                                        ?: $invite->company->first()->organisation_id);

        // If the company ID is set, attach the user to the company
        if ($company = $invite->company->first()) {
            $user->companies()->attach($company);
        };

        // If the user has a subcontractor role, then create a subcontractor
        // account as well
        if ($user->hasRole('subcontractor')) {
            $user->subcontractor()->create([
                'vendor_id' => User::find($invite->inviter_id)->vendor->id, // only vendors can invite subcontractors
            ]);
        }

        // Update the invite to be accepted
        $result = $invite->fill([
            'user_id'     => $user->id,
            'accepted_at' => Carbon::now()
        ])->save();

        return $user;
    }
}
