@extends('layouts.app')

@section('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
<style>
[v-cloak] { display: none; }
.dataTables_wrapper > .row:first-child, .dataTables_wrapper > .row:nth-child(3){
    display:none;
}
</style>
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')
<create-invoice :clients="{{json_encode($clients)}}" endpoint="{{ url('invoices') }}" :company="{{json_encode($company)}}"></create-invoice>
@endsection