@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() == 'admin.entities.files')

    {!! Breadcrumbs::render('admin.entities.files', $entity) !!}

@elseif (Route::currentRouteName() == 'admin.clients.entities.files')

    {!! Breadcrumbs::render('admin.clients.entities.files', $client, $entity) !!}

@endif


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Client Entity Files
            </div>
            <div class="col-sm-4 text-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#uploads-modal">
                    <span class="glyphicon glyphicon-upload"></span> Upload
                </button>
            </div>
        </div>
    </div>

    <div class="panel-body">
        @if (Route::currentRouteName() == 'admin.entities.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['entity' => $entity],
                'deleteAttachmentRouteName' => 'admin.entities.upload.destroy'
            ])

        @elseif (Route::currentRouteName() == 'admin.clients.entities.files')

            @include('includes.tables.attachmentsTable', [
                'parameters' => ['client' => $client, 'entity' => $entity],
                'deleteAttachmentRouteName' => 'admin.clients.entities.upload.destroy'
            ])

        @endif


    </div>
</div>
@endsection

@section('modals')
    @if (Route::currentRouteName() == 'admin.entities.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.entities.upload', $entity),
            'methodField' => '',
            'submit' => 'Upload'
        ])

    @elseif (Route::currentRouteName() == 'admin.clients.entities.files')

        @include('includes.modals.uploadsModal', [
            'formAction' => route('admin.clients.entities.upload', [
                'client' => $client,
                'entity' => $entity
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
