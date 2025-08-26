@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.files', $vendor) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Vendor Files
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
            'parameters' => ['vendor' => $vendor],
            'deleteAttachmentRouteName' => 'admin.vendors.upload.destroy'
        ])

    </div>
</div>
@endsection

@section('modals')

    @include('includes.modals.uploadsModal', [
        'formAction' => route('admin.vendors.upload', $vendor),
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
