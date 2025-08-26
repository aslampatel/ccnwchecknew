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
                View Subcontractor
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
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'cancelRoute'  => route('admin.subcontractors.index'),
            'cancelButton' => 'Back',
            'disabled'     => true
        ])
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-12">
                Subcontractor Payments
            </div>
        </div>
    </div>

    <div class="panel-body">
        <div class="row">
            <div class="col-sm-12">
                <table class="table">
                    <thead class="capt-table-head">
                        <tr>
                            <th>Reference Id</th>
                            <th>Status</th>
                            <th>Due date</th>
                            <th>Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subInvoices as $subInvoice)
                        <tr>
                            <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}">{{ $subInvoice->invoice_slug }}</a></td>
                            <td>{{ $subInvoice->status }}</td>
                            <td>{{ $subInvoice->due_date }}</td>
                            <td>${{ $subInvoice->totalAmount() }}</td>
                            <td><a href="{{ url('sub_invoices/'.$subInvoice->id) }}" class="btn btn-default">Edit</a></td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    No payments due yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
