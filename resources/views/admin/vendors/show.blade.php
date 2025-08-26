@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.show', $vendor) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">

            <div class="col-sm-8">
                View Vendor
            </div>

            <div class="col-sm-4 text-right">

                <a href="{{ route('admin.vendors.files', $vendor) }}" class="btn btn-primary">
                    <span class="glyphicon glyphicon-file"></span> Files
                </a>

                @can('modify', App\Models\Vendor::class)
                    <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-pencil"></span> Edit
                    </a>
                @endcan

            </div>

        </div>
    </div>
    <div class="panel-body">
        @include('includes.forms.vendorForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.vendors.index'),
            'cancelButton' => 'Back',
            'disabled'     => true
        ])
    </div>
</div>

{{-- <div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Invoices
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.vendors.invoiceTable')
            </div>
        </div>
    </div>
</div> --}}

@if(!auth()->user()->hasRole(['owner', 'admin', 'manager']))
<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Subcontractors
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.subcontractors.subcontractorsTable', [
                    'actionDisabled' => true
                ])
            </div>
        </div>
    </div>
</div>
@endif

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Rounds
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.vendors.roundsTable')
            </div>
        </div>
    </div>
</div>

<history-index history-link="{{route('admin.v2.vendors.histories.index', ['vendor' => $vendor])}}"></history-index>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Charge Rates
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <charge-rate-index :initial_vendor="{{json_encode($vendor)}}" style="margin-top:10px;"></charge-rate-index>
            </div>
        </div>
    </div>
</div>


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Subcontractors
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                <subcontractor-index :vendor="{{json_encode($vendor)}}" :company="{{json_encode($vendor->company)}}" style="margin-top:10px;"></subcontractor-index>
            </div>
        </div>
    </div>
</div>


@endsection

@section('modals')

    @include('includes.modals.addHistoryNotes', [
        'formAction'        => route('admin.vendors.notes.store', $vendor),
        'modalHeader'       => 'Add History Notes',
        'modalId'           => 'add-history-modal',
        'methodField'       => method_field('POST'),
        'submit'            => 'Add',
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


<script>
    function openVendor(id){
        let event = new CustomEvent('open-create-vendor', {
            detail: {
                user_id : id
            }
        });
        dispatchEvent(event);
    }
</script>
@section('scripts')
@endsection
