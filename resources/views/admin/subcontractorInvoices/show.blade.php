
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
                Invoice {{ $subInvoice->invoice_slug }}
            </div>
            <div class="col-sm-4 text-right">
                @if (Auth::user()->hasRole('vendor'))
                    @if($subInvoice->status == 'unpaid')
                        <a href="{{ url('sub_invoices/'.$subInvoice->id.'/paid') }}" class="btn btn-primary">Pay Invoice</a>
                    @else
                        <a href="{{ url('sub_invoices/'.$subInvoice->id.'/paid') }}" class="btn btn-primary">Unpay Invoice</a>
                    @endif
                @else
                    <a href="mailto:{{ $subInvoice->vendor->user->email }}" class="btn btn-primary">Email Vendor</a>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="invoice-status @if($subInvoice->status == 'unpaid')invoice-unpaid @endif ">Status: <span>{{ $subInvoice->status }}</span></h4>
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
                            <input id="total_value" type="text" name="" value="{{ $subInvoice->invoice_slug }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Created Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $subInvoice->created_date }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Currency</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $subInvoice->currency }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Due Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $subInvoice->due_date }}" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Total Payment</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" value="${{ $subInvoice->totalAmount() }}" class="form-control" readonly>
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
                Job / Records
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
                            @forelse($subInvoice->subcontractorInvoiceJobRecords as $subInvoiceJobRecord)
                            <tr>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">{{ $subInvoiceJobRecord->job->id . ' - ' . $subInvoiceJobRecord->job->address->suburb }}</a></td>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">{{ $subInvoiceJobRecord->job->created_at }}</a></td>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">{{ $subInvoiceJobRecord->job->notes }}</a></td>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">${{  number_format($subInvoiceJobRecord->subtotal, 2, '.', '') }}</a></td>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">${{  number_format($subInvoiceJobRecord->tax, 2, '.', '') }}</a></td>
                                <td><a href="{{ url('jobs/'.$subInvoiceJobRecord->job->id) }}">${{  number_format($subInvoiceJobRecord->total, 2, '.', '') }}</a></td>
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