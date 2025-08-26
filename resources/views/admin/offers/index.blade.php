@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Offers
            </div>
            <div class="col-sm-4 text-right">
               @can('modify', App\Models\Offer::class)
                    <a href="{{ route('admin.offers.create') }}" class="btn btn-primary">New Offer</a>
                @endcan
            </div>
            
        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.offers.offersTable', [
                    'parameters' => [],
                    'showRouteName' => 'admin.offers.show',
                    'pauseRouteName' => 'admin.offers.pause',
                    'activateRouteName' => 'admin.offers.activate',
                    'cancelRouteName' => 'admin.offers.cancel',
                    'deleteRouteName' => 'admin.offers.destroy',
                ])
            </div>
        </div>

        
    </div>
</div>
@endsection

@section('modals')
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
@endsection

@section('scripts')
@endsection
