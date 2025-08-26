@extends('layouts.app')

@section('styles')
<link href="{{ asset('css/custom.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default panel-fullcalendar">
    <div class="panel-heading">Table View</div>
    <div class="panel-body">
        @include('includes.tables.forecast.forecastTable')
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
