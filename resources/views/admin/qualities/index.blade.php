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
                Quality & Safety Management
            </div>
            <div class="col-sm-4 text-right">
            </div>
            
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                @include('includes.tables.qsm.escalatedTable')
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Safety Table
            </div>
            <div class="col-sm-4 text-right">
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
                <safety-index :company="{{json_encode(auth()->user()->companyChoice->company)}}"></safety-index>
            </div>
        </div>
    </div>
</div>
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
