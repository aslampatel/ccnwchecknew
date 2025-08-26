@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rounds.edit', $round) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Round</div>
    <div class="panel-body">
        @include('includes.forms.roundForm', [
            'formAction'   => route('admin.rounds.update', $round->id),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Round',
            'cancelRoute'  => route('admin.rounds.show', $round->id),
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
