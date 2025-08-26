<?php

namespace App\Http\Controllers\BaseControllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Attachment;
use App\Models\Job;
use App\Models\Role;
use App\Models\Offer;
use App\Models\Record;
use App\Models\Subcontractor;
use App\Models\Round;
use App\Models\CompanyUser;
use Illuminate\Http\Request;
use App\Http\Traits\HasUpload;
use Venturecraft\Revisionable\Revision;
use Illuminate\Support\Facades\Password;
use App\Http\Requests\VendorRequests\UpdateVendor;
use App\Http\Requests\VendorRequests\CreateVendor;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Repositories\Backend\AddressRepository;
use App\Repositories\Backend\VendorRepository;
use App\Services\Vendor\InactiveVendor;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Yajra\DataTables\Facades\DataTables;
use DB; 
use Str;

abstract class VendorsBaseController extends WebAppController
{
    use SendsPasswordResetEmails, HasUpload;

    protected $addressRepository;

    protected $vendorRepository;
    /**
     * Create a new controller instance
     *
     * @param  Recurr\Rule
     * @param  Recurr\Transformer\TextTransformer
     * @return void
     */
    public function __construct(VendorRepository $vendorRepository, AddressRepository $addressRepository)
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive', 'choice']);

        // Make sure only the owner, admin, and manager can access vendors
        $this->middleware('role:owner|admin|manager');

