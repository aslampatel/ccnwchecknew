@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rules.show', $rule) !!}

<div class="panel panel-default">
    <div class="panel-heading">View Rule
        @if ($company->organisation->getOriginal('is_active') and $company->getOriginal('is_active'))
       <a href="{{ route('admin.frequencies.edit', $rule->id) }}" class="btn btn-primary pull-right">
           <span class="glyphicon glyphicon-pencil"></span> Edit
       </a>
       @endif
    </div>
    <div class="panel-body">
        @include('includes.forms.frequencyForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.frequencies.index'),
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
