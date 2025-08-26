<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @if (empty($users))
            <tr>
                <td colspan="6">
                    There are no users assigned to this client yet!
                </td>
            </tr>
        @else
            @foreach($users as $index => $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td scope="row">
                    <a class="user-name" data-target="#edit-user" href="#" data-action="{{ url('users/' . $user->id) }}" data-toggle="modal" data-id="{{ $user->id }}" data-index="{{ $index }}">
                        {{ $user->first_name . ' ' . $user->last_name }}
                    </a>
                </td>
                <td>{{ $user->email }}</td>
                <td>@foreach ($user->roles as $role) {{ $role->display_name . ' '}} @endforeach </td>
                <td>{{ $user->phone }}</td>
                <td>
                    @if ($user->trashed())
                    <span class="label label-danger">Deleted</span>
                    @elseif ($user->is_active)
                    <span class="label label-primary">Active</span>
                    @elseif ($user->invited)
                    <span class="label label-warning">Email Sent</span>
                    @else
                    <span class="label label-warning">Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            @if ($user->is_active)
                            <li><a class="resource-actions" data-target="#deactivate-user" href="#" data-action="{{ url( 'users/' . $user->id . '/deactivate' ) }}" data-toggle="modal">Deactivate</a></li>
                            @else
                            <li><a class="resource-actions" data-target="#activate-user" href="#" data-action="{{ url( 'users/' . $user->id . '/activate' ) }}" data-toggle="modal">Activate</a></li>
                            @endif

                            @if (!$user->trashed())
                            <li role="separator" class="divider"></li>
                            <li><a class="resource-actions" data-target="#delete-user" href="#" data-action="{{ url( 'users/' . $user->id ) }}" data-toggle="modal">Delete</a></li>
                            @endif
                        </ul>
                    </div>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
