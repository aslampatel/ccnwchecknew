<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Company Name</th>
            <th>ABN</th>
            <th>Country</th>
            <th>Currency</th>
            <th>Status</th>
            @if($editable)
            <th>Actions</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($organisation->companies as $company)
            <tr>
                <td>{{ $company->id }}</td>
                <td scope="row"><a href="{{ route('admin.companies.show', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}">{{ $company->name }}</a><a href="{{ route('admin.companies.show', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}" class="btn btn-default btn-sm capt-edit-btn">Edit</a></td>
                <td>{{ $company->abn }}</td>
                <td>{{ $company->country }}</td>
                <td>{{ $company->currency }}</td>
                <td><span class="label label-{{ $company->getOriginal('is_active') ? 'primary' : 'danger' }}">{{ $company->is_active }}</span></td>
                @if($editable)
                <td>
                    <div class="btn-group">
                        <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('admin.companies.users.index', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}">Users</a></li>
                            @if ($editable)
                                @if ($company->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#deactivate-modal" href="{{ route('admin.companies.deactivate', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}">Deactivate</a></li>
                                @elseif (!$company->getOriginal('is_active'))
                                <li><a class="resource-actions" data-target="#activate-modal" href="{{ route('admin.companies.activate', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}">Activate</a></li>
                                @endif

                                @if (!$company->trashed())
                                <li role="separator" class="divider"></li>
                                <li><a class="resource-actions" data-target="#delete-modal" href="{{ route('admin.companies.destroy', ['organisationId' => $organisation->id, 'companyId' => $company->id]) }}">Delete</a></li>
                                @endif
                            @endif
                        </ul>
                    </div>
                </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="8">
                    You have not added any companies yet!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
