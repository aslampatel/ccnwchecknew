@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rules.show', $rule) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Rule</div>
    <div class="panel-body">
        @include('includes.forms.frequencyForm', [
            'formAction'   => route('admin.frequencies.update', $rule->id),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Rule',
            'cancelRoute'  => route('admin.frequencies.show', $rule->id),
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
