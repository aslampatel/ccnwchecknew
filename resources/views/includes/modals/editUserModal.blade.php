<div class="modal fade" id="edit-user" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">Edit User</h4>
            </div>
            <form class="" id="edit-user-form" action="" method="post">

            <div class="modal-body">
                    {{ csrf_field() }}
                    {{ $methodField }}
                    
                    @if (isset($client))
                        <input type="hidden" class="form-control" name="client_id" value="{{ $client->id }}">
                    @endif

                    <div class="form-group">
                        <label class="control-label">First Name:</label>
                        <input type="text" id="edit-user-first-name" class="form-control" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Last Name:</label>
                        <input type="text" id="edit-user-last-name" class="form-control" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Email:</label>
                        <input type="email" id="edit-user-email" class="form-control" name="user_email" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Phone:</label>
                        <input type="text" id="edit-user-phone" class="form-control" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="recipient-email" class="control-label">Role:</label>
                        <select id="edit-user-role_id" class="form-control select2" name="role_id" {{ $disabled ? 'disabled' : ''}}>
                            @include('includes.forms.defaultSelectOption') 
                            @if (isset($roles))
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" class="role_ids">{{ $role->display_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group" id="edit-jobs-input" style="display:none">
                        <label for="recipient-email" class="control-label">Job</label>
                        <select id="edit-user-job_id" class="form-control select2" name="job_id">
                            @include('includes.forms.defaultSelectOption')
                            @if (isset($jobs))
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}" >{{ $job->id }} - {{ $job->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">{{ $submit }}</button>
            </div>
            </form>

        </div>
    </div>
</div>
