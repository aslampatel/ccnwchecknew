@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.edit', $organisation) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Organisation</div>

    <div class="panel-body">
        @include('includes.forms.organisationForm', [
            'formAction'   => route('admin.organisations.update', $organisation->id),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update',
            'cancelRoute'  => route('admin.organisations.show', $organisation->id),
            'cancelButton' => 'Cancel',
            'disabled'     => false
        ])
    </div>
</div>

@if (Auth::user()->hasRole('owner'))
    <div class="panel panel-danger">
        <div class="panel-heading">Danger Zone</div>

        <div class="panel-body">
            @include('includes.forms.deleteResourceForm', [
                'formAction' => route('admin.organisations.destroy', $organisation->id)
            ])
        </div>
    </div>
@endif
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
@endsection

@section('scripts')
@endsection
