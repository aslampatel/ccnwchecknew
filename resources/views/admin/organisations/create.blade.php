@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.create') !!}

<div class="panel panel-default">
    <div class="panel-heading">Create Organisation</div>

    <div class="panel-body">
        @include('includes.forms.organisationForm', [
            'formAction'   => route('admin.organisations.store'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create Organisation',
            'cancelRoute'  => route('admin.organisations.index'),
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
