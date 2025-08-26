@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.companies.show', $organisation, $company) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                View Company
            </div>

            <div class="col-sm-4 text-right">

                <a href="{{ route('admin.companies.files', ['organisation' => $organisation, 'company' => $company]) }}" class="btn btn-primary">
                    <span class="glyphicon glyphicon-file"></span> Files
                </a>

                @if ($editable)
                <a href="{{ route('admin.companies.edit', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}" class="btn btn-primary">
                    <span class="glyphicon glyphicon-pencil"></span> Edit
                </a>
                @endif
            </div>
        </div>

    </div>
    <div class="panel-body">
        @include('includes.forms.companyForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.organisations.show', $organisation->id),
            'cancelButton' => 'Back',
            'disabled'     => true
        ])
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
