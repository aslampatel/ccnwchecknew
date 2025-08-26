<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @if ($users->isEmpty())
            <tr>
                <td colspan="6">
                    There are no users assigned to this client yet!
                </td>
            </tr>
        @else
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td scope="row">
                    <a href="{{ route('admin.clients.users.show', ['client' => $client->id, 'user' => $user]) }}">
                        {{ $user->first_name . ' ' . $user->last_name }}
                    </a><a href="{{ route('admin.clients.users.show', ['client' => $client->id, 'user' => $user]) }}" class="btn btn-default btn-sm capt-edit-btn">View</a>
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>
                    @if ($user->trashed())
                    <span class="label label-danger">Deleted</span>
                    @elseif ($user->pivot->is_active)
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
                            @if ($user->pivot->is_active)
                            <li><a class="resource-actions" data-target="#deactivate-user" href="{{ route('admin.clients.users.deactivate', ['client' => $client->id, 'user' => $user]) }}">Deactivate</a></li>
                            @elseif ($user->password and $user->invited)
                            <li><a class="resource-actions" data-target="#password-reset" href="{{ route('admin.clients.users.email', ['client' => $client->id, 'user' => $user]) }}">Resend Invitation</a></li>
                            @elseif (!$user->password)
                            <li><a class="resource-actions" data-target="#password-reset" href="{{ route('admin.clients.users.email', ['client' => $client->id, 'user' => $user]) }}">Send Invitation</a></li>
                            @else
                            <li><a class="resource-actions" data-target="#activate-user" href="{{ route('admin.clients.users.activate', ['client' => $client->id, 'user' => $user]) }}">Activate</a></li>
                            @endif

                            @if (!$user->trashed())
                            <li role="separator" class="divider"></li>
                            <li><a class="resource-actions" data-target="#delete-user" href="{{ route('admin.clients.users.destroy', ['client' => $client->id, 'user' => $user]) }}">Delete</a></li>
                            @endif
                        </ul>
                    </div>
                </td>
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
