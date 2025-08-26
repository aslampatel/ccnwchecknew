@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.edit')

    {!! Breadcrumbs::render('admin.jobs.edit', $job) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.edit')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.edit', $client, $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.edit')

    {!! Breadcrumbs::render('admin.entities.jobs.edit', $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.edit')

    {!! Breadcrumbs::render('admin.rounds.jobs.edit', $round, $job) !!}

@endif

<div class="panel panel-default">
    <div class="panel-heading">Update Job</div>

    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.edit')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.jobs.update', $job->id),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Job',
                'cancelRoute'  => route('admin.jobs.show', $job->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.edit')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.clients.entities.jobs.update', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Job',
                'cancelRoute'  => route('admin.clients.entities.show', ['client' => $client->id, 'entity' => $entity->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.edit')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.rounds.jobs.update', ['round' => $round->id, 'job' => $job->id]),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Job',
                'cancelRoute'  => route('admin.rounds.show', $round->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])
        @elseif (Route::currentRouteName() === 'admin.entities.jobs.edit')
            @include('includes.forms.jobForm', [
                'formAction'   => route('admin.entities.jobs.update', ['entity' => $entity->id, 'job' => $job->id]),
                'methodField'  => method_field('PUT'),
                'submitButton' => 'Update Job',
                'cancelRoute'  => route('admin.entities.show', $entity->id),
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
