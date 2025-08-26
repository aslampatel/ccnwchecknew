@extends('layouts.app')

@section('styles')
@endsection

@section('content')
    <!-- Success/Error messages -->
    @include('includes.messages')

    {!! Breadcrumbs::render('dashboard') !!}

    <h1>Dashboard</h1>

    <!-- <div> For debugging
    	<canvas id="escalatedStoresReviews" width="400" height="400"></canvas>
    </div> -->

    <div class="row">
		@if(auth()->user()->hasRole(['owner', 'admin', 'manager']))
			<notification source="{{route('admin.v2.dashboard.companies.admin.notifications.index', ['company' => auth()->user()->companyChoice->company_id])}}"></notification>
		@elseif(auth()->user()->hasRole(['vendor']))
			<notification source="{{route('admin.v2.dashboard.companies.vendors.notifications.index', ['company' => auth()->user()->vendor->company_id])}}"></notification>
		@elseif(auth()->user()->hasRole(['subcontractor']))
			<notification source="{{route('admin.v2.dashboard.companies.subcontractors.notifications.index', ['company' => auth()->user()->subcontractor->vendor->company_id])}}"></notification>
		@endif
		

    	<div class="col-md-6 col-sm-6"><!-- Pie Chart -->
    		<div class="panel panel-default capt-info-charts">
				<div class="panel-heading capt-dash-heading">
					<h2 class="dash-panel-heading">MONTH PROGRESS</h2>
					<div class="month-progress-key">
						<span class="reviews-key-circle-dark"></span><p>{{ \Carbon\Carbon::now()->format('F') }} Progress</p>
					</div>
				</div>
				<div class="panel-body">
					{{-- <canvas id="monthProgress" width="250" height="210"></canvas><!-- was height 250 --> --}}
					<pie-chart
						:completed-jobs-count="{{$completedArray}}"
						:records-count="{{$recordArray}}"
						:missed-count="{{$missedCount}}"
					>
					</pie-chart>
				</div>
			</div>
    	</div>

    	{{-- <div class="col-md-5 col-sm-12" style="display:none;">
    		<div class="panel panel-default capt-info-charts">
				<div class="panel-heading capt-dash-heading store-reviews-key">
					<h2 class="dash-panel-heading">ESCALATED STORE REVIEWS</h2>
					<div>
						<span class="reviews-key-circle-dark"></span><p class="first-review-key">2017 store reviews</p>
						<span class="reviews-key-circle-light"></span><p>2016 store reviews</p>
					</div>
				</div>
				<div class="panel-body">
					<canvas id="escalatedStoresReviews" width="400" height="210"></canvas><!-- was height 175 -->
				</div>
			</div>
    	</div> --}}
    </div><!-- end top row -->


    <div class="row">
	@if (auth()->user()->hasRole('vendor'))
		@include('includes.v2.dashboard.monthly-forecast',[
			'vendor' => auth()->user()->vendor
		])
		@include('includes.v2.dashboard.last-invoice-jobs', [
			'jobsBaseUrl' => '/jobs',
			'vendor' => auth()->user()->vendor,
			'datatableSource' => route('admin.v2.dashboard.vendors.previousMonthJobs', ['vendor' => auth()->user()->vendor->id])
		])
		
		{{-- whack --}}
		@include('includes.v2.missed_jobs.missed_job_table', [
			'jobsBaseUrl' => '/jobs',
			'vendor' => auth()->user()->vendor,
			'datatableSource' => route('admin.v2.vendors.missed_jobs.index', ['vendor' => auth()->user()->vendor->id])
		])
	
	@endif

	<div class="col-lg-12">
		<div class="panel panel-default">
			<div class="panel-heading capt-dash-heading">
				<h2 class="dash-panel-heading">RECENTLY COMPLETED JOBS</h2>
			</div>
			<div class="panel-body">
				<div class="col-md-12">

					<!-- below can be cut out for an include file -->
					{{-- <table class="table">
						<thead class="capt-table-head">
							<tr>
								<th>ID</th>
								<th>Name</th>
								<th>Status</th>
								<th>Location</th>
								<th>Type</th>
								<th>Frequency</th>
								@if(!auth()->user()->hasRole(['vendor', 'subcontractor']))
								<th>Price</th>
								@endif
								<th>Completed</th>
							</tr>
						</thead>

						<tbody>
						<!-- start for -->
						@foreach ($completedRecords as $record)
						<tr>
							<td>{{ $record->job->id }}</td>
							<td><a href="{{route('admin.jobs.show', $record->job->id)}}">{{ $record->job->name }}</a></td>
							<td>{{ $record->status }}</td>
							<td>{{ $record->job->address->full_address }}</td>
							<td>{{ $record->job->type }}</td>
							<td>{{ !empty($record->job->activeRule->first()) ? ($record->job->activeRule->first()->interval . ' ' .$record->job->activeRule->first()->freq) : '' }}</td>
							@if(!auth()->user()->hasRole(['vendor', 'subcontractor']))
								<td>{{ $record->price }}</td>
							@endif
							<td><a type="button" class="btn btn-default" href="{{ url('jobs/'.$record->job->id.'/records/'.$record->id) }}">Proof of Service</a></td>
						</tr>

						@endforeach
						<!-- end for -->
						</tbody>
					</table> --}}
					@if(!auth()->user()->hasRole(['vendor', 'subcontractor']))
						<completed-job :company="{{json_encode($company)}}" :user_roles="{{auth()->user()->roles}}">
						</completed-job>
					@else
						<vendor-completed-job :company="{{json_encode($company)}}" :user_roles="{{auth()->user()->roles}}">
						</vendor-completed-job>
					@endif
					<!-- above can be cut out for an include file -->

				</div>
			</div>
		</div>
	</div>

	@if(auth()->user()->hasRole(['owner', 'admin', 'manager']))
	<div class="col-lg-12">
		<div class="panel panel-default">
			<div class="panel-heading capt-dash-heading">
				<h2 class="dash-panel-heading">Safety Table</h2>
			</div>

			<div class="panel-body">
				<div class="col-lg-12">

					<safety-index :company="{{json_encode($company)}}">
					</safety-index>
					<!-- above can be cut out for an include file -->
				</div>
			</div>
		</div>
	</div>
	@endif

	
	@if(auth()->user()->hasRole(['admin', 'manager', 'owner']))
		<problem-record-index :company="{{json_encode($company)}}"></problem-record-index>
	@endif

	@if (isset($quotes))

		<div class="col-lg-6">
    		<div class="panel panel-default">
				<div class="panel-heading capt-dash-heading">
					<h2 class="dash-panel-heading">Quotes</h2>
				</div>
				<div class="panel-body">
					<div class="col-lg-12">

						<table class="table">
							<thead class="capt-table-head">
								<tr>
									<th>Name</th>
									<th>Subject</th>
									<th>Email</th>
									{{-- <th>Processed</th> --}}
									<th>Actions</th>
								
								</tr>
							</thead>
								
							<tbody>
									@foreach($quotes as $quote)
									<tr>
										<td class="safetyRecordName">{{ $quote->name }}</td>
										<td>{{ $quote->subject}}</td>
										<td class="safetyRecordStatus">{{ $quote->email }}</td>
										{{-- <td class="safetyRecordComment">{{ $quote->is_processed }}</td> --}}
									<td><a class="btn btn-default btn-sm" type="button" aria-expanded="false" href="{{ url('quotes/'.$quote->id) }}" >Read More</a></td>
									</tr>
									@endforeach
							</tbody>
						</table>

					</div>
				</div>
			</div>
    	</div>
	@endif
	
	@if (isset($complaints))

        <div class="col-lg-6">
    		<div class="panel panel-default">
				<div class="panel-heading capt-dash-heading">
					<h2 class="dash-panel-heading">Complaints</h2>
				</div>
				<div class="panel-body">
					<div class="col-lg-12">

						<table class="table">
							<thead class="capt-table-head">
								<tr>
									<th>Job</th>
									<th>Status</th>
									<th>Due Date</th>
									{{-- <th>Processed</th> --}}
									<th>Actions</th>
								
								</tr>
							</thead>
								
							<tbody>
								@foreach($complaints as $complaint)
									<tr>
										<td class="safetyRecordName">{{ $complaint->job->name }}</td>
										<td>{{ $complaint->complaint_status}}</td>
										<td class="safetyRecordStatus">{{ $complaint->due_date }}</td>
										{{-- <td class="safetyRecordComment">{{ $quote->is_processed }}</td> --}}
									<td><a class="btn btn-default btn-sm" type="button" aria-expanded="false" href="{{ url('jobs/'.$complaint->job->id) }}" >View Job</a></td>
									</tr>
								@endforeach
							</tbody>
						</table>

					</div>
				</div>
			</div>
    	</div>
	@endif  
		      
	@if (isset($reviews))

        <div class="col-lg-6">
    		<div class="panel panel-default">
				<div class="panel-heading capt-dash-heading">
					<h2 class="dash-panel-heading">Subpar Reviews</h2>
				</div>
				<div class="panel-body">
					<div class="col-lg-12">

						<table class="table">
							<thead class="capt-table-head">
								<tr>
									<th>Job</th>
									<th>Star Score</th>
									<th>Comment</th>
									{{-- <th>Processed</th> --}}
									<th>Actions</th>
								
								</tr>
							</thead>
								
							<tbody>
									@foreach($reviews as $review)
									<tr>
										<td class="safetyRecordName">{{ $review->record->job->name }}</td>
										<td>{{ $review->rating}}</td>
										<td class="safetyRecordStatus">{{ $review->comments }}</td>
										{{-- <td class="safetyRecordComment">{{ $quote->is_processed }}</td> --}}
									<td><a class="btn btn-default btn-sm" type="button" aria-expanded="false" href="{{ url('jobs/'.$review->record->job->id) }}" >View Job</a></td>
									</tr>
									@endforeach
							</tbody>
						</table>

					</div>
				</div>
			</div>
    	</div>
	@endif
    </div><!-- end row -->


    <div class="row">

    </div>





    <!-- <div class="panel panel-default"> OLD DASHBOARD
        <div class="panel-heading">Dashboard</div>
        <div class="panel-body">
            You are logged in!
        </div>
    </div> -->




@endsection

@section('modals')
@endsection

@section('scripts')
<script>
	function handleclick(data) {
		let event = new CustomEvent('open-safety-modal', {
			detail: data
		});
		window.dispatchEvent(event);
	}
</script>
@endsection
