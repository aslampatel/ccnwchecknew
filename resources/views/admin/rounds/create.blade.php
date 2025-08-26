@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.clients.create') !!}


<div class="panel panel-default">
    <div class="panel-heading">Create Round</div>
    <div class="panel-body">
        @include('includes.forms.roundForm', [
            'formAction'   => route('admin.rounds.store'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create Round',
            'cancelRoute'  => route('admin.rounds.index'),
            'cancelButton' => 'Cancel',
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
