@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default">
    <div class="panel-heading">Create User</div>

    <div class="panel-body">
        @include('includes.forms.userForm', [
            'formAction'   => route('admin.companies.users.store', ['organisationId' => $organisation->id, 'companyId' => $company->id]),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create User',
            'cancelRoute'  => route('admin.companies.users.index', ['organisationId' => $organisation->id, 'companyId' => $company->id]),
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
