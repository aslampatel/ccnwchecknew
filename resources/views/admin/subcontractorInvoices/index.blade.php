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
		    <div class="col-sm-8">
		        Subcontractor Payments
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
				                @if (Auth::user()->hasRole('vendor'))
				                <th>Subcontractor</th>
				                @else
				                <th>Vendor</th>
				                @endif
				                <th>Month</th>
				                <th>Status</th>
				                <th>Number of Records</th>
				                <th>Total Amount</th>
				                <th>Actions</th>
				            </tr>
				        </thead>
				        <tbody>
				            @forelse($subInvoices as $subInvoice)
				            <tr>
				                <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">{{ $subInvoice->invoice_slug }}</a></td>
				                @if (Auth::user()->hasRole('vendor'))
				                <td><a href="{{ url('subcontractors/'.$subInvoice->sub_id) }}">{{ $subInvoice->subcontractor->user->full_name() }}</a></td>
				                @else
				                <td>{{ $subInvoice->vendor->user->full_name() }}</td>
				                @endif
				                <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">{{ $subInvoice->month }}</a></td>
				                <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">{{ $subInvoice->status }}</a></td>
				                <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">{{ $subInvoice->no_records }}</a></td>
				                <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">${{ number_format($subInvoice->total, 2, '.', '') }}</a></td><td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}" class="btn btn-default">View</a></td>
				            </tr>
				            @empty
				                <tr>
				                    <td colspan="11">
				                        You have no Payments yet!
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

