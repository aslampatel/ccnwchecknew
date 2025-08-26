@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.create')

    {!! Breadcrumbs::render('admin.jobs.create') !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.create')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.create', $client, $entity) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.create')

    {!! Breadcrumbs::render('admin.entities.jobs.create', $entity) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.create')

    {!! Breadcrumbs::render('admin.rounds.jobs.create', $round, $entity) !!}

@endif

<div class="panel panel-default">
    <div class="panel-heading">Create Job</div>
    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.create')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.jobs.store'),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Job',
                'cancelRoute'  => route('admin.jobs.index'),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.create')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.clients.entities.jobs.store', ['clientId' => $client->id, 'entityId' => $entity->id]),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Job',
                'cancelRoute'  => route('admin.clients.entities.show', ['clientId' => $client->id, 'entityId' => $entity->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.create')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.entities.jobs.store', $entity->id),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Job',
                'cancelRoute'  => route('admin.entities.show', $entity->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.create')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.rounds.jobs.store', $round->id),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Create Job',
                'cancelRoute'  => route('admin.rounds.show', $round->id),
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
<script src="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
@endsection
