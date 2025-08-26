@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.users.index') !!}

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
                @include('includes.tables.users.usersTable')
            </div>
        </div>

    </div>
</div>
@endsection

@section('modals')
    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'User Delete',
        'modalId'           => 'delete-user',
        'confirmationText'  => 'Are you sure you want to delete the selected user?',
        'methodField'       => method_field('DELETE'),
        'submit'            => 'Delete',
        'btnClass'          => 'btn-danger'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'User Deactivation',
        'modalId'           => 'deactivate-user',
        'confirmationText'  => 'Are you sure you want to deactivate the selected user?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Deactivate',
        'btnClass'          => 'btn-warning'
    ])

    @include('includes.modals.confirmationModal', [
        'modalHeader'       => 'User Activation',
        'modalId'           => 'activate-user',
        'confirmationText'  => 'Are you sure you want to activate the selected user?',
        'methodField'       => method_field('PATCH'),
        'submit'            => 'Activate',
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
