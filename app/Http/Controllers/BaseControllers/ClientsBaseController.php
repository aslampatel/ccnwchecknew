<?php

namespace App\Http\Controllers\BaseControllers;

use App\Models\Address;
use App\Models\Client;
use App\Models\User;
use App\Models\ClientUser;
use App\Models\Role;
use App\Models\Job;
use App\Models\Reviewer;
use App\Models\Attachment;
use Illuminate\Http\Request;
use App\Http\Traits\HasUpload;
use Venturecraft\Revisionable\Revision;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Http\Requests\v2\Client\ManageClientRequest;
use App\Http\Requests\v2\Client\StoreClientRequest;
use App\Http\Requests\v2\Client\UpdateClientRequest;
use App\Repositories\Backend\AddressRepository;
use App\Repositories\Backend\ClientRepository;
use Yajra\DataTables\DataTables;

abstract class ClientsBaseController extends WebAppController
{
    use HasUpload;

    private $addressRepository;

    private $clientRepository;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(AddressRepository $addressRepository, ClientRepository $clientRepository)
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create a client
        $this->middleware('can:modify,App\Models\Client')->only(['create', 'edit']);


        $this->clientRepository = $clientRepository;
        $this->addressRepository = $addressRepository;
    }

    /**
     * Display a listing of Clients.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(ManageClientRequest $request)
    {
        // Get all the clients to be displayed to the owner/admin/manager
        return view('admin.clients.index');
    }


    public function indexData(ManageClientRequest $request)
    {
        $clients = Client::whereCompanyId(auth()->user()->companyChoice->company_id)
            ->with('address');

        return DataTables::of($clients)->toJson();
    }

    /**
     * Show the form for creating a new Client.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(ManageClientRequest $request)
    {
        return view('admin.clients.create');
    }

    /**
     * Store a newly created Client in storage.
     *
     * @param  \App\Http\Requests\ClientRequests\CreateClient  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreClientRequest $request)
    {
        $input = $request->input('client');
        if (!isset($input['pos'])) $input['pos'] = 0;

        // Create the address of the client
        $address = $this->addressRepository->create($request->input('address'));

        // Create the client
        $client = $this->clientRepository->create($input, $address);

        // The user clicked on the "Create Client & Entity" button
        if ($request->has('create') and $request->input('create') == 'entity') {
            $address->entity()->create($client->getAttributes() + [
                'client_id' => $client->id
            ]);
        }

        return redirect()->route('admin.clients.show', $client)
            ->with('success', trans('messages.clients.created'));
    }

    /**
     * Display the specified Client.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function show(ManageClientRequest $request, Client $client)
    {
        // Get all the client's entities
        $entities = $client->entities;

        $clientUsers = ClientUser::where('client_id', $client->id)->get();
        $reviewers = Reviewer::where('client_id', $client->id)->get();
        $users = array();
        foreach ($clientUsers as $clientUser) {
            $user = User::find($clientUser->user_id);
            array_push($users, $user);
        }
        foreach ($reviewers as $reviewer) {
            $user = User::find($reviewer->user_id);
            $user->job_id = $reviewer->job_id;
            array_push($users, $user);
        }
        $roles = Role::whereIn('name', ['client-admin', 'client-reviewer'])->get();

        $clientUsers = ClientUser::where('client_id', $client->id)->get();

        return view('admin.clients.show', compact('client', 'entities', 'users', 'roles'));
    }

    /**
     * Show the form for editing the specified Client.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function edit(ManageClientRequest $request, Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Update the specified Client in storage.
     *
     * @param  \App\Http\Requests\ClientRequests\UpdateClient  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $input = $request->input('client');

        $input['auto_invoice'] = isset($input['auto_invoice'])?$input['auto_invoice']:0;
        $input['has_seperate_invoice'] = isset($input['has_seperate_invoice']) ? $input['has_seperate_invoice'] : false;
        if (!isset($input['pos'])) $input['pos'] = 0;

        // Update and save
        $client = $this->clientRepository->update($client, $input);

        // Update the address of the company
        $address = $this->addressRepository->update($client->address, $request->input('address'));

        // Redirect to the clients index page
        return redirect()->route('admin.clients.show', $client->load('address'))
            ->with('success', trans('messages.clients.updated'));
    }

    /**
     * Remove the specified Client from storage.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function destroy(ManageClientRequest $request, Client $client)
    {
        $this->clientRepository->deleteById($client->id);

        return back()->with('success', trans('messages.clients.deleted'));
    }

    /**
     * Show the client uploads page and form
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function files(Client $client)
    {
        // Get all the clients attachments
        $attachments = $client->attachments;

        return view('admin.clients.files', compact('client', 'attachments'));
    }

    /**
     * Upload the client files
     *
     * @param  \App\Http\Requests\AttachmentsRequests\UploadFiles  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Client $client)
    {
        // Upload all the client files
        $this->uploadFiles($request, $client);

        return back()->with('success', trans('messages.clients.uploads.uploaded'))
            ->with('attachments', $client->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Client $client, Attachment $attachment)
    {
        // Delete a specified the client files
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.clients.uploads.deleted'))
            ->with('attachments', $client->attachments8);
    }

    /**
     * Deactivate the specified Client
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Client $client)
    {
        // Deactivate a specified client
        $client->deactivate();

        return back()->with('success', trans('messages.clients.actions.deactivated'));
    }


    /**
     * Deactivate the specified Client
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function activate(Client $client)
    {
        // Deactivate a specified client
        $client->activate();

        return back()->with('success', trans('messages.clients.actions.activated'));
    }


    /**
     * Add a new History Notes to the specified Client model
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function addRevision(Request $request, Client $client)
    {
        // NOTE: The Revisionable has a mass-assignment guard that needs
        // to be removed if manually creating a Revision model
        Revision::unguard();

        $revision = Revision::create([
            'revisionable_type' => get_class($client),
            'revisionable_id' => $client->id,
            'user_id' => auth()->id(),
            'notes' => $request->input('notes'),
            'context' => $request->input('context', 'system log'), // default to 'system log'
        ]);

        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success', trans('messages.clients.actions.revised'));
    }
}
