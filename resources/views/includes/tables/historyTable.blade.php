<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>Date</th>
            <th>Context</th>
            <th>Interaction</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($revisionHistory as $history)
        <tr>
            <td>{{ $history->created_at }}</td>
            <td>{{ $history->context ? $history->context : 'System Log' }}</td>

            @if($history->userResponsible() && isset($history->key))
                @if($history->key == 'created_at' and !$history->old_value)
                    <td>{{ $history->userResponsible()->first_name }} created this resource at {{ $history->newValue() }}</td>
                @else
                    <td>{{ $history->userResponsible()->first_name }} changed {{ $history->fieldName() }} from {{ $history->oldValue() }} to {{ $history->newValue() }}</td>
                @endif
            @endif

            @if($history->userResponsible() && !isset($history->key))
                <td>{{ $history->userResponsible()->first_name }} added the following note: <br />{{ $history->notes }}</td>
            @endif

            @if(!$history->userResponsible())
                @if($history->key == 'created_at' and !$history->old_value)
                    <td>The database seeder created this resource at {{ $history->newValue() }}</td>
                @else
                    <td>The database seeder changed {{ $history->fieldName() }} from {{ $history->oldValue() }} to {{ $history->newValue() }}</td>
                @endif
            @endif
            <td>
                @if ($history->context != 'system log')
                <div class="btn-group">
                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="resource-actions" data-target="#delete-note-modal" href="{{ route($deleteRevisionRouteName, $parameters + ['revision' => $history]) }}">Delete</a></li>
                    </ul>
                </div>
                @endif
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="5">
                    You don\'t have any history yet!
                </td>
            </tr>
        @endif
    </tbody>
</table>
