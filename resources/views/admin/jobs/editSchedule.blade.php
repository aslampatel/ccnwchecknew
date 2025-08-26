@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.rules.edit')

    {!! Breadcrumbs::render('admin.jobs.rules.edit', $job, $rule->pivot->id) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.rules.edit')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.rules.edit', $client, $entity, $job, $rule->pivot->id) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.rules.edit')

    {!! Breadcrumbs::render('admin.entities.jobs.rules.edit', $entity, $job, $rule->pivot->id) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.rules.edit')

    {!! Breadcrumbs::render('admin.rounds.jobs.rules.edit', $round, $job, $rule->pivot->id) !!}

@endif

<div class="panel panel-default">
    <div class="panel-heading">Attach Rule</div>
    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.rules.edit')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.jobs.rules.update', ['job' => $job->id, 'id' => $rule->pivot->id]),
                'methodField'  => method_field('PATCH'),
                'submitButton' => 'Update Rule',
                'cancelRoute'  => route('admin.jobs.show', ['job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.rules.edit')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.clients.entities.jobs.rules.update', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id, 'id' => $rule->pivot->id]),
                'methodField'  => method_field('PATCH'),
                'submitButton' => 'Update Rule',
                'cancelRoute'  => route('admin.clients.entities.jobs.show', ['client' => $client->id, 'entity' => $entity->id, 'job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.rules.edit')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.entities.jobs.rules.update', ['entity' => $entity->id, 'job' => $job->id, 'id' => $rule->pivot->id]),
                'methodField'  => method_field('PATCH'),
                'submitButton' => 'Update Rule',
                'cancelRoute'  => route('admin.entities.jobs.show', ['entity' => $entity->id, 'job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.rules.edit')

            @include('includes.forms.addRuleForm', [
                'formAction'   => route('admin.rounds.jobs.rules.update', ['round' => $round->id, 'job' => $job->id, 'id' => $rule->pivot->id]),
                'methodField'  => method_field('PATCH'),
                'submitButton' => 'Update Rule',
                'cancelRoute'  => route('admin.rounds.jobs.show', ['round' => $round->id, 'job' => $job->id]),
                'cancelButton' => 'Cancel',
                'disabled'     => true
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
