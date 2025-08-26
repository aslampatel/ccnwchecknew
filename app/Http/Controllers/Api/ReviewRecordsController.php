<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Job;
use App\Models\Reviewer;
use App\Models\Review;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\JobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use Illuminate\Http\Request;

class ReviewRecordsController extends ApiController
{
    /**
     * JobsController constructor.
     *
     * @param JobTransformer $transformer
     */
    public function __construct()
    {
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
        $reviewer = Reviewer::where('user_id', $user->id)->first();
        $job = $reviewer->job;
        $job->records;
        foreach($job->records as $record) $record->review;
        unset($reviewer->job);
        return $this->respond(['reviewer' => $reviewer, 'job' => $job]);
    }

    /**
     * Submit a review, if one doesn't already exist.
     *
     * @return \Illuminate\Http\Response
     */
    public function submit($recordId, Request $request)
    {
        $user = Auth::user();
        $input = $request->except('img_urls');
        $input['record_id'] = $recordId;
        parent::postValidation($input, ['comments', 'rating']);
        $reviewer = Reviewer::where('user_id', $user->id)->first();
        if (!isset($reviewer)) return parent::respondInternalError('Reviewer doesn\'t exist.');
        $input['reviewer_id'] = $reviewer->id;

        // Checks if review already exists or not
        $review = Review::where('record_id', $recordId)->first();
        if (isset($review)) return parent::respondInternalError('Review already exists.');

      	// Create Review
        $review = Review::create($input);
        parent::uploadImgs($request, $review, 'review');

        return $this->respond(['review' => $review]);
    }



}
