@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.create') !!}

<div class="panel panel-default">
    <div class="panel-heading">Create Vendor</div>
    <div class="panel-body">
        @include('includes.forms.vendorForm', [
            'formAction'   => route('admin.vendors.store'),
            'methodField'  => method_field('POST'),
            'submitButton' => 'Create Vendor',
            'cancelRoute'  => route('admin.vendors.index'),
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
