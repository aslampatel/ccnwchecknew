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
        @forelse($entities as $entity)
        <tr>
            <td>{{ $entity->id }}</td>
            <td scope="row"><a href="{{ route($showRouteName, $parameters + ['entityId' => $entity->id]) }}">{{ $entity->name }}</a><a href="{{ route($showRouteName, $parameters + ['entityId' => $entity->id]) }}" class="btn btn-default btn-sm capt-edit-btn">Edit</a></td>
            <td>{{ $entity->abn }}</td>
            <td>{{ $entity->address->full_address }}</td>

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
        @endforelse
    </tbody>
</table>