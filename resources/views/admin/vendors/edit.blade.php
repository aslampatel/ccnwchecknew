@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.edit', $vendor) !!}

<div class="panel panel-default">
    <div class="panel-heading">Edit Vendor</div>
    <div class="panel-body">
        @include('includes.forms.vendorForm', [
            'formAction'   => route('admin.vendors.update', $vendor->id),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Vendor',
            'cancelRoute'  => route('admin.vendors.show', $vendor->id),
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
