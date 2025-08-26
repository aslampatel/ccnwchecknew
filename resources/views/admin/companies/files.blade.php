@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.companies.files', $organisation, $company) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Company Files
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
            'parameters' => ['organisation' => $organisation, 'company' => $company],
            'deleteAttachmentRouteName' => 'admin.companies.upload.destroy'
        ])

    </div>
</div>
@endsection

@section('modals')

    @include('includes.modals.uploadsModal', [
        'formAction' => route('admin.companies.upload', ['organisation' => $organisation, 'company' => $company]),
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
