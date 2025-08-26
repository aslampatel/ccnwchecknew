@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.jobs.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Jobs
            </div>
            <div class="col-sm-4 text-right">
                @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
                    @can('modify', App\Models\Job::class)
                        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary">Add Job</a>
                    @endcan
                @endif
            </div>

        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.jobs.jobsTable', [
                    'parameters'        => [],
                    'datatableSource'   => route('admin.jobs.index.data'),
                    'jobsBaseUrl'       => "/jobs",
                    'showRouteName'     => 'admin.jobs.show',
                    'pauseRouteName'    => 'admin.jobs.pause',
                    'activateRouteName' => 'admin.jobs.activate',
                    'cancelRouteName'   => 'admin.jobs.cancel',
                    'deleteRouteName'   => 'admin.jobs.destroy',
                ])
            </div>
        </div>

    </div>
</div>
@endsection

@section('modals')
    @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))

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
            'btnClass'          => 'btn-warning  cancel-bulk-action',
            'canceled_fields'   => true
        ])

        @include('includes.modals.confirmationModal', [
            'modalHeader'       => 'Activate Job',
            'modalId'           => 'activate-modal',
            'confirmationText'  => 'Are you sure you want to activate the selected job?',
            'methodField'       => method_field('PATCH'),
            'submit'            => 'Activate',
            'btnClass'          => 'btn-primary'
        ])

    @endif
@endsection

@section('scripts')
@endsection
