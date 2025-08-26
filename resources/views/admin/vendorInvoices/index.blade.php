@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default">
    <div class="panel-heading">
		<div class="row">
		    <div class="col-sm-12 col-md-3">
		        Invoicing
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
				                <th>Id</th>
				                <th>Month</th>
				                <th>Status</th>
				                <th>Number of Jobs</th>
				                <th>Number of Records</th>
				                <th>Total Amount</th>
				            </tr>
				        </thead>
				        <tbody>
				            @forelse($vendorInvoices as $vendorInvoice)
				            <tr>
				                <td><a href="{{ url('vendor_invoices/'.$vendorInvoice->id) }}">{{ $vendorInvoice->invoice_slug }}</a></td>
				                <td><a href="#0">{{ $vendorInvoice->month }}</a></td>
				                <td><a href="#0">{{ $vendorInvoice->status }}</a></td>
				                <td><a href="#0">{{ $vendorInvoice->no_jobs }}</a></td>
				                <td><a href="#0">{{ $vendorInvoice->no_records }}</a></td>
				                <td><a href="#0">${{ number_format($vendorInvoice->total, 2, '.', '') }}</a></td>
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

@section('modals')
@endsection

@section('scripts')
<script src="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
@endsection

