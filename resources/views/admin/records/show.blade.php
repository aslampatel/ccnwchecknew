@extends('layouts.app')

@section('styles') 
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

@if (Route::currentRouteName() === 'admin.jobs.records.show')

    {!! Breadcrumbs::render('admin.jobs.records.show', $job, $record) !!}

@elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')

    {!! Breadcrumbs::render('admin.clients.entities.jobs.records.show', $client, $entity, $job, $record) !!}

@elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')

    {!! Breadcrumbs::render('admin.entities.jobs.records.show', $entity, $job, $record) !!}

@elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')

    {!! Breadcrumbs::render('admin.rounds.jobs.records.show', $round, $job, $record) !!}

@endif

<div class="panel panel-default">
    <div class="panel-heading">View Job Record</div>

    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.jobs.records.show')

            @include('includes.forms.recordForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.jobs.show', $job),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')

            @include('includes.forms.recordForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.clients.entities.jobs.show', ['client' => $client, 'entity' => $entity, 'job' => $job]),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')

            @include('includes.forms.recordForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.entities.jobs.show', ['entity' => $entity, 'job' => $job]),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')

            @include('includes.forms.recordForm', [
                'formAction'   => '',
                'methodField'  => '',
                'submitButton' => '',
                'cancelRoute'  => route('admin.rounds.jobs.show', ['round' => $round, 'job' => $job]),
                'cancelButton' => 'Back',
                'disabled'     => true
            ])

        @endif
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">Proof of Service

        @if (Route::currentRouteName() === 'admin.jobs.records.show')

        @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')

        @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')

        @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')

        @endif

    </div>

    <div class="panel-body">
        <div class="col-md-12">

            @if (Route::currentRouteName() === 'admin.jobs.records.show')

                @include('includes.other.proofOfService')

            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')

                @include('includes.other.proofOfService')

            @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')

                @include('includes.other.proofOfService')

            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')

                @include('includes.other.proofOfService')

            @endif
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">Service Data</div>
    <div class="panel-body">
        <div class="col-md-12">

            @if (Route::currentRouteName() === 'admin.jobs.records.show')

                @include('includes.other.serviceData')

            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')

                @include('includes.other.serviceData')

            @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')

                @include('includes.other.serviceData')

            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')

                @include('includes.other.serviceData')

            @endif
        </div>
    </div>
</div>

@if (Auth::user()->hasRole(['admin', 'manager','owner']))
<div class="panel panel-default">
    <div class="panel-heading">Change Record Data</div>
    <div class="panel-body">
        <div class="col-md-12">
            @if (Route::currentRouteName() === 'admin.jobs.records.show')
                @include('includes.other.changerecordData')
            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')
                @include('includes.other.changerecordData')
            @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')
                @include('includes.other.changerecordData')
            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')
                @include('includes.other.changerecordData')
            @endif
        </div>
    </div>
</div>
@endif
@if (Auth::user()->hasRole(['admin', 'manager','owner']))
<div class="panel panel-default">
    <div class="panel-heading">Change Vendor</div>
    <div class="panel-body">
        <div class="col-md-12">
            @if (Route::currentRouteName() === 'admin.jobs.records.show')
                @include('includes.other.changeVendorData')
            @elseif (Route::currentRouteName() === 'admin.rounds.jobs.records.show')
                @include('includes.other.changeVendorData')
            @elseif (Route::currentRouteName() === 'admin.entities.jobs.records.show')
                @include('includes.other.changeVendorData')
            @elseif (Route::currentRouteName() === 'admin.clients.entities.jobs.records.show')
                @include('includes.other.changeVendorData')
            @endif
        </div>
    </div>
</div>
@endif

@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Modify Start Date',
        'modalId'           => 'modify-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected job?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Remove Rule',
        'modalId'           => 'remove-rule-modal',
        'confirmationText'  => 'Are you sure you want to remove the selected rule?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-warning'
    ])

@endsection

@section('scripts')
@endsection
