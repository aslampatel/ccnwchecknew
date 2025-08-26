@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rounds.show', $round) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-8">
                View Round
            </div>
            <div class="col-sm-4 text-right">
                @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))

                    <a href="{{ route('admin.rounds.files', $round) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-file"></span> Files
                    </a>

                    @can('modify', App\Models\Round::class)
                        <a href="{{ route('admin.rounds.edit', $round->id) }}" class="btn btn-primary">
                            <span class="glyphicon glyphicon-pencil"></span> Edit Round
                        </a>
                    @endcan
                @endif
                @if (Auth::user()->hasRole(['vendor']))
                    <button data-toggle="modal" data-target="#assignSubContractorModal" class="btn btn-primary">
                        <span class="glyphicon glyphicon-pencil"></span> Assign Subcontractor
                    </button>                
                @endif
            </div>
        </div>


    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.forms.roundForm', [
                    'formAction'   => '',
                    'methodField'  => '',
                    'submitButton' => '',
                    'cancelRoute'  => route('admin.rounds.index'),
                    'cancelButton' => 'Back',
                    'disabled'     => true
                ])
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
    <div class="row">
        <div class="col-md-6">
            Jobs
        </div>
        <div class="col-md-6 text-right">
            {{-- <a href="{{ route('admin.rounds.forecast', $round->id) }}" class="btn btn-info">
                <span class="glyphicon glyphicon-pencil"></span> View Forecast
            </a> --}}
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
                @can('modify', App\Models\Round::class)
                    <a href="{{ route('admin.rounds.jobs.create', $round->id) }}" class="btn btn-primary">Add Job</a>
                @endcan
            @endif
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.jobs.jobsTable', [
                    'parameters'        => ['roundId' => $round->id],
                    'datatableSource'   => route('admin.rounds.show.jobs', $round->id),
                    'jobsBaseUrl'       =>"/rounds/".$round->id."/jobs",
                    'showRouteName'     => 'admin.rounds.jobs.show',
                    'pauseRouteName'    => 'admin.rounds.jobs.pause',
                    'activateRouteName' => 'admin.rounds.jobs.activate',
                    'cancelRouteName'   => 'admin.rounds.jobs.cancel',
                    'deleteRouteName'   => 'admin.rounds.jobs.destroy',
                ])
            </div>
        </div>
    </div>
</div>

@if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-md-6">
                Offers
            </div>
            <div class="col-md-6 text-right">
                @can('modify', App\Models\Round::class)

                    <a href="{{ route('admin.rounds.offers.create', $round->id) }}" class="btn btn-primary">Make Offers</a>

                @endcan
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.offers.offersTable', [
                    'parameters' => ['round' => $round->id],
                    'assignRouteName' => 'admin.rounds.offers.assign',
                    'deleteRouteName' => 'admin.rounds.offers.destroy',
                ])
            </div>
        </div>
    </div>
</div>


<history-index history-link="{{route('admin.v2.rounds.histories.index', ['round' => $round])}}"></history-index>
@endif

@endsection

@section('modals')
    @if (Auth::user()->hasRole(['vendor']))
        @include('includes.modals.assignSubContractorModal', [
        'methodField'       => method_field('patch'),
    ])
    @endif 

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Offer',
        'modalId'           => 'delete-offer-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected offer?',
        'methodField'       => method_field('delete'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Assign Offer',
        'modalId'           => 'assign-offer-modal',
        'confirmationText'  => 'Are you sure you want to assign the selected offer to the user?',
        'methodField'       => method_field('patch'),
        'submit'            => 'Assign',
        'btnClass'          => 'btn-success'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Job',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected job?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Pause Jobs',
        'modalId'           => 'pause-bulk-modal',
        'confirmationText'  => 'Are you sure you want to pause the selected jobs?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Pause',
        'btnClass'          => 'btn-warning pause-bulk-action',
        'pause_fields'     => true
   ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Pause Job',
        'modalId'           => 'pause-modal',
        'confirmationText'  => 'Are you sure you want to pause the selected job?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Pause',
        'btnClass'          => 'btn-warning',
        'pause_fields'     => true
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Cancel Job',
        'modalId'           => 'cancel-modal',
        'confirmationText'  => 'Are you sure you want to cancel the selected job?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Cancel',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Job',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected job?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Note Delete',
        'modalId'           => 'delete-note-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected history note?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.addHistoryNotes', [
        'formAction'        => route('admin.rounds.notes.store', $round),
        'modalHeader'       => 'Add History Notes',
        'modalId'           => 'add-history-modal',
        'methodField'       => method_field('POST'),
        'submit'            => 'Add',
        'btnClass'          => 'btn-primary'
    ])
@endsection

@section('scripts')
@endsection
