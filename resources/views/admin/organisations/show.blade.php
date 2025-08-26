@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.show', $organisation) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">

            <div class="col-sm-8">
                View Organisation
            </div>

            <div class="col-sm-4 text-right">

                <a href="{{ route('admin.organisations.files', $organisation) }}" class="btn btn-primary">
                    <span class="glyphicon glyphicon-file"></span> Files
                </a>

                @if ($editable)
                    <a href="{{ route('admin.organisations.edit', $organisation->id) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-pencil"></span> Edit
                    </a>
                @endif

            </div>
        </div>
    </div>

    <div class="panel-body">
        @include('includes.forms.organisationForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.organisations.index'),
            'cancelButton' => 'Back',
            'disabled'     => true
        ])
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Companies
            </div>
            <div class="col-sm-4 text-right">
                
             @if ($editable)
            <div class="row capt-table-btn-row">
                <div class="col-md-12 text-right">
                    <a href="{{ route('admin.companies.create', $organisation->id) }}" class="btn btn-primary">Add Company</a>
                </div>
            </div>
            @endif

            </div>
        </div>
    </div><!-- end panel heading -->

    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.companies.companiesTable')
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">Edit Regional Review Questions</div>
    <div class="panel-body">
        @include('includes.forms.questionForm', [
            'formAction'   => url('settings/questions'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Save Questions',
            'cancelButton' => 'Cancel',
            'cancelRoute' => url('settings/questions'),
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Company Activation',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected company?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Company Deactivation',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected company?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Company Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected company?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])
@endsection

@section('scripts')
@endsection
