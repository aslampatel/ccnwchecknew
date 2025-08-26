@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.companies.users.show', $organisation, $company, $user) !!}

<div class="panel panel-default">
    <div class="panel-heading">View User
        @if ($company->getOriginal('is_active'))
        <a href="{{ route('admin.companies.users.edit', ['organisationId' => $organisation->id, 'companyId' => $company->id, 'userId' => $user->id]) }}" class="btn btn-primary btn-xs pull-right">
          <span class="glyphicon glyphicon-pencil"></span> Edit
        </a>
        @endif
    </div>

    <div class="panel-body">
        @include('includes.forms.userForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.companies.users.index', ['organisationId' => $organisation->id, 'companyId' => $company->id]),
            'cancelButton' => 'Back',
            'disabled'     => true
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
