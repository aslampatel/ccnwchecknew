<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Vendor</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($offers as $offer)
        <tr>
            <td>{{ $offer->id }}</td>

            <td>{{ $offer->vendor->user->first_name . ' ' . $offer->vendor->user->last_name}}</td>

            @if ($offer->is_accepted)
            <td><span class="label label-success">Accepted<span></td>
            @elseif ($offer->is_assigned)
            <td><span class="label label-success">Assigned<span></td>
            @elseif ($offer->is_pending)
            <td><span class="label label-warning">Pending<span></td>
            @else
            <td><span class="label label-danger">Rejected<span></td>
            @endif

            <td>
                <div class="btn-group">
                    <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        @if ($offer->is_pending)
                        <li><a class="resource-actions" data-target="#assign-offer-modal" href="{{ route($assignRouteName, $parameters + ['offer' => $offer->id]) }}">Assign</a></li>
                        <li role="separator" class="divider"></li>
                        @endif
                        <li><a class="resource-actions" data-target="#delete-offer-modal" href="{{ route($deleteRouteName, $parameters + ['offer' => $offer->id]) }}">Delete</a></li>
                    </ul>
                </div>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="9">
                    You have not created any offers yet!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
