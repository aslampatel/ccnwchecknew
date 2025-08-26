<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>Description</th>
            <th>Interval</th>
            <th>Frequency</th>
            <th>Weekdays</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($frequencies as $frequency)
        <tr>
            <td><a href="{{ route('admin.frequencies.show', $frequency->id) }}">{{ $frequency->text }}</a><a href="{{ route('admin.frequencies.show', $frequency->id) }}" class="btn btn-default btn-sm capt-edit-btn">Edit</a></td>
            <td>{{ $frequency->interval }}</td>
            <td>{{ $frequency->freq }}</td>
            <td>
                @foreach($frequency->week_days as $week_day)
                    {{ $week_day . (!$loop->last ? ', ' : '') }}
                @endforeach
            </td>
            @if ($frequency->jobs->isNotEmpty())
            <td><span class="label label-primary">Used</span></td>
            @else
            <td><span class="label label-warning">Not Used</span></td>
            @endif

            @if(Auth::user()->hasRole(['owner', 'admin', 'manager']))
            <td>
                @if ($frequency->jobs->isEmpty())
                <div class="btn-group">
                    <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="resource-actions" data-target="#delete-modal" href="{{ route('admin.frequencies.destroy', $frequency->id) }}">Delete</a></li>
                    </ul>
                </div>
                @endif
            </td>
            @endif
        </tr>
        @empty
            <tr>
                <td colspan="10">
                    You have not created any frequency rules yet!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
