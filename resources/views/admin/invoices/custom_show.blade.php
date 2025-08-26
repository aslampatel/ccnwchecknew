@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8" style="display:flex; align-items:center; justify-content:start;">
                Invoice {{ $invoice->id }} 
                @if ($invoice->xero_id)
                <p style="margin-bottom:0px; margin-left:10px;color: #4CAF50;font-size:small;">
                    <small>
                        <i class="fas fa-circle" style="margin-right:5px;"></i> 
                        Synced to Xero
                    </small>
                </p>
                @endif
            </div>
            <div class="col-sm-4 text-right" style="display:flex; justify-content:flex-end; align-items:center">
                <div>
                    <a href="{{ url('invoices/'.$invoice->id.'/print') }}" class="btn btn-primary" style="margin-right:10px;">Print</a>
                </div>
                <div>
                    <a href="{{ route('admin.v2.invoices.download.csv', ['invoice' => $invoice]) }}" class="btn btn-primary" style="margin-right:10px;">Download CSV</a>
                </div>
                <div style="margin-right:10px;">
                    <send-invoice-button :initial_invoice="{{json_encode($invoice)}}"></send-invoice-button>
                </div>
                <delete-invoice-button :initial_invoice="{{json_encode($invoice)}}"></delete-invoice-button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4 class="invoice-status @if($invoice->status == 'unpaid')invoice-unpaid @endif ">Status: <span>{{ $invoice->status }}</span></h4>
            </div>
        </div>
    </div>


    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">

                <!-- start invoice input/form -->
                <form class="" action="" method="post">
                    
                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Reference</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $invoice->reference }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $invoice->created_date }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Currency</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $invoice->currency }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Due Date</label>
                        <div class="col-md-9">
                            <input id="total_value" type="text" name="" value="{{ $invoice->due_date }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="name">Client</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $invoice->client->name }}" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="form-group col-md-6">
                        <label class="col-md-3" for="type">Type</label>
                        <div class="col-md-9">
                            <input id="vendor_value" type="text" name="" value="{{ $invoice->type ==1 ? 'Regular Invoice' : 'Credit Note' }}" class="form-control" disabled>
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
				                <th>Completed Date</th>
				                <th>Type/Notes</th>
				                <th>exGST</th>
				                <th>GST</th>
				                <th>Price</th>
				            </tr>
				        </thead>
				        <tbody>
                            @forelse($invoiceJobRecords as $invoiceJobRecord)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($invoiceJobRecord->record->latest_taken_at ?? $invoiceJobRecord->completed_at)->format('Y-m-d') }}</td>
                                <td>{{ $invoiceJobRecord->notes }}</td>
                                <td>${{  number_format($invoiceJobRecord->subtotal, 2, '.', '') }}</td>
                                <td>${{  number_format($invoiceJobRecord->tax, 2, '.', '') }}</td>
                                <td>${{  number_format($invoiceJobRecord->total, 2, '.', '') }}</td>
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
<script>
</script>
@endsection