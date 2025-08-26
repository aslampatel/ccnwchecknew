@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.vendor_queues.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
		<div class="row">
		    <div class="col-sm-8">
		        Vendor Queue
		    </div>
				<div class="col-sm-4 text-right">
              <a href="{{ route('admin.v2.companies.vendor_queues.create', ['company' => $company]) }}" class="btn btn-primary">Add Update Vendor Queue</a>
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
				                <th>ID</th>
				                <th>Current Vendor</th>
								<th>New Vendor</th>
								<th>Apply From</th>
								<th></th>	
				            </tr>
				        </thead>
				        <tbody>
				            @forelse($vendorQueues as $vendorQueue)
				            <tr>
								<td>{{ $vendorQueue->id }}</td>
				                <td>{{ !empty($vendorQueue->currentVendor->vendor_name) ? $vendorQueue->currentVendor->vendor_name : ($vendorQueue->currentVendor->user->first_name .' ' . $vendorQueue->currentVendor->user->last_name) }}</td>
								<td>{{ !empty($vendorQueue->newVendor->vendor_name) ? $vendorQueue->newVendor->vendor_name : ($vendorQueue->newVendor->user->first_name .' ' . $vendorQueue->newVendor->user->last_name) }}</td>
								<td>{{ \Carbon\Carbon::parse($vendorQueue->apply_from)->format('d/m/Y') }}</td>
								<td><a class="resource-actions btn btn-danger" data-target="#delete-queue" href="{{ route('admin.v2.companies.vendor_queues.destroy', [
									'company' => $company,
									'id' => $vendorQueue->id]) }}">Delete</a></td>
				            </tr>
				            @empty
				                <tr>
				                    <td colspan="11">
				                        You have no Queue yet!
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
@include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete queue',
        'modalId'           => 'delete-queue',
        'confirmationText'  => 'Are you sure you want to delete this vendor queue?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])
@endsection
