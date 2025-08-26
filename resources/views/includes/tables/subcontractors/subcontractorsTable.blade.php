<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Unpaid Total</th>
            <th>Status</th>
            @if(!isset($actionDisabled))
            @can('modify', App\Models\Subcontractor::class)
            <th>Actions</th>
            @endcan
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($subcontractors as $subcontractor)
        <tr>
            <td>{{ $subcontractor->id }}</td>
            <td><a href="{{ route('admin.subcontractors.show', $subcontractor->id) }}">{{ $subcontractor->user->first_name . ' ' . $subcontractor->user->last_name }}</a></td>
            <td>{{ $subcontractor->user->email }}</td>
            <td>{{ $subcontractor->user->phone }}</td>
            <td>${{ $subcontractor->unpaid_total }}</td>
            <td>
                @if ($subcontractor->getOriginal('is_active'))
                <span class="label label-primary">Active</span>
                @else
                <span class="label label-warning">Inactive</span>
                @endif
            </td>
            @if(!isset($actionDisabled))
            @can('modify', App\Models\Subcontractor::class)
            <td>
                <div class="btn-group">
                    <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        @if ($subcontractor->getOriginal('is_active'))
                        <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route('admin.subcontractors.deactivate', $subcontractor->id) }}">Deactivate</a></li>
                        @else
                        <li><a class="resource-actions" data-target="#activate-modal" href="{{ route('admin.subcontractors.activate', $subcontractor->id) }}">Activate</a></li>
                        @endif

                        <li role="separator" class="divider"></li>
                        <li><a class="resource-actions" data-target="#delete-modal" href="{{ route('admin.subcontractors.destroy', $subcontractor->id) }}">Delete</a></li>

                    </ul>
                </div>
            </td>
            @endcan
            @endif
        </tr>
        @empty
            <tr>
                <td colspan="9">
                    There are no subcontractors in the database!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
