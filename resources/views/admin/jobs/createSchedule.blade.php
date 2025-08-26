@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.rules')

    {!! Breadcrumbs::render('admin.jobs.rules', $job) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.rules')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.rules', $client, $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.rules')

    {!! Breadcrumbs::render('admin.entities.jobs.rules', $entity, $job) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.rules')

    {!! Breadcrumbs::render('admin.rounds.jobs.rules', $round, $job) !!}

@endif


<div class="panel panel-default">
    <div class="panel-heading">Attach Rule</div>
    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.rules')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.jobs.attach', ['job' => $job->id]),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Add Rule',
                'cancelRoute'  => route('admin.jobs.show', ['job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.rules')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.clients.entities.jobs.attach', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Add Rule',
                'cancelRoute'  => route('admin.clients.entities.jobs.show', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.rules')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.entities.jobs.attach', ['entity' => $entity->id, 'job' => $job->id]),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Add Rule',
                'cancelRoute'  => route('admin.entities.jobs.show', ['entity' => $entity->id, 'job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.rules')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.rounds.jobs.attach', ['round' => $round->id, 'job' => $job->id]),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Add Rule',
                'cancelRoute'  => route('admin.rounds.jobs.show', ['round' => $round->id, 'job' => $job->id]),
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
