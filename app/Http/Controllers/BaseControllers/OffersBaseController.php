<?php

namespace App\Http\Controllers\BaseControllers;

use Auth;
use App\Models\Offer;
use App\Models\Round;
use App\Models\Notification;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\OfferRequests\CreateOffer;
use App\Http\Requests\OfferRequests\UpdateOffer;
use Illuminate\Http\Request;

abstract class OffersBaseController extends WebAppController
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create a offer
        $this->middleware('can:modify,App\Models\Offer')->only(['create', 'edit']);
    }

    /**
     * Display a listing of the Offer.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // NOTE: THIS method is not used anywhere

        // Get all the offers to be displayed
        $offers = Offer::whereHas('job', function ($query) {
            $query->whereCompanyId(Auth::user()->companyChoice->company_id);
        })
            ->orWhereHas('round', function ($query) {
                $query->whereCompanyId(Auth::user()->companyChoice->company_id);
            })
            ->with(['job', 'round', 'vendors'])
            ->get();

        return view('admin.offers.index', compact('offers'));
    }

    /**
     * Show the form for creating a new Offer.
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function create(Round $round)
    {
        $round->load('offers');

        return view('admin.offers.create', compact('round'));
    }

    /**
     * Store a newly created Round in storage.
     *
     * @param  \App\Models\Round  $round
     * @param  \App\Http\Requests\OfferRequests\CreateOffer  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Round $round)
    {
        // NOTE: Create an offer for every vendor
        //

        // return $round;
        $input = $request->all();
        isset($input['round']['notes']) ? $notes = $input['round']['notes'] : $notes = '';
        // Prepare the data to store
        $datas = array_map(function ($vendorId) use ($round, $notes) {
            return ['vendor_id' => $vendorId, 'round_id' => $round->id, 'notes' => $notes];
        }, $request->input('offer.vendor_ids'));

        // Create all the offers with one query
        foreach ($datas as $data) {
            $offer = Offer::create($data);
            if (env('APP_ENV') == 'production') {
                $notification = Notification::create([
                    'recipient_id' => Vendor::find($offer->vendor_id)->user_id,
                    'message' => 'Round offer - ' . $round->name,
                    'notification_type_id' => 1, // 5 = new job, 4 = new round
                    'ref_id' => $offer->id
                ]);
                $notification->notify();
            }
        }

        return redirect()->route('admin.rounds.show', $round)
            ->with('success', trans('messages.offers.created'));
    }

    /**
     * Accept the specified Offer
     *
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function accept(Round $round, Offer $offer)
    {
        $offer->accept();

        return back()->with('success', trans('messages.offers.actions.accepted'));
    }

    /**
     * Assign the specified Offer
     *
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function assign(Round $round, Offer $offer)
    {
        $offer->assign();

        return back()->with('success', trans('messages.offers.actions.assigned'));
    }

    /**
     * Reject the specified offer
     *
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function reject(Round $round, Offer $offer)
    {
        $offer->reject();

        return back()->with('success', trans('messages.offers.actions.rejected'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Offer  $offer
     * @return \Illuminate\Http\Response
     */
    public function destroy(Round $round, Offer $offer)
    {
        $offer->delete();

        return back()->with('success', trans('messages.offers.deleted'));
    }
}
