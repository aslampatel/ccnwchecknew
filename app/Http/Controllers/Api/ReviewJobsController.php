<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Job;
use App\Models\ClientUser;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\JobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use Illuminate\Http\Request;

class ReviewJobsController extends ApiController
{
    /**
     * JobsController constructor.
     *
     * @param JobTransformer $transformer
     */
    public function __construct(JobTransformer $transformer)
    {
        // Store an instance of the RoundTransformer
        $this->transformer = $transformer;

        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the rounds.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();

        $clientUsers = ClientUser::where('user_id', $user->id)->get();
        $jobs = array();
        foreach($clientUsers as $clientUser){
            $entities = $clientUser->client->entities;
            foreach($entities as $entity){
                $jobz = Job::where('entity_id', $entity->id)->get();
                foreach ($jobz as $job) {
                    $job->address;
                    $job->next_review_due = $job->nextRegionalReviewDue(); //
                    array_push($jobs, $job);
                }
            }
        }

        // Return the paginated response
        return $this->respond(['jobs' => $jobs]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($jobId)
    {
        $job = Job::find($jobId);
        $job->regionalReviews;

        return $this->respond(['job' => $job]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateJob $request, Round $round)
    {
        // // Update the round
        // $round->fill($request->input('round'))->save();

        // // Update the address for the round
        // $round->address()->update($request->input('address'));

        // // Redirect back to the show round page
        // return redirect()->route('admin.rounds.show', $round->id)
        //                  ->with('success', 'Round updated successfully');
    }

}
