@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.show')

    {!! Breadcrumbs::render('admin.jobs.show', $job) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.show', $client, $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

    {!! Breadcrumbs::render('admin.entities.jobs.show', $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

    {!! Breadcrumbs::render('admin.rounds.jobs.show', $round, $job) !!}

@endif

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">

            <div class="col-sm-8">
                View Job
            </div>

            <div class="col-sm-4 text-right">
                @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))

                    @if (Route::currentRouteName() === 'admin.jobs.show')

                        <a href="{{ route('admin.jobs.files', $job) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-file"></span> Files
                        </a>

                        @can('modify', App\Models\Job::class)
                            <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-primary">
                                <span class="glyphicon glyphicon-pencil"></span> Edit
                            </a>
                        @endcan

                    @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

                        <a href="{{ route('admin.clients.entities.jobs.files', ['client' => $client, 'entity' => $entity, 'job' => $job]) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-file"></span> Files
                        </a>

                        @can('modify', App\Models\Job::class)
                            <a href="{{ route('admin.clients.entities.jobs.edit', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]) }}" class="btn btn-primary">
                                <span class="glyphicon glyphicon-pencil"></span> Edit
                            </a>
                        @endcan

                    @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

                        <a href="{{ route('admin.rounds.jobs.files', ['round' => $round, 'job' => $job]) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-file"></span> Files
                        </a>

                        @can('modify', App\Models\Job::class)
                            <a href="{{ route('admin.rounds.jobs.edit', ['round' => $round->id, 'job' => $job->id]) }}" class="btn btn-primary">
                                <span class="glyphicon glyphicon-pencil"></span> Edit
                            </a>
                        @endcan

                    @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

                        <a href="{{ route('admin.entities.jobs.files', ['entity' => $entity, 'job' => $job]) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-file"></span> Files
                        </a>

                        @can('modify', App\Models\Job::class)
                            <a href="{{ route('admin.entities.jobs.edit', ['entity' => $entity->id, 'job' => $job->id]) }}" class="btn btn-primary">
                                <span class="glyphicon glyphicon-pencil"></span> Edit
                            </a>
                        @endcan

                    @endif
                @endif
            </div>

        </div>
    </div>

    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.show')

            @include('includes.forms.jobForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.jobs.index'),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

            @include('includes.forms.jobForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.clients.entities.show', ['clientId' => $client->id, 'entityId' => $entity->id]),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

            @include('includes.forms.jobForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.entities.show', $entity->id),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

            @include('includes.forms.jobForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.rounds.show', $round->id),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @endif
    </div>
</div>
@if (!Auth::user()->hasRole(['client-admin']))
<div class="panel panel-default">
    <div class="panel-heading">Frequency Rules

        @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))

            @if (Route::currentRouteName() === 'admin.jobs.show')

                <a href="{{ route('admin.jobs.rules', ['job' => $job->id]) }}" class="btn btn-primary pull-right">
                    <span class="glyphicon glyphicon-plus"></span> Add Rule
                </a>

            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

                <a href="{{ route('admin.rounds.jobs.rules', ['round' => $round->id, 'job' => $job->id]) }}" class="btn btn-primary pull-right">
                    <span class="glyphicon glyphicon-plus"></span> Add Rule
                </a>
            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

                <a href="{{ route('admin.clients.entities.jobs.rules', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]) }}" class="btn btn-primary pull-right">
                    <span class="glyphicon glyphicon-plus"></span> Add Rule
                </a>

            @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

                <a href="{{ route('admin.entities.jobs.rules', ['entity' => $entity->id, 'job' => $job->id]) }}" class="btn btn-primary pull-right">
                    <span class="glyphicon glyphicon-plus"></span> Add Rule
                </a>

            @endif

        @endif

    </div>
    <div class="panel-body">
        <div class="col-md-12">
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager', 'vendor']))
                @if (Route::currentRouteName() === 'admin.jobs.show')

                    @include('includes.tables.frequencies.jobFrequenciesTable', [
                        'parameters' => ['job' => $job->id],
                        'modifyRuleRouteName' => 'admin.jobs.rules.edit',
                        'detachRuleRouteName' => 'admin.jobs.detach'
                    ])

                @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

                    @include('includes.tables.frequencies.jobFrequenciesTable', [
                        'parameters' => ['round' => $round->id, 'job' => $job->id],
                        'modifyRuleRouteName' => 'admin.rounds.jobs.rules.edit',
                        'detachRuleRouteName' => 'admin.rounds.jobs.detach'
                    ])

                @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

                    @include('includes.tables.frequencies.jobFrequenciesTable', [
                        'parameters' => ['entity' => $entity->id, 'job' => $job->id],
                        'modifyRuleRouteName' => 'admin.entities.jobs.rules.edit',
                        'detachRuleRouteName' => 'admin.entities.jobs.detach'
                    ])

                @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

                    @include('includes.tables.frequencies.jobFrequenciesTable', [
                        'parameters' => ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id],
                        'modifyRuleRouteName' => 'admin.clients.entities.jobs.rules.edit',
                        'detachRuleRouteName' => 'admin.clients.entities.jobs.detach'
                    ])

                @endif
            @endif
        </div>
    </div>
