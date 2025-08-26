<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Round;
use App\Models\Vendor;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\RoundFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\RoundTransformer;
use App\Http\Requests\RoundRequests\UpdateRound;
use App\Http\Requests\RoundRequests\CreateRound;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


class RoundsController extends ApiController
{
    /**
     * RoundsController constructor.
     *
     * @param RoundTransformer $transformer
     */
    public function __construct(RoundTransformer $transformer)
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
    public function index(RoundFilter $filter)
    {
        // Filter the rounds
        $user = Auth::user();
        if (isset($user->vendor)) {
            $vendorId = $user->vendor->id;
            $builder = Round::filter($filter)->where('vendor_id', $vendorId)->has('jobs');
            $roundz = Round::where('vendor_id', $vendorId)->has('jobs')->get();
        } else if (isset($user->subcontractor)) {
            $subcontractorId = $user->subcontractor->id;
            $builder = Round::filter($filter)->where('subcontractor_id', $subcontractorId)->has('jobs');
            $roundz = Round::where('subcontractor_id', $subcontractorId)->has('jobs')->get();
        } else {
            return $this->respondUnauthorised();
        }

        // Special Case. Quick fix to get out BETA version.
        if (Input::get('include', '') == 'all') {
            foreach ($roundz as $round) {
                $round->jobs;
                $round->address;
                foreach ($round->jobs as $job) {
                    $job->records;
                    $job->rule = $job->activeRule;
                }
            }
            return $this->respond(['rounds' => $roundz]);
        }

        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        $builder = $builder->loadRelations($embeds);

        // Instantiate a new Paginate object
        $rounds = new Paginate($builder);

        // Return the paginated response
        return $this->respondWithPagination($rounds);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Round $round)
    {
        // Filter the records
        $builder = $round;

        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        $builder = $builder->loadRelations($embeds);

        return $this->respondWithTransformer($round);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRound $request, Round $round)
    {
        // // Update the round
        // $round->fill($request->input('round'))->save();

        // // Update the address for the round
        // $round->address()->update($request->input('address'));

        // // Redirect back to the show round page
        // return redirect()->route('admin.rounds.show', $round->id)
        //                  ->with('success', 'Round updated successfully');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function sortUpdate(Request $request)
    {
        $input = $request->all();
        $roundIds = explode(',', $input['round_ids']);

        if (isset($input['vendor_sort_ids'])) {
            $sortIds = explode(',', $input['vendor_sort_ids']);
            foreach ($roundIds as $index => $roundId) {
                Round::where('id', $roundId)->update(['vendor_sort_id' => $sortIds[$index]]);
            }
        }

        if (isset($input['subcontractor_sort_ids'])) {
            $sortIds = explode(',', $input['subcontractor_sort_ids']);
            foreach ($roundIds as $index => $roundId) {
                Round::where('id', $roundId)->update(['subcontractor_sort_id' => $sortIds[$index]]);
            }
        }

        return $this->respondSuccess();
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function assign(Request $request, Round $round)
    {
        $input = $request->all();
        parent::postValidation($input, ['subcontractor_id', 'subcontractor_share']);

        $round->subcontractor_id = $input['subcontractor_id'];
        $round->subcontractor_share = $input['subcontractor_share'];
        $round->save();

        $round->subcontractor;

        return $this->respond(['round' => $round]);
    }


    public function unassign(Request $request, Round $round)
    {
        $round->subcontractor_id = null;
        $round->subcontractor_share = null;
        $round->save();
        return $this->respond(['round' => $round]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getSubcontractors()
    {
        if (!Auth::user()->hasRole('vendor')) return $this->respondUnauthorised();
        $subcontractors = Auth::user()->vendor->subcontractors()->has('user')->with('user')->get();
        return $this->respond(['subcontractors' => $subcontractors]);
    }

    /**
     *
     */
    public function updateAssignment(Request $request, Round $round)
    {
        // Get the action needed
        $action = Input::get('action');

        if ($action != 'assign' and $action != 'unassign') {
            return $this->respondError('Wrong action', 404);
        }

        // If the action is assign, then set ID; otherwise, unassign
        $subcontractorId = $action == 'assign' ? Input::get('subcontractor_id') : null;

        // Specifiy the share of the subcontractor
        // $subcontractorShare =

        // Assign the round to the subcontractor
        $round->subcontractor_id = $subcontractorId;
        $round->save();

        return $this->respondWithTransformer($round);
    }
}
