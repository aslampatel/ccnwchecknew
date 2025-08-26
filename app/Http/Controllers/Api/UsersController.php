<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Invite;
use App\Models\User;
use App\Models\Client;
use App\Models\Job;
use App\Http\Requests\InviteCreate;
use App\Http\Requests\Api\UpdateUser;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\UserTransformer;
use Illuminate\Http\Request;


class UsersController extends ApiController
{
    /**
     * UserController constructor.
     *
     * @param UserTransformer $transformer
     */
    public function __construct(UserTransformer $transformer)
    {
        $this->transformer = $transformer;

        $this->middleware('auth:api');
    }

    /**
     * Get the authenticated user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        $user = Auth::user()->load($embeds);

        if (Auth::user()->hasRole('client-admin')){
            $clientUser = $user->clientUser;
            if (isset($clientUser)) $user->client = Client::find($clientUser->client_id);
            unset($user->clientUser);
        }
        if (Auth::user()->hasRole('client-reviewer')){
            $reviewer = $user->reviewer;
            if (!isset($reviewer->job)) $user->client = null;
            if (!isset($reviewer->job->entity)) $user->client = null;
            if (!isset($reviewer->job->entity->client)) $user->client = null;
            if (isset($reviewer->job->entity->client)) $user->client = $user->reviewer->job->entity->client;
        
            unset($user->reviewer);
        }

        // return $this->respondWithTransformer($user);
        return $this->respond(['user' => $user]);

    }

    /**
     * Update the authenticated user and return the user if successful.
     *
     * @param UpdateUser $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $input = $request->all();

        $user->fill($input);
        $user->save();
        $user->makeVisible('fcm_token');
        return $this->respond($user);
        // return $this->respondWithTransformer($user);
    }
}