</div>
@endif

<div class="panel panel-default">
    <div class="panel-heading">Records</div>
    <div class="panel-body">
        <div class="col-md-12">

            @if (Route::currentRouteName() === 'admin.jobs.show')

                @include('includes.tables.records.recordsTable', [
                    'parameters' => ['job' => $job->id],
                    'deleteRouteName' => 'admin.jobs.records.destroy',
                    'showRouteName' => 'admin.jobs.records.show'
                ])

            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

                @include('includes.tables.records.recordsTable', [
                    'parameters' => ['round' => $round->id, 'job' => $job->id],
                    'deleteRouteName' => 'admin.rounds.jobs.records.destroy',
                    'showRouteName' => 'admin.rounds.jobs.records.show'
                ])

            @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

                @include('includes.tables.records.recordsTable', [
                    'parameters' => ['entity' => $entity->id, 'job' => $job->id],
                    'deleteRouteName' => 'admin.entities.jobs.records.destroy',
                    'showRouteName' => 'admin.entities.jobs.records.show'
                ])

            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

                @include('includes.tables.records.recordsTable', [
                    'parameters' => ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id],
                    'deleteRouteName' => 'admin.clients.entities.jobs.records.destroy',
                    'showRouteName' => 'admin.clients.entities.jobs.records.show'
                ])

            @endif
        </div>
    </div>
</div>

{{-- @if(Auth::user()->hasRole(['owner','admin', 'manager']))
    @include('includes.v2.missed_jobs.missed_job_table', [
        'job' => $job,
        'datatableSource' => route('admin.v2.jobs.missed_jobs.index', $job->id)
    ])

@endif --}}


@if(Auth::user()->hasRole(['owner','admin', 'manager']))
    @if (Route::currentRouteName() === 'admin.jobs.show' 
        || Route::currentRouteName() === 'admin.clients.entities.jobs.show' 
        || Route::currentRouteName() === 'admin.entities.jobs.show' 
        || Route::currentRouteName() === 'admin.rounds.jobs.show')
        <history-index history-link="{{route('admin.v2.jobs.histories.index', ['job' => $job])}}"></history-index>
    @endif
@endif

@endsection

@section('modals')

    @if(Auth::user()->hasRole(['owner','admin', 'manager']))

        @include('includes.modals.confirmationModal', [
            'modalHeader'       => 'Modify Start Date',
            'modalId'           => 'modify-modal',
            'confirmationText'  => 'Are you sure you want to delete the selected job?',
            'methodField'       => method_field('DELETE'),
            'submit'            => 'Delete',
            'btnClass'          => 'btn-danger'
        ])

        @include('includes.modals.confirmationModal', [
            'modalHeader'       => 'Remove Rule',
            'modalId'           => 'remove-rule-modal',
            'confirmationText'  => 'Are you sure you want to remove the selected rule?',
            'methodField'       => method_field('DELETE'),
            'submit'            => 'Delete',
            'btnClass'          => 'btn-warning'
        ])

        @if (Route::currentRouteName() === 'admin.jobs.show')

            @include('includes.modals.addHistoryNotes', [
                'formAction'        => route('admin.jobs.notes.store', $job),
                'modalHeader'       => 'Add History Notes',
                'modalId'           => 'add-history-modal',
                'methodField'       => method_field('POST'),
                'submit'            => 'Add',
                'btnClass'          => 'btn-primary'
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.show')

            @include('includes.modals.addHistoryNotes', [
                'formAction'        => route('admin.rounds.jobs.notes.store', ['round' => $round, 'job' => $job]),
                'modalHeader'       => 'Add History Notes',
                'modalId'           => 'add-history-modal',
                'methodField'       => method_field('POST'),
                'submit'            => 'Add',
                'btnClass'          => 'btn-primary'
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.show')

            @include('includes.modals.addHistoryNotes', [
                'formAction'        => route('admin.entities.jobs.notes.store', ['entity' => $entity, 'job' => $job]),
                'modalHeader'       => 'Add History Notes',
                'modalId'           => 'add-history-modal',
                'methodField'       => method_field('POST'),
                'submit'            => 'Add',
                'btnClass'          => 'btn-primary'
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.show')

            @include('includes.modals.addHistoryNotes', [
                'formAction'        => route('admin.clients.entities.jobs.notes.store', ['client' => $client, 'entity' => $entity, 'job' => $job]),
                'modalHeader'       => 'Add History Notes',
                'modalId'           => 'add-history-modal',
                'methodField'       => method_field('POST'),
                'submit'            => 'Add',
                'btnClass'          => 'btn-primary'
            ])

        @endif

    @endif

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Note Delete',
        'modalId'           => 'delete-note-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected history note?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

@endsection

@section('scripts')
@endsection
