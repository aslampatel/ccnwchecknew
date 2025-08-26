@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.monthends.index') !!}


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-6">
                Month & Process
            </div>

        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
            <div class="col-sm-4">
                <a data-toggle="modal" data-target="#send-invoice-email-modal" style="cursor:pointer;" class="btn btn-primary">Send client invoice via email</a>
            </div>
            <div class="col-sm-4">
                <a data-toggle="modal" data-target="#send-invoice-to-xero-modal" style="cursor:pointer;" class="btn btn-primary">Send client invoice to xero</a>
            </div>

            <div class="col-sm-4">
                <a data-toggle="modal" data-target="#send-invoice-vendor-modal" style="cursor:pointer;" class="btn btn-primary">Send vendor draft bill to Xero</a>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationProcessModal', [
        'modalHeader'       => 'Send Invoice Email',
        'modalId'           => 'send-invoice-email-modal',
        'confirmationText'  => 'Are you sure you want to start this Process?',
        'methodField'       => method_field('POST'),
        'submit'            => 'Start Process',
        'btnClass'          => 'btn-success',
        'processType'       => 'send_email'
    ])

    @include('includes.modals.confirmationProcessModal', [
        'modalHeader'       => 'Send Invoice To Xero',
        'modalId'           => 'send-invoice-to-xero-modal',
        'confirmationText'  => 'Are you sure you want to start this Process?',
        'methodField'       => method_field('POST'),
        'submit'            => 'Start Process',
        'btnClass'          => 'btn-success',
        'processType'       => 'send_invoice_to_xero'
    ])

    @include('includes.modals.confirmationProcessModal', [
        'modalHeader'       => 'Send Vendor Invoice To Xero',
        'modalId'           => 'send-invoice-vendor-modal',
        'confirmationText'  => 'Are you sure you want to start this Process?',
        'methodField'       => method_field('POST'),
        'submit'            => 'Start Process',
        'btnClass'          => 'btn-success',
        'processType'       => 'send_vendor_to_xero'
    ])
@endsection
@section('scripts')
<script>
    function sendInvoiceEmail(command_type) {
        alert(command_type)
        const event = new CustomEvent('send-invoice-email-modal');
        window.dispatchEvent(event);
    }

 
</script>
@endsection
