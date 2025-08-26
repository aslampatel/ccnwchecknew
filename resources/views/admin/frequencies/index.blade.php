@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rules.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Job Frequency Rules
            </div>
            <div class="col-sm-4 text-right">
                @if($company)
                    <a href="{{ route('admin.frequencies.create') }}" class="btn btn-primary">Create Rule</a>
                @endif
            </div>

        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.frequencies.frequenciesTable')
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Rule Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected rule?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])
@endsection

@section('scripts')
@endsection
