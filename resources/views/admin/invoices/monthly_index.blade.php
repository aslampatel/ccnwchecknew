<!-- below uses "users/index-blade-php" -->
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
			<div class="col-sm-12 col-md-2">
				Invoicing
			</div>
		</div>
	</div>


    <div class="panel-body">
		<invoice-index 
			month-date="{{request('month_date')}}"
			void-filter="{{request('status', 'all')}}"
		></invoice-index>	
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
<script>
	let invoiceItem = [];
	function addInvoiceItem(itemId) {
		const index = invoiceItem.findIndex(item => item == itemId);
		if (index >= 0){
			invoiceItem.splice(index, 1);
		} else {
			invoiceItem.push(itemId);
		}
		var event = new CustomEvent("bulk-send-checkbox", {
			detail: {
				invoice_ids : invoiceItem
			}
		});
		document.dispatchEvent(event);
	}
</script>
@endsection