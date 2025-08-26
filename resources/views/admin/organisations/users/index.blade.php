@extends('layouts.app')

@section('styles')
<link href="{{ asset('lib/select2-4.0.3/dist/css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.organisations.users.index', $organisation) !!}

<div class="panel panel-default">
    <div class="panel-heading">Administrators</div>
    <div class="panel-body">
        <div class="col-md-12">
        @if (Auth::user()->hasRole(['admin', 'manager','owner']))
            @include('includes.tables.organisations.usersTable', [
                'users' => $organisation->users
            ])
        @endif   
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">Invitations</div>
    <div class="panel-body">
    @if (Auth::user()->hasRole(['admin', 'manager'])) 
        @if ($organisation->getOriginal('is_active'))
        <div class="col-md-12 text-right">
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#invite-modal">Invite Admin</button>
        </div>
        @endif
        <div class="col-md-12">
            @include('includes.tables.organisations.invitesTable')
        </div>
    @endif    
    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.userInvitationModal', [
        'formAction'  => route('admin.organisations.users.invite.store', $organisation->id),
        'methodField' => method_field('POST'),
        'submit'      => 'Invite',
        'disabled'    => false,
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Resend Invite',
        'modalId'           => 'resend-invite',
        'confirmationText'  => 'Are you sure you want to resend this invite?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Resend',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete Invite',
        'modalId'           => 'delete-invite',
        'confirmationText'  => 'Are you sure you want to delete this invite?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Activate User',
        'modalId'           => 'activate-user',
        'confirmationText'  => 'Are you sure you want to activate this user?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Deactive User',
        'modalId'           => 'deactivate-user',
        'confirmationText'  => 'Are you sure you want to deactivate this user?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Delete User',
        'modalId'           => 'delete-user',
        'confirmationText'  => 'Are you sure you want to delete this user?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Restore User',
        'modalId'           => 'restore-user',
        'confirmationText'  => 'Are you sure you want to restore this user?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Restore',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Invite User',
        'modalId'           => 'password-reset',
        'confirmationText'  => 'Are you sure you want to invite this user?
                                    A password reset email will be sent to the user.',
        'methodField'       => method_field('POST'),
        'submit'            => 'Invite',
        'btnClass'          => 'btn-primary'
    ])
@endsection

@section('scripts')
@endsection
