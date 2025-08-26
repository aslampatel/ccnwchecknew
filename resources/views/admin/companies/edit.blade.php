@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.companies.edit', $organisation, $company) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Company</div>

    <div class="panel-body">
        @include('includes.forms.companyForm', [
            'formAction'   => route('admin.companies.update', ['organisationId' => $organisation->id, 'companyId' => $company->id]),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Company',
            'cancelRoute'  => route('admin.companies.show', ['organisationId' => $organisation->id, 'companyId' => $company->id]),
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
