@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/fullcalendar-3.4.0/fullcalendar.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/custom.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default panel-fullcalendar">
    <div class="panel-heading">View Forecast
        <a href="{{ route('admin.rounds.forecast.table', $round) }}" class="btn btn-primary pull-right">Table View</a>
    </div>
    <div class="panel-body">
        <input id="round_id" type="hidden" name="round_id" value="{{ $round->id }}">

        <div id="cal-loader"></div>
        <div id="calendar"></div>
    </div>
</div>
@endsection

@section('modals')
	@include('includes.modals.forecastModal')
@endsection

@section('scripts')
<script src="{{ asset('lib/moment-2.18.1/moment.js') }}" type="text/javascript"></script>
<script src="{{ asset('lib/fullcalendar-3.4.0/fullcalendar.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('js/calendar.js') }}" type="text/javascript"></script>
@endsection
