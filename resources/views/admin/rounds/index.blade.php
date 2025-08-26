@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rounds.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Rounds
            </div>
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Round::class)
                    <a href="{{ route('admin.rounds.create') }}" class="btn btn-primary">Add Round</a>
                @endcan
                {{-- <a href="{{ route('admin.rounds.map') }}" class="btn btn-default">View Map</a> --}}
            </div>
            @endif

        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.rounds.roundsTable')
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Round',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected round?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Deactive Round',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected round?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Round',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected round?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Pause Round',
        'modalId'           => 'pause-modal',
        'confirmationText'  => 'Are you sure you want to pause the selected round?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Pause',
        'btnClass'          => 'btn-primary'
    ])

    @if (Auth::user()->hasRole(['vendor']))
        @include('includes.modals.subcontractorsModal', [
            'methodField' => method_field('PATCH'),
            'submit'      => 'Assign',
            'disabled'    => false,
        ])
    @endif
@endsection

@section('scripts')
@endsection
