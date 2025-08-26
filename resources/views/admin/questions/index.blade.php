@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.questions') !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Review Questions</div>
    <div class="panel-body">
        @include('includes.forms.questionForm', [
            'formAction'   => url('settings/questions'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Edit Questions',
            'cancelButton' => 'Cancel',
            'cancelRoute' => url('settings/questions'),
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
