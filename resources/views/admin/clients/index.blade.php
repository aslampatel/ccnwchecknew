@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.clients.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Clients
            </div>
            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Client::class)
                    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">Add Client</a>
                @endcan
            </div>
        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.clients.clientsTable', [
                    'datatableSource' => route('admin.clients.index.data'),
                ])
            </div>
        </div>

    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Client Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected client?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Client Deactivation',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected client?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Client Activation',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected client?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])
@endsection

@section('scripts')
@endsection
