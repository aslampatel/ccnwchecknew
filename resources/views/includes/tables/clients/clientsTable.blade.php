<!-- table-responsive -->
<table class="table" id="clients-table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Client Name</th>
            <th>ABN</th>
            <th>Address</th>
            <th>Status</th>
            @can('modify', App\Models\Client::class)
            <th>Actions</th>
            @endcan
        </tr>
    </thead>
    <tbody>
        {{-- @forelse($clients as $client)
        <tr>
            <td>{{ $client->id }}</td>
            <td scope="row"><a href="{{ route('admin.clients.show', $client->id) }}">{{ $client->name }}</a><a href="{{ route('admin.clients.show', $client->id) }}" class="btn btn-default btn-sm capt-edit-btn">Edit</a></td>
            <td>{{ $client->abn }}</td>
            <td>{{ $client->address->address_line_1 }} {{ $client->address->address_line_2 }} {{ $client->address->suburb }} {{ $client->address->postcode }}, {{ $client->address->state }}, {{ $client->address->country }}</td>
            <td><span class="label label-{{ $client->getOriginal('is_active') ? 'primary' : 'danger' }}">{{ $client->is_active }}</span></td>

            @can('modify', App\Models\Client::class)
            <td>
                <div class="btn-group">
                    <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('admin.clients.users.index', $client) }}">Users</a></li>
                        @if ($client->getOriginal('is_active'))
                        <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route('admin.clients.deactivate', $client) }}">Deactivate</a></li>
                        @elseif (!$client->getOriginal('is_active'))
                        <li><a class="resource-actions" data-target="#activate-modal" href="{{ route('admin.clients.activate', $client) }}">Activate</a></li>
                        @endif
                        <li role="separator" class="divider"></li>
                        <li><a class="resource-actions" data-target="#delete-modal" href="{{ route('admin.clients.destroy', $client) }}">Delete</a></li>
                    </ul>
                </div>
            </td>
            @endcan

        </tr>
        @empty
            <tr>
                <td colspan="11">
                    You have not added any clients yet!
                </td>
            </tr>
        @endforelse --}}
    </tbody>
</table>


@section('scripts')

<script>
    $(function() {
        let columns = [
            { "data": "id" },
            { 
                "data": "name",
                render: function(data, type, row, meta) {
                    return `<a href="/clients/${row.id}">${row.name}</a> <a href="/clients/${row.id}" class="btn btn-default btn-sm capt-edit-btn">Edit</a>`
                }
            },
            { "data": "abn" },
            { 
                "data": "address",
                searchable:false, 
                sortable: false,
                render: function(data, type, row, meta) {
                    return `${row.address.full_address}`;
                }
            },
            { 
                "data": "status",
                searchable: false,
                sortable: false,
                render: function(data, type, row, meta) {
                    const labelType = row.is_active == 'Active' ? 'primary': 'danger';
                    return `<span class="label label-${labelType}">${row.is_active}</span>`;
                } 
            }, 
            {
                "data": "actions",
                searchable:false,
                orderable: false,
                searchable: false, 
                render: function(data, type, row, meta) { 
                    const usersRoute = `/clients/${row.id}/users`;
                    const deactivateRoute = `/clients/${row.id}/deactivate`;
                    const activateRoute = `/clients/${row.id}/activate`;
                    const deleteRoute = `/clients/${row.id}/delete`;

                    let actionButton;
                    if (row.is_active == 'Active') actionButton = `<li><a class="resource-actions" data-target="#deactivate-modal" href="${deactivateRoute}">Deactivate</a></li>`;
                    else actionButton = `<li><a class="resource-actions" data-target="#activate-modal" href="${activateRoute}">Activate</a></li>`;
                    
                    @can('modify', App\Models\Client::class)
                    return `<div class="btn-group">
                                <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Actions<span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a href="${usersRoute}">Users</a></li>
                                    ${actionButton}
                                    <li role="separator" class="divider"></li>
                                    <li><a class="resource-actions" data-target="#delete-modal" href="${deleteRoute}">Delete</a></li>
                                </ul>
                            </div>`;
                    @endcan
                }
            }
        ]
        $('#clients-table').DataTable({
            'ajax': "{{ $datatableSource }}",
            'serverSide': true,
            'processing':true,
            "columns": columns,
            initComplete: function(settings, json ){
                $('.dropdown-toggle').dropdown();
            }
        });
    })
</script>
@endsection

