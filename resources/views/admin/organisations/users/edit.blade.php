@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.users.edit', $organisation, $user) !!}

<div class="panel panel-default">
    <div class="panel-heading">Update User</div>

    <div class="panel-body">
        @include('includes.forms.userForm', [
            'formAction'   => route('admin.organisations.users.update', ['organisationId' => $organisation->id, 'userId' => $user->id]),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update User',
            'cancelRoute'  => route('admin.organisations.users.show', ['organisationId' => $organisation->id, 'userId' => $user->id]),
            'cancelButton' => 'Cancel',
            'disabled'     => false
        ])
    </div>
</div>

<div class="panel panel-danger">
    <div class="panel-heading">Danger Zone</div>

    <div class="panel-body">
        @include('includes.forms.deleteResourceForm', [
            'formAction' => route('admin.organisations.users.destroy', ['organisationId' => $organisation->id, 'userId' => $user->id])
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
