@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.entities.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Client Entities
            </div>
            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Entity::class)
                    <a href="{{ route('admin.entities.create') }}" class="btn btn-primary">Add Entity</a>
                @endcan
            </div>
        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.entities.entitiesTable', [
                    'parameters' => [],
                    'datatableSource' => route('admin.entities.index.data'),
                    'showRouteName' => 'admin.entities.show',
                    'activateRouteName' => 'admin.entities.activate',
                    'deactivateRouteName' => 'admin.entities.deactivate',
                    'deleteRouteName' => 'admin.entities.destroy',
                ])
            </div>
        </div>


    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Entity',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected entity?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Entity',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected entity?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-success'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Deactivate Entity',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected entity?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])
@endsection

@section('scripts')
@endsection
