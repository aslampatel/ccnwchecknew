@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.subcontractors.show', $subcontractor) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">

            <div class="col-sm-8">
                Edit Subcontractor
            </div>

            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Subcontractor::class)
                    <a href="{{ route('admin.subcontractors.edit', $subcontractor->id) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-pencil"></span> Edit
                    </a>
                @endcan

            </div>

        </div>
    </div>
    <div class="panel-body">
        @include('includes.forms.subcontractorForm', [
            'formAction'   => route('admin.subcontractors.update', $subcontractor),
            'methodField'  => method_field('PUT'),
            'submitButton' => 'Update Subcontractor',
            'cancelRoute'  => route('admin.subcontractors.index'),
            'cancelButton' => 'Back',
            'disabled'     => false
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
