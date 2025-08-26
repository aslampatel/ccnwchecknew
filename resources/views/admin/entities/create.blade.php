@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() == 'admin.entities.create')
    {!! Breadcrumbs::render('admin.entities.create') !!}
@elseif (Route::currentRouteName() == 'admin.clients.entities.create')
    {!! Breadcrumbs::render('admin.clients.entities.create', $client) !!}
@endif

<div class="panel panel-default">
    <div class="panel-heading">Create Entity</div>

    <div class="panel-body">
        @if (Route::currentRouteName() == 'admin.entities.create')

            @include('includes.forms.entityForm', [
                'formAction'   => route('admin.entities.store'),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Entity',
                'cancelRoute'  => route('admin.entities.index'),
                'cancelButton' => 'Cancel',
                'disabled'     => false,
            ])

        @elseif (Route::currentRouteName() == 'admin.clients.entities.create')

            @include('includes.forms.entityForm', [
                'formAction'   => route('admin.clients.entities.store', $client->id),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Entity',
                'cancelRoute'  => route('admin.clients.show', $client->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false,
            ])

        @endif
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
