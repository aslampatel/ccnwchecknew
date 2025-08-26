@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.clients.create') !!}

<div class="panel panel-default">
    <div class="panel-heading">Create Client</div>

    <div class="panel-body">
        @include('includes.forms.clientForm', [
            'formAction'   => route('admin.clients.store'),
            'methodField'  => method_field('POST'),
            'submitButtonPrimary' => 'Create Client',
            'submitButtonSecondary' => 'Create Client &amp; Entity',
            'cancelRoute'  => route('admin.clients.index'),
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
