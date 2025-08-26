@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.files', $organisation) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Organisation Files
            </div>
            <div class="col-sm-4 text-right">
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#uploads-modal">
                    <span class="glyphicon glyphicon-upload"></span> Upload
                </button>
            </div>
        </div>
    </div>

    <div class="panel-body">

        @include('includes.tables.attachmentsTable', [
            'parameters' => ['organisation' => $organisation->id],
            'deleteAttachmentRouteName' => 'admin.organisations.upload.destroy'
        ])

    </div>
</div>
@endsection

@section('modals')

    @include('includes.modals.uploadsModal', [
        'formAction' => route('admin.organisations.upload', $organisation->id),
        'methodField' => '',
        'submit' => 'Upload'
    ])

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
