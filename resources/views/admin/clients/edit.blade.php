@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.clients.edit', $client) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Client</div>

    <div class="panel-body">
        @include('includes.forms.clientForm', [
            'formAction'   => route('admin.clients.update', $client->id),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Client',
            'submitButtonPrimary' => 'Edit Client',
            'submitButtonSecondary' => 'Edit Client &amp; Entity',
            'cancelRoute'  => route('admin.clients.show', $client->id),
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
