@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.vendors.vendor_queues.create') !!}


<div class="panel panel-default">
    <div class="panel-heading">Update Vendor</div>
    <div class="panel-body">
        <form class="" action="{{ route('admin.v2.companies.vendor_queues.store', ['company' => $company->id]) }}" method="post">
            {{ csrf_field() }}
            {{ method_field('POST') }}

            <div class="form-group col-md-6">
                <label class="col-md-3" for="round">Current vendor</label>
                <div class="col-md-9">
                    <select id="current_vendor" class="form-control select2-custom" name="current_vendor_id" required>
                        @include('includes.forms.defaultSelectOption')
                        <!-- The Edit Page -->
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->user->first_name . ' ' . $vendor->user->last_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="round">New vendor</label>
                <div class="col-md-9">
                    <select id="new_vendor" class="form-control select2-custom" name="new_vendor_id" required>
                        @include('includes.forms.defaultSelectOption')
                        <!-- The Edit Page -->
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->user->first_name . ' ' . $vendor->user->last_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group col-md-6">
                <label class="col-md-3" for="name">Apply from</label>
                <div class="col-md-9">
                    <input id="apply_from" type="date" name="apply_from" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="" class="form-control" required>
                </div>
            </div>

            <div class="form-group col-md-12">
                <div class="col-md-12 text-right">
                    <a href="{{ route('admin.jobs.index') }}" class="btn btn-default">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
