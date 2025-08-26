@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() == 'admin.entities.edit')
    {!! Breadcrumbs::render('admin.entities.edit', $entity) !!}
@elseif (Route::currentRouteName() == 'admin.clients.entities.edit')
    {!! Breadcrumbs::render('admin.clients.entities.edit', $client, $entity) !!}
@endif

<div class="panel panel-default">
    <div class="panel-heading">Update Entity</div>

    <div class="panel-body">
        @if (Route::currentRouteName() == 'admin.entities.edit')

            @include('includes.forms.entityForm', [
                'formAction'   => route('admin.entities.update', $entity->id),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Entity',
                'cancelRoute'  => route('admin.entities.show', $entity->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() == 'admin.clients.entities.edit')

            @include('includes.forms.entityForm', [
                'formAction'   => route('admin.clients.entities.update', ['clientId' => $client->id, 'entityId' => $entity->id]),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Entity',
                'cancelRoute'  => route('admin.clients.entities.show', ['clientId' => $client->id, 'entityId' => $entity->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @endif
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
