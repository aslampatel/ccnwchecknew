<div class="modal fade" id="create-user" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">New User</h4>
            </div>
            <div class="modal-body">
                <form class="" action="{{ url('users') }}" method="post">
                    {{ csrf_field() }}
                    {{ $methodField }}
                    
                    @if (isset($client))
                        <input type="hidden" class="form-control" name="client_id" value="{{ $client->id }}">
                    @endif

                    <!-- This is important for the label to submit the form -->
                    <input class="hidden" type="submit" id="invite">
                    <div class="form-group">
                        <label class="control-label">First Name:</label>
                        <input type="text" class="form-control" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Last Name:</label>
                        <input type="text" class="form-control" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Email:</label>
                        <input type="email" class="form-control" name="user_email" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Phone:</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Password:</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="recipient-email" class="control-label">Invite As:</label>
                        <select id="role_id" class="form-control select2" name="role_id" {{ $disabled ? 'disabled' : ''}}>
                            @include('includes.forms.defaultSelectOption')
                            @if (isset($roles))
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" class="role_ids">{{ $role->display_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="form-group" id="jobs-input" style="display:none">
                        <label for="recipient-email" class="control-label">Job</label>
                        <select id="job_id" class="form-control select2" name="job_id">
                            @include('includes.forms.defaultSelectOption')
                            @if (isset($jobs))
                                @foreach($jobs as $job)
                                    <option value="{{ $job->id }}" >{{ $job->id}} - {{ $job->name }} </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <label for="invite" class="btn btn-primary">{{ $submit }}</button>
            </div>
        </div>
    </div>
</div>
