@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.users.show', $organisation, $user) !!}

<div class="panel panel-default">
    <div class="panel-heading">View User
        @if ($editable)
        <a href="{{ route('admin.organisations.users.edit', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}" class="btn btn-primary btn-xs pull-right">
            <span class="glyphicon glyphicon-pencil"></span> Edit
        </a>
       @endif
    </div>

    <div class="panel-body">
        @include('includes.forms.userForm', [
            'formAction'   => route('admin.organisations.users.update', ['organisationId' => $organisation->id, 'userId' => $user->id]),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update User',
            'cancelRoute'  => route('admin.organisations.users.index', $organisation->id),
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
