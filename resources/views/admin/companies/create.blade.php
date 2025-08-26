@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.companies.create', $organisation) !!}

<div class="panel panel-default">
    <div class="panel-heading">Create Company</div>

    <div class="panel-body">
        @include('includes.forms.companyForm', [
            'formAction'   => route('admin.companies.store', $organisation->id),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create Company',
            'cancelRoute'  => route('admin.organisations.show', $organisation->id),
            'cancelButton' => 'Cancel',
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
