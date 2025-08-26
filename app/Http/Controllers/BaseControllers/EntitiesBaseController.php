<?php

namespace App\Http\Controllers\BaseControllers;

use Carbon\Carbon;
use App\Models\Entity;
use App\Models\Client;
use App\Models\Address;
use App\Models\Attachment;
use Illuminate\Http\Request;
use App\Http\Traits\HasUpload;
use Venturecraft\Revisionable\Revision;
use App\Http\Requests\EntityRequests\CreateEntity;
use App\Http\Requests\EntityRequests\UpdateEntity;
use App\Repositories\Backend\AddressRepository;
use App\Services\Job\TranslateRuleService;
use Spatie\Geocoder\Geocoder;
use Yajra\Datatables\Datatables;

abstract class EntitiesBaseController extends WebAppController
{
    protected $addressRepository;

    use HasUpload;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(AddressRepository $addressRepository)
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create an entity
        $this->middleware('can:modify,App\Models\Entity')->only(['create', 'edit']);
        $this->addressRepository = $addressRepository;
    }

    /**
     * Display a listing of the Entity.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // NOTE: Entities don't have a direct relationship to the
        // company choice of the user

        // Get all the entities to be displayed
        return view('admin.entities.index');
    }

    public function indexData()
    {
        $entities = Entity::whereHas('client', function ($query) {
            $query->where('company_id', auth()->user()->companyChoice->company_id);
        })->with(['client', 'address']);

        return Datatables::of($entities)->toJson();
    }

    /**
     * Show the form for creating a new Entity.
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function create(Client $client)
    {
        return view('admin.entities.create', compact('client'));
    }

    /**
     * Store a newly created Entity in storage.
     *
     * @param  \App\Http\Requests\EntityRequests\CreateEntity  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function store(CreateEntity $request, Client $client)
    {
        // Create the address of the entity
        $address = $this->addressRepository->create(request('address'));

        // Create the entity and associate is with the client and address
        $entity = Entity::create($request->input('entity') + [
            'client_id' => $client->id,
            'address_id' => $address->id
        ]);

        return redirect()->route($this->getFullRouteName('show'), [
            'client' => $client,
            'entity' => $entity
        ])->with('success', trans('messages.entities.created'));
    }

    /**
     * Display the specified Entity.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function show(Client $client, Entity $entity)
    {
        // banana
        return view('admin.entities.show')
            ->with('client', $client)
            ->with('entity', $entity);
    }

    // banana resolution
    public function getJobs(Request $request, Client $client, Entity $entity)
    {
        $jobs = $entity->jobs()
            ->with(['address','latestRecords', 'entity'])
            ->allowableTypes();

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
     * Show the form for editing the specified Entity.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function edit(Client $client, Entity $entity)
    {
        return view('admin.entities.edit', compact('client', 'entity'));
    }

    /**
     * Update the specified Entity in storage.
     *
     * @param  \App\Http\Requests\EntityRequests\UpdateEntity  $request
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateEntity $request, Client $client, Entity $entity)
    {
        // Update the entity
        $input = $request->input('entity');
        $input['has_seperate_invoice'] = isset($input['has_seperate_invoice']) ? $input['has_seperate_invoice'] : false;
        $entity->fill($input)->save();

        // Update the entity address
        $this->addressRepository->update($entity->address, request('address'));

        // Redirect to the show entity page
        return redirect()
            ->route($this->getFullRouteName('show'), compact('client', 'entity'))
            ->with('success', trans('messages.entities.updated'));
    }

    /**
     * Remove the specified Entity from storage.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function destroy(Client $client, Entity $entity)
    {
        // Delete the client entity
        $entity->delete();

        return back()->with('success', trans('messages.entities.deleted'));
    }

    /**
     * Show the entities uploads page and form
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function files(Client $client, Entity $entity)
    {
        // Get the all the entity attachments
        $attachments = $entity->attachments;

        return view('admin.entities.files', compact('client', 'entity', 'attachments'));
    }


    /**
     * Show the entity uploads page and form
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function upload(Request $request, Client $client, Entity $entity)
    {
        // Upload all the entity files
        $this->uploadFiles($request, $entity);

        return back()->with('success', trans('messages.entities.uploads.uploaded'))
            ->with('attachments', $entity->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Client $client, Entity $entity, Attachment $attachment)
    {
        // Delete a specified entity file
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.entities.uploads.deleted'))
            ->with('attachments', $entity->attachments);
    }

    /**
     * Deactivate the specified Entity
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function deactivate(Client $client, Entity $entity)
    {
        // Deactivate a specified entity
        $entity->deactivate();

        return back()->with('success', trans('messages.entities.actions.deactivated'));
    }

    /**
     * Activate the specified Entity
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function activate(Client $client, Entity $entity)
    {
        // Activate a specified entity
        $entity->activate();

        return back()->with('success', trans('messages.entities.actions.activated'));
    }

    /**
     * Add a new History Notes to the specified entity model
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @return \Illuminate\Http\Response
     */
    public function addRevision(Request $request, Client $client, Entity $entity)
    {
        // NOTE: The Revisionable has a mass-assignment guard that needs
        // to be removed if manually creating a Revision model
        Revision::unguard();

        $revision = Revision::create([
            'revisionable_type' => get_class($entity),
            'revisionable_id' => $entity->id,
            'user_id' => auth()->id(),
            'notes' => $request->input('notes'),
            'context' => $request->input('context', 'system log'),
        ]);

        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success', trans('messages.entities.actions.revised'));
    }
}