        $this->addressRepository = $addressRepository;
        $this->vendorRepository = $vendorRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.vendors.index');
    }


    public function indexData()
    {
        DB::enableQueryLog();

        $vendors = Vendor::where('company_id', auth()->user()->companyChoice->company_id)
            ->with([
                'address',
                'user',
                'forecasts' => function ($q) {
                    // $q->whereDate('date', Carbon::today())->latest();
                    $q->whereDate('date', '>=', Carbon::today()->startOfMonth())
                    ->whereDate('date', '<=', Carbon::today()->endOfMonth())
                    ->latest();
                },
                'nextMonthForecasts' => function ($q) {
                   // $q->whereDate('date', Carbon::today()->startOfMonth())->latest();
                    //$q->whereDate('date', Carbon::today()->endOfMonth())->latest();
                     $q->whereDate('date', '>=', Carbon::today()->startOfMonth())
                     ->whereDate('date', '<=', Carbon::today()->endOfMonth())
                     ->latest();
                },
                'chargeRateValues' => function ($q) {
                    $q->whereDate('date', '<', Carbon::today()->startOfMonth())
                        ->whereDate('date', '>', Carbon::today()->subMonth(1)->endOfMonth())
                        ->latest();
                }
            ]);

           /*  $quries = DB::getQueryLog();
            foreach (DB::getQueryLog() as $q) {
                $queryStr = \Str::replaceArray('?', $q['bindings'], $q['query']);
                echo $queryStr . ";\n";
            }
            die; */
        return DataTables::of($vendors)->toJson();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $vendor = new Vendor;
        $userRole = Role::where('name', 'vendor')->first();

        return view('admin.vendors.create', compact('vendor', 'userRole'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateVendor $request)
    {
        // Create an active user account for the new vendor
        $vendor = $this->vendorRepository->create([
            'address' => request('address'),
            'user' => request('user'),
            'abn' => $request->input('vendor.abn'),
            'gst' => $request->input('gst') ?? 0,
            "auto_accept" => $request->input('auto_accept') ?? 0,
            'business_name' => $request->input('vendor.business_name'),
            'use_fixed_rate' => $request->input('use_fixed_rate') ? true : false,
            'fixed_rate' => $request->input('fixed_rate'),
            'xero_contact_id' => $request->input('vendor.xero_contact_id') ?? null,
            'is_using_app' => $request->input('vendor.is_using_app') ?? false,
        ], auth()->user()->companyChoice->company);

        // An email is sent to the vendor to reset their password
        $this->sendResetLinkEmail($request);

        // Redirect to the vendors index page
        return redirect()->route('admin.vendors.index')
            ->with('success', trans('messages.vendors.created'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Vendor $vendor)
    {
        // Get the vendor's role
        $userRole = $vendor->user->roles->first();

        if (auth()->user()->hasRole(['owner', 'admin', 'manager'])) {
            $subcontractors = $vendor->subcontractors;
            $rounds = $vendor->rounds;

            return view('admin.vendors.show', compact('vendor', 'userRole', 'subcontractors', 'rounds'));
        }

        return view('admin.vendors.show', compact('vendor', 'userRole'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Vendor $vendor)
    {
        // Get the vendor's role
        $userRole = $vendor->user->roles->first();

        return view('admin.vendors.edit', compact('vendor', 'userRole'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateVendor $request, Vendor $vendor)
    {
        $inputVendor = $request->input('vendor');

        // Update the address of the vendor
        $address = $this->addressRepository->update($vendor->address, $request->input('address'));

        if (!empty($inputVendor['use_fixed_rate'])) $inputVendor['use_fixed_rate'] = true;
        else $inputVendor['use_fixed_rate'] = false;

        // Update the vendor's ABN
        $vendor = $this->vendorRepository->update($vendor, $inputVendor + [
            'gst' => $request->input('gst') ?? 0,
            'is_using_app' => $request->input('is_using_app') ?? 0,
            'auto_accept' => $request->input('auto_accept') ?? 0,
            'vendor_name' => request('user.first_name') . ' ' . request('user.last_name')
        ]);

        // Update the user account of the vendor
        $vendor->user()->update($request->input('user'));

        // Attach the vendor role to this user
        $vendor->user->roles()->sync($request->input('role_id'));

        // Redirect to the vendors index page
        return redirect()->route('admin.vendors.show', $vendor)
            ->with('success', trans('messages.vendors.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Vendor $vendor)
    {
        $jobCount = Job::where('vendor_id', $vendor->id)->has('records')->count();
        $recordCount = Record::where('vendor_id', $vendor->id)->has('job')->count();
        $roundCount = Round::where('vendor_id', $vendor->id)->count();
        $subcontractorCount = Subcontractor::where('vendor_id', $vendor->id)->count();

        if ($jobCount != 0 || $recordCount != 0 || $roundCount != 0 || $subcontractorCount != 0) {
            return back()->withErrors('Cannot delete vendor because there are jobs or records or rounds or subcontractors attached to this vendor.');
        }

        // Delete the specified vendor
        if ($vendor->delete()) {
            $vendor->user()->update(['is_active' => false]); // make the user inactive
            $vendor->user()->delete();   // delete the related user
        }

        // Redirect to the vendor index page
        return back()->with('success', trans('messages.vendors.deleted'));
    }

    /**
     * Show the vendor uploads page and form
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function files(Vendor $vendor)
    {
        $attachments = $vendor->attachments;

        return view('admin.vendors.files', compact('vendor', 'attachments'));
    }

    /**
     * Show the vendor uploads page and form
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Vendor $vendor)
    {
        $this->uploadFiles($request, $vendor);

        return back()->with('success', trans('messages.vendors.uploads.uploaded'))
            ->with('attachments', $vendor->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Vendor $vendor, Attachment $attachment)
    {
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.vendors.uploads.deleted'))
            ->with('attachments', $vendor->attachments);
    }

    /**
     * Deactivate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Vendor $vendor)
    {
        // Deactivate the specified vendor
        $vendor->deactivate();

        (new InactiveVendor($vendor))->deactivate();

        return back()->with('success', trans('messages.vendors.actions.deactivated'));
    }

    /**
     * Activate the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function activate(Vendor $vendor)
    {
        // Activate the specified vendor
        $vendor->activate();

        (new InactiveVendor($vendor))->activate();

        return back()->with('success', trans('messages.vendors.actions.activated'));
    }

    /**
     * Add a new History Notes to the specified entity model
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function addRevision(Request $request, Vendor $vendor)
    {
        // IMPORTANT
        Revision::unguard();

        $revision = Revision::create([
            'revisionable_type' => get_class($vendor),
            'revisionable_id' => $vendor->id,
            'user_id' => auth()->id(),
            'notes' => $request->input('notes'),
            'context' => $request->input('context', 'system log'),
        ]);

        // IMPORTANT
        Revision::reguard();

        return back()->with('success', trans('messages.vendors.actions.revised'));
    }

    /*
    |--------------------------------------------------------------------------
    | Overridden methods from SendsPasswordResetEmails
    |--------------------------------------------------------------------------
    */

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(CreateVendor $request)
    {
        $this->validateEmail($request);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $response = $this->broker()->sendResetLink(
            ['email' => $request->input('user.email')]
        );

        return $response == Password::RESET_LINK_SENT
            ? $this->sendResetLinkResponse($response)
            : $this->sendResetLinkFailedResponse($request, $response);
    }

    /**
     * Validate the email for the given request.
     *
     * @param \Illuminate\Http\Request  $request
     * @return void
     */
    protected function validateEmail(CreateVendor $request)
    {
        $this->validate($request, ['user.email' => 'required|email']);
    }
}
