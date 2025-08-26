@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.jobs.index') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Paused Jobs
            </div>

        </div>
    </div>
    <div class="panel-body">

        <div class="row">
            <div class="col-md-12">
                <paused-jobs-index></paused-jobs-index>
            </div>
        </div>

    </div>
</div>
@endsection
