<?php

namespace App\Http\Controllers\Admin;

use App\Models\Company;
use App\Models\Address;
use App\Models\Attachment;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Http\Traits\HasUpload;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\CompanyRequests\CompanyUpdate;
use App\Http\Requests\CompanyRequests\CompanyCreate;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Models\XeroTenant;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Image;

class CompanyController extends Controller
{
    use HasUpload;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive']);

        // Make sure only the owner, admin, and manager
        // can manipulate companies
        $this->middleware('role:owner|admin|manager');

        // Restrict access to the edit/update methods if the
        // company is not editable
        $this->middleware('editableSettings')
            ->only('edit', 'update', 'create');

        // Restrict access to the edit/show methods if the
        // user doesn't belong to the organisation
        $this->middleware('viewable')->only('show', 'edit');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\CompanyCreate  $request
     * @param  int  $organisationId
     * @return \Illuminate\Http\Response
     */
    public function store(CompanyCreate $request, $organisationId)
    {
        // Create the address of the company
        $address = Address::create($request->input('address'));

        // Create the company with the organisation ID and new address ID
        $company = Company::create($request->input('company') + [
            'organisation_id' => $organisationId,
            'address_id' => $address->id
        ]);

        // Redirect to the organisations index page
        return redirect()->route('admin.organisations.show', $organisationId)
            ->with('success', trans('messages.companies.created'));
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        $companyId = request()->companyId;
        $xeroTenants = XeroTenant::get();
        $jobTypes = \Auth::user()->companies->find($companyId)->jobTypes;
        return view(Route::currentRouteName(), compact('jobTypes', 'xeroTenants'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        $companyId = request()->companyId;
        $xeroTenants = XeroTenant::get();
        $jobTypes = \Auth::user()->companies->find($companyId)->jobTypes;
        return view(Route::currentRouteName(), compact('jobTypes', 'xeroTenants'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\CompanyUpdate  $request
     * @param  int  $organisationId
     * @param  int  $companyId
     * @return \Illuminate\Http\Response
     */
    public function update(Request $oRequest, CompanyUpdate $request, $organisationId, $companyId)
    {
        // Get an instance of the company
        $company = Company::withTrashed()
            ->where('id', $companyId)
            ->first();

        // Update the company
        $company->fill($request->input('company'))
            ->save();

        // Update the address of the company
        $company->address()
            ->withTrashed()
            ->update($request->input('address'));

        self::uploadLogo($oRequest, $company, 'company');

        // Redirect to the organisations index page
        return redirect()->route('admin.companies.show', [
            'organisationId' => $organisationId,
            'companiesId'    => $companyId,
        ])->with('success', trans('messages.companies.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $organisationIds
     * @param  App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $organisationId, Company $company)
    {
        // Delete the specified company
        $company->delete();

        // Redirect to the organisations index page
        return back()->with('success', trans('messages.companies.deleted'));
    }

    /**
     * Show the organisation uploads page and form
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function files(Organisation $organisation, Company $company)
    {
        $attachments = $company->attachments;

        return view('admin.companies.files', compact('organisation', 'company', 'attachments'));
    }

    /**
     * Show the organisation uploads page and form
     *
     * @param  \App\Models\Organisation  $organisation
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Organisation $organisation, Company $company)
    {
        $this->uploadFiles($request, $company);

        return back()->with('success', trans('messages.companies.uploads.uploaded'))
            ->with('attachments', $company->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Organisation $organisation, Company $company, Attachment $attachment)
    {
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.companies.uploads.deleted'))
            ->with('attachments', $company->attachments);
    }


    /**
     * Deactivate the specified resource
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $organisationId
     * @param  App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Request $request, $organisationId, Company $company)
    {
        // Deactivate the company
        $company->deactivate();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.companies.actions.deactivated'));
    }

    /**
     * Activate the specified resource
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $organisationId
     * @param  App\Models\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function activate(Request $request, $organisationId, Company $company)
    {
        // Activate the company
        $company->activate();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.companies.actions.activated'));
    }

    /**
     * Helper function to upload logo.
     *
     * @return true
     */
    public function uploadLogo($request, $entity, $entityType)
    {
        if ($request->hasFile('logo')) {
            $fileName = 'public/' . $entityType . '/' . $entity->id . '/logo' . '_' . Carbon::now()->toIso8601String() . '.jpg';
            $img = Image::make($request->file('logo'))
                ->encode('jpg', 80)
                ->resize(600, null, function ($constraint) {
                    $constraint->aspectRatio();
                })
                ->stream();
            $path = Storage::put($fileName, $img->__toString(), 'public');
            $entity->logo = Storage::url($fileName);
            $entity->logo_filepath = $fileName;
            $entity->save();
            return true;
        }
        return false;
    }
}
