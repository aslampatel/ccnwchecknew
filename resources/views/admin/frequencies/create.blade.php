@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rules.create') !!}

<div class="panel panel-default">
    <div class="panel-heading">Create Rule</div>
    <div class="panel-body">
        @include('includes.forms.frequencyForm', [
            'formAction'   => route('admin.frequencies.store'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create Rule',
            'cancelRoute'  => route('admin.frequencies.index'),
            'cancelButton' => 'Cancel',
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
<script src="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
@endsection
