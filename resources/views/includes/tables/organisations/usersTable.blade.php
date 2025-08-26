<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Status</th>
            @if($editable)
            <th>Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @if ($users->isEmpty())
            <tr>
                <td colspan="6">
                    There are no administrators assigned to this organisation yet!
                </td>
            </tr>
        @else
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td scope="row">
                    <a href="{{ route('admin.organisations.users.show', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">
                        {{ $user->first_name . ' ' . $user->last_name }}

                        @if ($user->roles->contains('name', 'owner'))
                        <span class="glyphicon glyphicon-star" aria-hidden="true"></span>
                        @endif
                    </a>
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>
                    @if ($user->pivot->is_active)
                    <span class="label label-primary">Active</span>
                    @elseif ($user->invited)
                    <span class="label label-warning">Email Sent</span>
                    @else
                    <span class="label label-warning">Inactive</span>
                    @endif
                </td>
                @if (!$user->roles->contains('name', 'owner') and !Auth::user()->is($user) and $editable)
                <td>
                    <div class="btn-group">
                        <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            @if ($user->trashed())
                            <li><a class="resource-actions" data-target="#restore-user" href="{{ route('admin.organisations.users.restore', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">Restore</a></li>
                            @elseif ($user->pivot->is_active)
                            <li><a class="resource-actions" data-target="#deactivate-user" href="{{ route('admin.organisations.users.deactivate', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">Deactivate</a></li>
                            @elseif (!$user->password)
                            <li><a class="resource-actions" data-target="#password-reset" href="{{ route('admin.organisations.users.email', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">Send Invitation</a></li>
                            @else
                            <li><a class="resource-actions" data-target="#activate-user" href="{{ route('admin.organisations.users.activate', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">Activate</a></li>
                            @endif

                            @if (!$user->trashed())
                            <li role="separator" class="divider"></li>
                            <li><a class="resource-actions" data-target="#delete-user" href="{{ route('admin.organisations.users.destroy', ['organisationId' => $organisation->id, 'userId' => $user->id]) }}">Delete</a></li>
                            @endif
                        </ul>
                    </div>
                </td>
                @else
                    <td></td>
                @endif
            </tr>
            @endforeach
        @endif
    </tbody>
</table>
