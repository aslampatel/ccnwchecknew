@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.index') !!}


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Vendors
            </div>
            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Vendor::class)
                    <a href="{{ route('admin.v2.companies.vendor_queues.index', ['company'=> auth()->user()->companyChoice->company_id]) }}" class="btn btn-primary">Update Vendor Jobs</a>
                    <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary">Add Vendor</a>
                @endcan
            </div>

        </div>
    </div>
    <div class="panel-body">
        <div class="row">

            <div class="col-md-12">
                @include('includes.tables.vendors.vendorsTable')
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Vendor',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected vendor?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Deactive Vendor',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected vendor?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Vendor',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected vendor?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])
@endsection

@section('scripts')
@endsection
