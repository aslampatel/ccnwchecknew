@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.clients.show', $client) !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                View Client
            </div>
            <div class="col-sm-4 text-right">
                <a href="{{ route('admin.clients.files', $client->id) }}" class="btn btn-primary">
                    <span class="glyphicon glyphicon-file"></span> Files
                </a>
                @can('modify', App\Models\Client::class)
                    <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-primary">
                        <span class="glyphicon glyphicon-pencil"></span> Edit
                    </a>
                @endcan
            </div>
        </div>


    </div>
    <div class="panel-body">
        @include('includes.forms.clientForm', [
            'formAction'   => '',
            'methodField'  => '',
            'submitButton' => '',
            'submitButtonPrimary' => '',
            'disabled'     => true
        ])
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Entities
            </div>
            <div class="col-sm-4 text-right">
                @can('modify', App\Models\Client::class)
                        <a href="{{ route('admin.clients.entities.create', $client->id ) }}" class="btn btn-primary">Add Entity</a>
                @endcan
            </div>
        </div>

    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.clients.entitiesTable', [
                    'parameters' => ['clientId' => $client->id],
                    'showRouteName' => 'admin.clients.entities.show',
                    'activateRouteName' => 'admin.clients.entities.activate',
                    'deactivateRouteName' => 'admin.clients.entities.deactivate',
                    'deleteRouteName' => 'admin.clients.entities.destroy',
                ])
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Users
            </div>
            <div class="col-sm-4 text-right">
                <a data-target="#create-user" href="#" data-action="{{ url('users') }}" data-toggle="modal" class="btn btn-primary">Add Users</a>   
            </div>
        </div>

    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-12">
                @include('includes.tables.clients.usersTable', [
                    'users' => $client->users
                ])
            </div>
        </div>
    </div>
</div>

<history-index 
    history-link="{{route('admin.v2.clients.histories.index', ['client' => $client])}}"
>
</history-index>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Entity Delete',
        'modalId'           => 'delete-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected entity?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Entity Deactivation',
        'modalId'           => 'deactivate-modal',
        'confirmationText'  => 'Are you sure you want to deactivate the selected Entity?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Entity Activation',
        'modalId'           => 'activate-modal',
        'confirmationText'  => 'Are you sure you want to activate the selected entity?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'Note Delete',
        'modalId'           => 'delete-note-modal',
        'confirmationText'  => 'Are you sure you want to delete the selected history note?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.addHistoryNotes', [
        'formAction'        => route('admin.clients.notes.store', $client),
        'modalHeader'       => 'Add History Notes',
        'modalId'           => 'add-history-modal',
        'methodField'       => method_field('POST'),
        'submit'            => 'Add',
        'btnClass'          => 'btn-primary'
    ])

    @include('includes.modals.createUserModal', [
        'formAction'  => url('users'),
        'methodField' => method_field('POST'),
        'submit'      => 'Create',
        'disabled'    => false,
    ])

    @include('includes.modals.editUserModal', [
        'formAction'  => '',
        'methodField' => method_field('PATCH'),
        'submit'      => 'Save',
        'disabled'    => false,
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
@endsection

@section('scripts')
    <script>
        var users = JSON.parse('{!! json_encode($users) !!}'); // problems with apostrophes
        var users;
        var index;
        $('.resource-actions').on('click', function(){
            $('.mod-form').attr('action', $(this).attr('data-action'));
        });

        $('#role_id').change(function(e){
            var role = $("#role_id option:selected").text();
            if (role == "Client Admin"){
                $('#jobs-input').hide();
            }else{
                $('#jobs-input').show();
            } 
        });

        $('#edit-user-role_id').change(function(e){
            var role = $("#edit-user-role_id option:selected").text();
            if (role == "Client Admin"){
                $('#edit-jobs-input').hide();
            }else{
                $('#edit-jobs-input').show();
            } 
        });

        $('.user-name').on('click', function(){
            index = $(this).data('index');
            user = users[index];
            $('#edit-user-form').attr('action', $(this).data('action'));
            $('#edit-user-first-name').val(user.first_name);
            $('#edit-user-last-name').val(user.last_name);
            $('#edit-user-email').val(user.email);
            $('#edit-user-phone').val(user.phone);
            $('#edit-user-role_id').val(user.roles[0].id).trigger('change');
            if (typeof user.job_id != 'undefined'){
                $('#edit-jobs-input').show();
                $('#edit-user-job_id').val(user.job_id).trigger('change');
            }else{
                $('#edit-jobs-input').hide();
                $('#edit-user-job_id').val(null);
            }
        });


    </script>
@endsection
