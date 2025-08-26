@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Organisation
            </div>
            <div class="col-sm-4 text-right">
                @if ($isOwner)
                    @if (!$activeOrganisation)
                        <a href="{{ route('admin.organisations.create') }}" class="btn btn-primary">Add Organisation</a>
                    @endif
                @endif
            </div>
        </div>
    </div>
    <div class="panel-body">
        <!-- Only the owner can create a new organisation -->
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.organisations.organisationsTable')
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Organisation Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected organisation?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Organisation Deactivation',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected organisation?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Organisation Activation',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected organisation?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])
@endsection

@section('scripts')
@endsection
