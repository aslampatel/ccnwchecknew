<!-- {{ json_encode($vendorInvoice) }} -->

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
                Invoice {{ $vendorInvoice->invoice_slug }}
            </div>
            <div class="col-sm-4 text-right">
                {{-- <a href="{{ url('vendor_invoices/'.$vendorInvoice->id.'/pos') }}" class="btn btn-primary">Proof of Service</a> --}}
                <a href="{{ url('vendor_invoices/'.$vendorInvoice->id.'/print') }}" class="btn btn-primary">Print</a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="invoice-status @if($vendorInvoice->status == 'unpaid')invoice-unpaid @endif ">Status: <span>{{ $vendorInvoice->status }}</span></h4>
            </div>
        </div>
    </div>


    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">

                <!-- start invoice input/form -->
                <form class="" action="" method="post">

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Invoice Number</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $vendorInvoice->invoice_slug }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $vendorInvoice->created_date }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Currency</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $vendorInvoice->currency }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Due Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $vendorInvoice->due_date }}" class="form-control">
                        </div>
                    </div>

                </form><!-- end invoice input/form -->
            </div>
        </div>
    </div>
</div>


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Jobs
            </div>
        </div>
    </div>


    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
            	<!-- start includable table -->
            	<div class=""><!-- table-responsive -->
				    <table class="table">
				        <thead class="capt-table-head">
				            <tr>
				                <th>Job Number - Location</th>
				                <th>Date</th>
				                <th>Type/Notes</th>
				                <th>exGST</th>
				                <th>GST</th>
				                <th>Price</th>
				            </tr>
				        </thead>
				        <tbody>
                            @forelse($vendorInvoice->vendorInvoiceJobRecords as $vendorInvoiceJobRecord)
                            <tr>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">{{ $vendorInvoiceJobRecord->job->id . ' - ' . $vendorInvoiceJobRecord->job->address->suburb }}</a></td>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">{{ $vendorInvoiceJobRecord->job->created_at }}</a></td>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">{{ $vendorInvoiceJobRecord->job->notes }}</a></td>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">${{  number_format($vendorInvoiceJobRecord->subtotal, 2, '.', '') }}</a></td>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">${{  number_format($vendorInvoiceJobRecord->tax, 2, '.', '') }}</a></td>
                                <td><a href="{{ url('jobs/'.$vendorInvoiceJobRecord->job->id) }}">${{  number_format($vendorInvoiceJobRecord->total, 2, '.', '') }}</a></td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="11">
                                        You have no invoices yet!
                                    </td>
                                </tr>
                            @endforelse
				        </tbody>
				    </table>
				</div>
				<!-- end includable table -->


            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
@endsection