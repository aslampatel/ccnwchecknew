@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

<div class="panel panel-default">
    <div class="panel-heading">Create Offers</div>
    <div class="panel-body">
        @if (Route::currentRouteName() === 'admin.rounds.offers.create')
            @include('includes.forms.offersForm', [
                'formAction'   => route('admin.rounds.offers.store', $round->id),
                'methodField'  => method_field('POST'),
                'submitButton' => 'Make Offer',
                'cancelRoute'  => route('admin.rounds.show', $round->id),
                'cancelButton' => 'Cancel',
                'disabled'     => false
            ])
        @endif
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
<script src="{{ asset('lib/bootstrap-datepicker-1.6.4-dist/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
@endsection
