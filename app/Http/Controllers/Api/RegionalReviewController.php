<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Job;
use App\Models\User;
use App\Models\Reviewer;
use App\Models\ClientUser;
use App\Models\Review;
use App\Models\RegionalReview;
use App\Models\RegionalReviewQuestion;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\JobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use Illuminate\Http\Request;
use Carbon\Carbon;


class RegionalReviewController extends ApiController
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

        $user->organisation;
        $questions = RegionalReviewQuestion::where('org_id', $user->organisation->id)->first();

        if (!isset($questions)) return parent::respondNotFound();
        return $this->respond(['questions' => $questions]);
    }

    /**
     * Submit a review, if one doesn't already exist.
     *
     * @return \Illuminate\Http\Response
     */
    public function submit($jobId, Request $request)
    {
        $user = Auth::user();
        $input = $request->except('img_urls');

        parent::postValidation($input, ['answer_one', 'answer_two', 'answer_three', 'answer_four', 'answer_five']);

        // Get Questions
        $user->organisation;
        $questions = RegionalReviewQuestion::where('org_id', $user->organisation->id)->first();

        $input['question_one'] = $questions->question_one;
        $input['question_two'] = $questions->question_two;
        $input['question_three'] = $questions->question_three;
        $input['question_four'] = $questions->question_four;
        $input['question_five'] = $questions->question_five;
        $input['submit_date'] = Carbon::now()->toDateString();

		$clientUser = ClientUser::where('user_id', $user->id)->first();  
		if (!isset($clientUser)) return parent::respondNotFound('Reviewer not found.');
        $input['job_id'] = $jobId;
        $input['user_id'] = $clientUser->user_id;

      	// Create Review
        $regionalReview = RegionalReview::create($input);
        parent::uploadImgs($request, $regionalReview, 'regionalReview');

        return $this->respond(['regionalReview' => $regionalReview]);
    }



}
