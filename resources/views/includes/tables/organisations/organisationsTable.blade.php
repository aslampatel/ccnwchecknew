<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Organisation Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @if ($isOwner)
            @forelse ($organisations as $organisation)
                <tr>
                    <td>{{ $organisation->id }}</td>
                    <td scope="row"><a href="{{ route('admin.organisations.show', $organisation->id) }}">{{ $organisation->name }}</a><a href="{{ route('admin.organisations.show', $organisation->id) }}" class="btn btn-default btn-sm capt-edit-btn">View</a></td>
                    <td><span class="label label-{{ $organisation->getOriginal('is_active') ? 'primary' : 'danger' }}">{{ $organisation->is_active }}</span></td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Actions<span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('admin.organisations.users.index', $organisation->id) }}">Users</a></li>

                                @if (Auth::user()->hasRole('owner'))
                                    @if ($organisation->getOriginal('is_active'))
                                    <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route('admin.organisations.deactivate', $organisation->id) }}">Deactivate</a></li>
                                    @elseif (!$organisation->getOriginal('is_active'))
                                    <li><a class="resource-actions" data-target="#activate-modal" href="{{ route('admin.organisations.activate', $organisation->id) }}">Activate</a></li>
                                    @endif
                                    @if (!$organisation->trashed())
                                            <li role="separator" class="divider"></li>
                                            <li><a class="resource-actions" data-target="#delete-modal" href="{{ route('admin.organisations.destroy', $organisation->id) }}">Delete</a></li>
                                    @endif
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        You have not added any organisations yet!
                    </td>
                </tr>
            @endforelse
        @else
            <tr>
                <td>{{ $activeOrganisation->id }}</td>
                <th scope="row"><a href="{{ route('admin.organisations.show', $activeOrganisation->id) }}">{{ $activeOrganisation->name }}</a></th>
                <td><span class="label label-{{ $activeOrganisation->getOriginal('is_active') ? 'primary' : 'danger' }}">{{ $activeOrganisation->is_active }}</span></td>
                <td>
                    <div class="btn-group">
                        <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('admin.organisations.users.index', $activeOrganisation->id) }}">Users</a></li>
                        </ul>
                    </div>
                </td>
            </tr>
        @endif
    </tbody>
</table>
