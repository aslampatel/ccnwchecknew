<?php

namespace App\Http\Controllers\Admin;

use App\Models\Invite;
use App\Models\Attachment;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Http\Traits\HasUpload;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Http\Requests\OrganisationRequests\OrganisationUpdate;
use App\Http\Requests\OrganisationRequests\OrganisationCreate;
use App\Models\RegionalReviewQuestion;


class OrganisationController extends Controller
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

        // Stop owner from creating more than one active organisation
        $this->middleware('organisation')->only(['create', 'activate']);

        // Make sure only the owner can manipulate organisations
        $this->middleware('role:owner')->except(['index']);

        // Restrict access to the edit/update methods if the
        // organisation is not editable
        $this->middleware('editableSettings')->only('edit', 'update', 'create');

        // Restrict access to the edit/show methods if the
        // user doesn't belong to the organisation
        $this->middleware('viewable')->only('show', 'edit');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view(Route::currentRouteName());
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
     * @param  App\Http\Requests\OrganisationCreate  $request
     * @return \Illuminate\Http\Response
     */
    public function store(OrganisationCreate $request)
    {
        // Create the organisation and fill owner ID field
        $organisation = Organisation::create($request->input('organisation'));

        // Attach the organisation to the user(owner) creating it
        $request->user()
                ->organisations()
                ->attach($organisation->id);

        // Redirect to the organisations index page
        return redirect()->route('admin.organisations.index')
                         ->with('success', trans('messages.organisations.created'));
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($orgId)
    {
        $questions = RegionalReviewQuestion::where('org_id',$orgId)->first();

        if (!isset($questions)) $questions = RegionalReviewQuestion::create(['org_id' => $orgId]);

        return view(Route::currentRouteName(), compact('questions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        return view(Route::currentRouteName());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\OrganisationUpdate  $request
     * @param  int  $organisationId
     * @return \Illuminate\Http\Response
     */
    public function update(OrganisationUpdate $request)
    {
        // Update the organisation
        Organisation::findOrFail($request->organisationId)
                    ->fill($request->input('organisation'))
                    ->save();

        // Redirect to the organisations index page
        return redirect()->route('admin.organisations.show', $request->organisationId)
                         ->with('success', trans('messages.organisations.updated'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  App\Models\Organisation  $organisation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // Delete the organisation
        Organisation::findOrFail($request->organisationId)->delete();

        // Redirect to the organisations index page
        return redirect()->route('admin.organisations.index')
                         ->with('success', trans('messages.organisations.deleted'));
    }

    /**
     * Show the organisation uploads page and form
     *
     * @param  \App\Models\Vendor  $vendor
     * @return \Illuminate\Http\Response
     */
    public function files(Organisation $organisation)
    {
        $attachments = $organisation->attachments;

        return view('admin.organisations.files', compact('organisation', 'attachments'));
    }

    /**
     * Show the organisation uploads page and form
     *
     * @param  \App\Models\Organisation  $organisation
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Organisation $organisation)
    {
        $this->uploadFiles($request, $organisation);

        return back()->with('success', trans('messages.organisations.uploads.uploaded'))
                     ->with('attachments', $organisation->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Organisation $organisation, Attachment $attachment)
    {
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.organisations.uploads.deleted'))
                     ->with('attachments', $organisation->attachments);
    }


    /**
     * Deactivate the specified resource
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $organisationId
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Request $request)
    {
        // Deactivate the organisation
        Organisation::findOrFail($request->organisationId)->deactivate();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.organisations.actions.deactivated'));
    }

    /**
     * Activate the specified resource
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $organisationId
     * @return \Illuminate\Http\Response
     */
    public function activate(Request $request, Organisation $organisation)
    {
        // Activate the organisation
        Organisation::findOrFail($request->organisationId)->activate();

        // Redirect back to the correct page
        return back()->with('success', trans('messages.organisations.actions.activated'));
    }
}
