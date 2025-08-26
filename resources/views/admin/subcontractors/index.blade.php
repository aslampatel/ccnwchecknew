@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.subcontractors.index') !!}


<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Subcontractors
            </div>
            @can('modify', App\Models\Subcontractor::class)
                <div class="col-sm-4 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#invite-modal">Invite Subcontractor</button>
                </div>
            @endcan
        </div>
    </div>
    <div class="panel-body">
        <div class="row">

            <div class="col-md-12">
                @include('includes.tables.subcontractors.subcontractorsTable')
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Invites
            </div>
        </div>
    </div>
    <div class="panel-body">
        <div class="row">

            <div class="col-md-12">
                @include('includes.tables.subcontractors.invitesTable')
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')

    @include('includes.modals.userInvitationModal', [
        'formAction'  => route('admin.subcontractors.invites.create'),
        'methodField' => method_field('POST'),
        'submit'      => 'Invite',
        'disabled'    => false,
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Subcontractor',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected subcontractor?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Deactive Subcontractor',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected subcontractor?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate Subcontractor',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected subcontractor?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Invite',
        'modalId'           => 'delete-invite',
        'confirmationText'  => 'Are you sure you want to delete this invite?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])
@endsection

@section('scripts')
@endsection
