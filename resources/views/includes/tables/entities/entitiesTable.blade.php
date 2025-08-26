<table class="table" id="entities-table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>ABN</th>
            <th>Address</th>

            @if (Route::currentRouteName() == 'admin.entities.index')
                <th>Client</th>
            @endif

            <th>Status</th>

            @if(Route::currentRouteName() == 'admin.clients.show')

                @can('modify', App\Models\Client::class)
                    <th>Actions</th>
                @endcan

            @elseif(Route::currentRouteName() == 'admin.entities.index')
                @can('modify', App\Models\Entity::class)
                <th>Actions</th>
                @endcan
            @endif


        </tr>
    </thead>
    <tbody>
        {{-- @forelse($entities as $entity)
        <tr>
            <td>{{ $entity->id }}</td>
            <td scope="row"><a href="{{ route($showRouteName, $parameters + ['entityId' => $entity->id]) }}">{{ $entity->name }}</a><a href="{{ route($showRouteName, $parameters + ['entityId' => $entity->id]) }}" class="btn btn-default btn-sm capt-edit-btn">Edit</a></td>
            <td>{{ $entity->abn }}</td>
            <td>{{ $entity->address->address_line_1 . ' ' . $entity->address->address_line_2 }}  {{ $entity->address->suburb }} {{ $entity->address->postcode }}, {{ $entity->address->state }}, {{ $entity->address->country }}</td>

            @if (Route::currentRouteName() == 'admin.entities.index')
            <td>{{ $entity->client->name }}</td>
            @endif

            <td>
                <!-- <p class="status-indicator status-{{ $entity->getOriginal('is_active') ? 'default' : 'important' }}">{{ $entity->is_active }}</p> -->
                <span class="label label-{{ $entity->getOriginal('is_active') ? 'primary' : 'danger' }}">{{ $entity->is_active }}</span>
            </td>

            @if(Route::currentRouteName() == 'admin.clients.show')

                @can('modify', App\Models\Client::class)
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Actions<span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                @if ($entity->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route($deactivateRouteName, $parameters + ['entity' => $entity->id]) }}">Deactivate</a></li>
                                @elseif (!$entity->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#activate-modal" href="{{ route($activateRouteName, $parameters + ['entity' => $entity->id]) }}">Activate</a></li>
                                @endif
                                <li role="separator" class="divider"></li>
                                <li><a class="resource-actions" data-target="#delete-modal" href="{{ route($deleteRouteName, $parameters + ['entity' => $entity->id]) }}">Delete</a></li>
                            </ul>
                        </div>
                    </td>
                @endcan

            @elseif(Route::currentRouteName() == 'admin.entities.index')
                @can('modify', App\Models\Entity::class)
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Actions<span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                @if ($entity->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route($deactivateRouteName, $parameters + ['entityId' => $entity->id]) }}">Deactivate</a></li>
                                @elseif (!$entity->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#activate-modal" href="{{ route($activateRouteName, $parameters + ['entityId' => $entity->id]) }}">Activate</a></li>
                                @endif
                                <li role="separator" class="divider"></li>
                                <li><a class="resource-actions" data-target="#delete-modal" href="{{ route($deleteRouteName, $parameters + ['entityId' => $entity->id]) }}">Delete</a></li>
                            </ul>
                        </div>
                    </td>
                @endcan
            @endif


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
$(document).ready(function () {
    let rootpath = window.location.href.includes('/entities') ? '' : `${window.location.href}`;
    let columns = [
        { "data": "id" },
        { 
            "data": "name" ,
            render: function(data, type, row, meta){
                return `<a href="/entities/${row.id}">${row.name}</a> <a href="/entities/${row.id}" class="btn btn-default btn-sm capt-edit-btn">Edit</a>`
            }
        },
        { "data": "abn" },
        { 
            "data": "address.address_line_1", 
            render: function(data, type, row, meta) {
                return `${row.address.full_address}`;
            }
        },
        @if (Route::currentRouteName() == 'admin.entities.index')
        { 
            "data": "client.name",
            render: function(data, type, row, meta) {
                return row.client.name
            }
        },
        @endif
        { 
            "data": "is_active",
            orderable: true,
            searchable: false, 
            render: function(data, type, row, meta) {
                const labelType = row.is_active == 'Active' ? 'primary': 'danger';
                return `<span class="label label-${labelType}">${row.is_active}</span>`;
            } 
        }, 
        {
            "data": "actions",
            orderable: false,
            searchable: false, 
            render: function(data, type, row, meta) {
                const deleteRoute = `${rootpath}/entities/${row.id}/delete`;
                const deactivateRoute = `${rootpath}/entities/${row.id}/deactivate`;
                const activateRoute = `${rootpath}/entities/${row.id}/activate`;

                let activationButton = '';
                if (row.is_active == 'Active'){
                    activationButton = `<li><a class="resource-actions" data-target="#deactivate-modal" href="${deactivateRoute}">Deactivate</a></li>`;
                } else {
                    activationButton = `<li><a class="resource-actions" data-target="#activate-modal" href="${activateRoute}">Activate</a></li>`;
                }

                @if(Route::currentRouteName() == 'admin.clients.show')
                    @can('modify', App\Models\Client::class)
                        return `<div class="btn-group" id="btn-group-${row.id}">`+
                                    `<button class="btn btn-default btn-sm dropdown-toggle dt-btn dt-entities" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">`+
                                        `Actions <span class="caret"></span>`+
                                    `</button>`+
                                    `<ul class="dropdown-menu">`+
                                        `${activationButton}`+
                                        `<li role="separator" class="divider"></li>`+
                                        `<li><a class="resource-actions" data-target="#delete-modal" href="${deleteRoute}">Delete</a></li>`+
                                    `</ul>`+
                                `</div>`;
                    @endcan

                @elseif(Route::currentRouteName() == 'admin.entities.index')
                    @can('modify', App\Models\Entity::class)
                        return `<div class="btn-group" id="btn-group-${row.id}">`+
                                    `<button class="btn btn-default btn-sm dropdown-toggle dt-btn dt-entities" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">`+
                                        `Actions <span class="caret"></span>`+
                                    `</button>`+
                                    `<ul class="dropdown-menu">`+
                                        `${activationButton}`+
                                        `<li role="separator" class="divider"></li>`+
                                        `<li><a class="resource-actions" data-target="#delete-modal" href="${deleteRoute}">Delete</a></li>`+
                                    `</ul>`+
                                `</div>`;
                    @endcan
                @endif
            }
        }
    ];

    $('#entities-table').DataTable({
        'ajax': "{{ $datatableSource }}",
        'serverSide': true,
        'processing':true,
        "columns": columns,
        initComplete: function(settings, json ){
            $('.dropdown-toggle').dropdown();
        }
    });
});
</script>
@endsection

