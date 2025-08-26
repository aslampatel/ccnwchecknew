<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Job;
use App\Models\Record;
use App\Models\Offer;
use App\Models\Round;
use App\Models\Notification;
use Illuminate\Http\Request;

class OffersController extends ApiController
{
    /**
     * OffersController constructor.
     *
     * @param JobTransformer $transformer
     */
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($offerId)
    {
        $offer = Offer::find($offerId);
        if (!isset($offer)) return $this->respondNoContent();
        $offer->round;

        $jobs = $offer->round->jobs;
        // $jobs = Job::where('round_id', $offer->round_id)->get();
        $offer->round->job_count = count($jobs);
        $offer->round->price = 0;
        foreach ($jobs as $job){
            if ($job->status == 'Active') $offer->round->price += $job->price;
        }
        $offer->round->address;
        return $this->respond(['offer' => $offer]);
    }
    /**
     * Update the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update($offerId, Request $request)
    {
        $input = $request->all();
        $offer = Offer::find($offerId);
        if (!isset($offer)) return $this->respondNoContent();

        $offer->fill($input);
        $offer->save();

        if ($input['status'] == 'accepted') {
            $round = Round::find($offer->round_id)->update(['vendor_id' => $offer->vendor_id]);

            $allOffers = Offer::where('round_id', $offer->round_id)->where('vendor_id', '!=', $offer->vendor_id)->get();
            foreach($allOffers as $allOffer) {
                $allOffer->status = 'expired';
                $allOffer->save();
                Notification::where('notification_type_id', 1)->where('ref_id', $allOffer->id)->delete();
            }
        }
        Notification::where('notification_type_id', 1)->where('ref_id', $offer->id)->delete();
        
        return $this->respond(['offer' => $offer]);
    }

}
