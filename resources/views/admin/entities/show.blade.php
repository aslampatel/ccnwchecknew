@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() == 'admin.entities.show')
    {!! Breadcrumbs::render('admin.entities.show', $entity) !!}
@elseif (Route::currentRouteName() == 'admin.clients.entities.show')
    {!! Breadcrumbs::render('admin.clients.entities.show', $client, $entity) !!}
@endif

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                View Client Entity
            </div>
            <div class="col-sm-4 text-right">

                @if (Route::currentRouteName() === 'admin.entities.show')

                    <a href="{{ route('admin.entities.files', $entity) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-file"></span> Files
                    </a>

                    @can('modify', App\Models\Entity::class)
                        <a href="{{ route('admin.entities.edit', $entity->id) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-pencil"></span> Edit Entity
                        </a>
                    @endcan

                @elseif (Route::currentRouteName() === 'admin.clients.entities.show')

                    <a href="{{ route('admin.clients.entities.files', ['client' => $client, 'entity' => $entity]) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-file"></span> Files
                    </a>

                    @can('modify', App\Models\Entity::class)
                        <a href="{{ route('admin.clients.entities.edit', ['clientId' => $client->id, 'entityId' => $entity->id]) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-pencil"></span> Edit Entity
                        </a>
                    @endcan

                @endif
            </div>
        </div>
    </div>

    <div class="panel-body">
        @if (Route::currentRouteName() == 'admin.entities.show')

            @include('includes.forms.entityForm', [
                'formAction' => '',
                'methodField' => '',
                'submitButton' => '',
                'cancelRoute' => route('admin.entities.index'),
                'cancelButton' => 'Back',
                'disabled' => true
            ])

        @elseif (Route::currentRouteName() == 'admin.clients.entities.show')

            @include('includes.forms.entityForm', [
                'formAction' => '',
                'methodField' => '',
                'submitButton' => '',
                'cancelRoute' => route('admin.clients.show', $client->id),
                'cancelButton' => 'Back',
                'disabled' => true
            ])

        @endif
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">Jobs
        @if (Route::currentRouteName() == 'admin.entities.show')

            @can('modify', App\Models\Entity::class)
                <div class="pull-right">
                    <a href="{{ route('admin.entities.jobs.create', $entity->id) }}" class="btn btn-primary">Add Job</a>
                </div>
            @endcan

        @elseif (Route::currentRouteName() == 'admin.clients.entities.show')

            @can('modify', App\Models\Entity::class)
                <div class="pull-right">
                    <a href="{{ route('admin.clients.entities.jobs.create', ['clientId' => $client->id, 'entityId' => $entity->id]) }}" class="btn btn-primary">Add Job</a>
                </div>
            @endcan

        @endif
    </div>

    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @if (Route::currentRouteName() == 'admin.entities.show')

                    @include('includes.tables.jobs.jobsTable', [
                        'parameters'        => ['entityId' => $entity->id ],
                        'datatableSource'   => route('admin.entities.show.jobs', $entity->id),
                        'jobsBaseUrl'       =>  "/entities/".$entity->id."/jobs",
                        'showRouteName'     => 'admin.entities.jobs.show',
                        'pauseRouteName'    => 'admin.entities.jobs.pause',
                        'activateRouteName' => 'admin.entities.jobs.activate',
                        'cancelRouteName'   => 'admin.entities.jobs.cancel',
                        'deleteRouteName'   => 'admin.entities.jobs.destroy',
                    ])

                @elseif (Route::currentRouteName() == 'admin.clients.entities.show')

                    @include('includes.tables.jobs.jobsTable', [
                        'parameters'        => ['clientId' => $client->id, 'entityId' => $entity->id],
                        'showRouteName'     => 'admin.clients.entities.jobs.show',
                        'datatableSource'   => route('admin.clients.entities.show.jobs', ['clientId' => $client->id, 'entityId' => $entity->id]),
                        'jobsBaseUrl'       =>  "/clients/".$client->id."/entities/".$entity->id."/jobs",
                        'pauseRouteName'    => 'admin.clients.entities.jobs.pause',
                        'activateRouteName' => 'admin.clients.entities.jobs.activate',
                        'cancelRouteName'   => 'admin.clients.entities.jobs.cancel',
                        'deleteRouteName'   => 'admin.clients.entities.jobs.destroy',
                    ])

                @endif
            </div>
        </div>
    </div>
</div>

@if (Route::currentRouteName() == 'admin.entities.show' || Route::currentRouteName() == 'admin.clients.entities.show')
    <history-index history-link="{{route('admin.v2.entities.histories.index', ['entity' => $entity])}}"></history-index>
@endif

@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Job',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected job?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Pause Jobs',
        'modalId'           => 'pause-bulk-modal',
        'confirmationText'  => 'Are you sure you want to pause the selected jobs?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Pause',
        'btnClass'          => 'btn-warning pause-bulk-action',
        'pause_fields'     => true
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Pause Job',
        'modalId'           => 'pause-modal',
        'confirmationText'  => 'Are you sure you want to pause the selected job?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Pause',
        'btnClass'          => 'btn-warning',
        'pause_fields'     => true
    ])

    @include('includes.modals.confirmationModal', [
            'modalHeader'       => 'Cancel Job',
            'modalId'           => 'cancel-modal',
            'confirmationText'  => 'Are you sure you want to cancel the selected job?',
            'methodField'       => method_field('PATCH'),
            'submit'            => 'Cancel',
            'btnClass'          => 'btn-warning  cancel-bulk-action',
            'canceled_fields'   => true
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Job',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected job?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Note Delete',
        'modalId'           => 'delete-note-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected history note?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @if (Route::currentRouteName() == 'admin.entities.show')

        @include('includes.modals.addHistoryNotes', [
            'formAction'        => route('admin.entities.notes.store', $entity),
            'modalHeader'       => 'Add History Notes',
            'modalId'           => 'add-history-modal',
            'methodField'       => method_field('POST'),
            'submit'            => 'Add',
            'btnClass'          => 'btn-primary'
        ])

    @elseif (Route::currentRouteName() == 'admin.clients.entities.show')

        @include('includes.modals.addHistoryNotes', [
            'formAction'        => route('admin.clients.entities.notes.store', ['client' => $client, 'entity' => $entity]),
            'modalHeader'       => 'Add History Notes',
            'modalId'           => 'add-history-modal',
            'methodField'       => method_field('POST'),
            'submit'            => 'Add',
            'btnClass'          => 'btn-primary'
        ])

    @endif
@endsection

@section('scripts')
@endsection
