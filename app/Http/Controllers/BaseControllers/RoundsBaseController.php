<?php

namespace App\Http\Controllers\BaseControllers;

use Auth;
use Carbon\Carbon;
use App\Models\Job;
use App\Models\Round;
use App\Models\Address;
use App\Models\Attachment;
use App\Models\Subcontractor;
use App\Models\Notification;
use App\Models\Vendor;
use Illuminate\Http\Request;
use App\Http\Traits\HasUpload;
use Venturecraft\Revisionable\Revision;
use App\Http\Requests\RoundRequests\UpdateRound;
use App\Http\Requests\RoundRequests\CreateRound;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Http\Requests\v1\Round\StoreRoundRequest;
use App\Http\Requests\v1\Round\UpdateRoundRequest;
use App\Models\Record;
use App\Repositories\Backend\AddressRepository;
use App\Repositories\Backend\RoundRepository;
use App\Services\Job\TranslateRuleService;
use Spatie\Geocoder\Geocoder;
use Yajra\Datatables\Datatables;

abstract class RoundsBaseController extends WebAppController
{
    use HasUpload;


    private $roundRepository;
    private $addressRepository;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(RoundRepository $roundRepository, AddressRepository $addressRepository)
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create a Round
        $this->middleware('can:modify,App\Models\Round')->only(['create', 'edit']);
        $this->roundRepository = $roundRepository;
        $this->addressRepository = $addressRepository;
    }

    /**
     * Display a listing of the Round.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subcontractors = collect();
        // NOTE: Can be cleaner...
        if (Auth::user()->hasRole(['vendor'])) {
            $subcontractors = Auth::user()->vendor->subcontractors()->has('user')->with('user')->get();
        }

        return view('admin.rounds.index', compact('subcontractors'));
    }


    public function indexData(Request $request)
    {

        if (Auth::user()->hasRole(['vendor'])) {

            $rounds = Auth::user()->vendor->rounds()->with(['subcontractor.user', 'address']);
        } else if (Auth::user()->hasRole(['subcontractor'])) {

            $rounds = Auth::user()->subcontractor->rounds()->with(['address']);
        } else if (Auth::user()->hasRole(['owner', 'admin', 'manager'])) {

            $rounds = Round::whereCompanyId(Auth::user()->companyChoice->company_id)
                ->with(['vendor.user', 'offers', 'address']);
        }

        return Datatables::of($rounds)->addColumn('number_of_jobs', function ($rounds) {
            return $rounds->jobs()->where('status', Job::ACTIVE)->count();
        })->toJson();
    }

    /**
     * Show the form for creating a new Round.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.rounds.create');
    }

    /**
     * Store a newly created Round in storage.
     *
     * @param  \App\Http\Requests\v1\Round\StoreRoundRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRoundRequest $request)
    {
        // Create an address for the round
        $address = $this->addressRepository->create($request->input('address'));

        // Create the round
        $data = $request->input('round');
        $data['address_id'] = $address->id;

        $round = $this->roundRepository->create($data);

        // Create the notification
        if (isset($round->vendor_id) && env('APP_ENV') == 'production') {
            $notification = Notification::create([
                'recipient_id' => Vendor::find($round->vendor_id)->user_id,
                'message' => 'Round created - ' . $round->name,
                'notification_type_id' => 4, // 5 = new job, 4 = new round
                'ref_id' => $round->id // I forgot. lol
            ]);
            $notification->notify();
        }

        return redirect()->route('admin.rounds.index')
            ->with('success', trans('messages.rounds.created'));
    }

    /**
     * Display the specified Round.
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function show(Round $round)
    {
        // Load all required data related to the round
        $round = $round->load(
            'offers.vendor.user',
            'vendor.user'
        );

        // Add the round's total value
        $round->total_value = $round->jobs()->sum('price');

        // Add the round's vendor value
        $round->vendor_value = 'placeholder';

        // Get the round offers
        $offers = $round->offers;

        // Added varaible "subcontractors" for vendors
        if (Auth::user()->hasRole(['vendor'])) {
            $subcontractors = Auth::user()->vendor->subcontractors()->has('user')->with('user')->get();
            return view('admin.rounds.show', compact('round', 'offers', 'subcontractors'));
        }

        // Return the correct view
        return view('admin.rounds.show', compact('round', 'offers'));
    }

    // banana resolution
    public function getJobs(Request $request, Round $round)
    {
        $jobs = $round->jobs()->allowableTypes()->with(['address', 'round.subcontractor.user', 'latestRecords', 'entity']);

        if (auth()->user()->hasRole(['vendor', 'subcontractor'])) {
            $jobs = $jobs->where('status', 'active');
        }

        return Datatables::of($jobs)
            ->addColumn('active_rule', function ($jobs) {
                return $jobs->activeRule->map(function ($rule) use ($jobs) {
                    $translateRuleService = new TranslateRuleService;
                    return $translateRuleService->getText($rule, $jobs);
                })->implode(', ');
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('status') && ! is_null($request->get('status'))) {
                    $query->where('status', $request->get('status'));
                }
                if ($request->has('search') && ! is_null($request->get('search'))) {
                    //
                    $keyword = $request->get('search');
                    $query->whereRaw("name like ?", ["%{$keyword}%"]);
                }
            })
            ->filterColumn('latest_records', function ($jobs, $keyword) {
                $jobs->whereHas('latestRecords', function ($query) use ($keyword) {
                    return $query->whereRaw("due_date like ?", ["%{$keyword}%"]);
                });
            })
            ->filterColumn('address.address_line_1', function ($jobs, $keyword) {
                $jobs->whereHas('address', function ($query) use ($keyword) {
                    return $query->whereRaw("address_line_1 like ?", ["%{$keyword}%"])
                        ->orWhereRaw("address_line_2 like ?", ["%{$keyword}%"]);
                });
            })
            ->filterColumn('active_rule', function ($jobs, $keyword) {
                return $jobs->whereHas('activeRule', function ($query) use ($keyword) {
                    return $query->whereRaw("frequency_rules.freq like ?", ["%{$keyword}%"])
                        ->orWhereRaw("frequency_rules.interval like ?", ["%{$keyword}%"]);
                });
            })
            ->toJson();
    }

    /**
     * Show the form for editing the specified Round.
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function edit(Round $round)
    {
        // Load all required data related to the round
        $round = $round->load('jobs', 'vendor', 'address');
        // Return the correct view
        return view('admin.rounds.edit', compact('round'));
    }

    /**
     * Update the specified Round in storage.
     *
     * @param  \App\Http\Requests\v1\Round\UpdateRoundRequest  $request
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRoundRequest $request, Round $round)
    {
        // Update the round
        $round = $this->roundRepository->update($round, [
            'name' => $request->input('round.name'),
            'vendor_id' => $request->input('round.vendor_id', null),
            'status' => !$request->has('round.vendor_id') ? 'new' : $round->getOriginal('status'),
            'day' =>  $request->has('round.day') ? (int) $request->input('round.day') : null
        ]);
        
        $vendor_is_using_app = $round->vendor->is_using_app;
        // Update the vendor Id and the status of the jobs under this round
        $jobs = $round->jobs()->whereNotNull('round_id')->get();
        
        foreach($jobs as $job){
            $job->update([
                'vendor_id' => $round->vendor_id,
                'auto_complete' => !$vendor_is_using_app,
            ]);
            $job->records()->where('status', Record::UPCOMING)->update([
                'vendor_id' => $round->vendor_id,
            ]);
        }

        // Update the address for the round
        $address = $this->addressRepository->update($round->address, $request->input('address'));

        // Create the notification
        if (isset($round->vendor_id) && env('APP_ENV') == 'production') {
            $notification = Notification::create([
                'recipient_id' => Vendor::find($round->vendor_id)->user_id,
                'message' => 'Round updated - ' . $round->name,
                'notification_type_id' => 4, // 5 = new job, 4 = new round
                'ref_id' => $round->id // I forgot. lol
            ]);
            $notification->notify();
        }

        // Redirect back to the show round page
        return redirect()->route('admin.rounds.show', $round->id)
            ->with('success', trans('messages.rounds.updated'));
    }

    /**
     * Generate a jobs forecast for this round.
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function forecast(Round $round)
    {
        return view('admin.rounds.forecast', compact('round'));
    }

    /**
     * Remove the specified Round from storage.
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function destroy(Round $round)
    {
        $round->delete();

        return back()->with('success', trans('messages.rounds.deleted'));
    }

    /**
     * Show the round uploads page and form
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function files(Round $round)
    {
        $attachments = $round->attachments;

        return view('admin.rounds.files', compact('round', 'attachments'));
    }


    /**
     * Show the round uploads page and form
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Round $round)
    {
        $this->uploadFiles($request, $round);

        return back()->with('success', trans('messages.rounds.uploads.uploaded'))
            ->with('attachments', $round->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Round $round, Attachment $attachment)
    {
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.rounds.uploads.deleted'))
            ->with('attachments', $round->attachments);
    }

    /**
     * Pause the specified Round
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function pause(Round $round)
    {
        $round->pause();

        return back()->with('success', trans('messages.rounds.actions.paused'));
    }

    /**
     * Deactivate the specified Round
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function cancel(Round $round)
    {
        $round->cancel();

        return back()->with('success', trans('messages.rounds.actions.cancelled'));
    }

    /**
     * Activate the specified Round
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function activate(Round $round)
    {
        $round->activate();

        return back()->with('success', trans('messages.rounds.actions.activated'));
    }

    /**
     * Assign the specified Round to a subcontractor
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function assign(Request $request, Round $round)
    {
        $subcontractor = Subcontractor::whereId($request->subcontractor_id)
            ->whereVendorId(Auth::user()->vendor->id)
            ->firstOrFail();

        $round->assign($subcontractor);

        return back()->with('success', trans('messages.rounds.actions.assigned'));
    }

    /**
     * Assign the specified Round to a subcontractor
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function assign2(Request $request, Round $round)
    {
        $input = $request->all();
        $subcontractor = Subcontractor::whereId($input['subcontractor_id'])
            ->whereVendorId(Auth::user()->vendor->id)
            ->firstOrFail();

        $round->assign($subcontractor);

        $round->subcontractor_share =  !empty($input['subcontractor_share']) ? $input['subcontractor_share'] : 0;
        $round->save();

        return back()->with('success', trans('messages.rounds.actions.assigned'));
    }


    /**
     * Unassign the subscontractor on specific Round 
     *
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function unassign(Request $request, Round $round)
    {
        $round->subcontractor_id = null;
        $round->subcontractor_share = null;
        $round->save();
        return response()->json(['round' => $round], 201);
    }

    /**
     * Add a new History Notes to the specified entity model
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function addRevision(Request $request, Round $round)
    {
        // IMPORTANT
        Revision::unguard();

        $revision = Revision::create([
            'revisionable_type' => get_class($round),
            'revisionable_id' => $round->id,
            'user_id' => Auth::id(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'notes' => $request->input('notes'),
            'context' => $request->input('context', 'system log'),
        ]);

        // IMPORTANT
        Revision::reguard();

        return back()->with('success', trans('messages.rounds.actions.revised'));
    }
}
