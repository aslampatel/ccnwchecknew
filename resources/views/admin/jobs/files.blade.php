@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.files')

    {!! Breadcrumbs::render('admin.jobs.files', $job) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.files')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.files', $client, $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.files')

    {!! Breadcrumbs::render('admin.entities.jobs.files', $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.files')

    {!! Breadcrumbs::render('admin.rounds.jobs.files', $round, $job) !!}

@endif


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Job Files
            </div>
            <div class="col-sm-4 text-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#uploads-modal">
                    <span class="glyphicon glyphicon-upload"></span> Upload
                </button>
            </div>
        </div>
    </div>

    <div class="panel-body">

        @if (Route::currentRouteName() === 'admin.jobs.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['job' => $job],
                'deleteAttachmentRouteName' => 'admin.jobs.upload.destroy'
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['client' => $client, 'entity' => $entity, 'job' => $job],
                'deleteAttachmentRouteName' => 'admin.clients.entities.jobs.upload.destroy'
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['entity' => $entity, 'job' => $job],
                'deleteAttachmentRouteName' => 'admin.entities.jobs.upload.destroy'
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['round' => $round, 'job' => $job],
                'deleteAttachmentRouteName' => 'admin.rounds.jobs.upload.destroy'
            ])

        @endif

    </div>
</div>
@endsection

@section('modals')

    @if (Route::currentRouteName() === 'admin.jobs.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.jobs.upload', $job),
            'methodField' => '',
            'submit' => 'Upload'
        ])

    @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.clients.entities.jobs.upload', [
                'client' => $client,
                'entity' => $entity,
                'job' => $job,
            ]),
            'methodField' => '',
            'submit' => 'Upload'
        ])

    @elseif (Route::currentRouteName() === 'admin.entities.jobs.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.entities.jobs.upload', [
                'entity' => $entity,
                'job' => $job,
            ]),
            'methodField' => '',
            'submit' => 'Upload'
        ])

    @elseif (Route::currentRouteName() === 'admin.rounds.jobs.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.rounds.jobs.upload', [
                'round' => $round,
                'job' => $job,
            ]),
            'methodField' => '',
            'submit' => 'Upload'
        ])

    @endif

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Attachment Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected attachment?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])
@endsection

@section('scripts')
@endsection
