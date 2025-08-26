<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>Due Date</th>
            <th>Job Name</th>
            <th>Location</th>
            <th>Frequency</th>
        </tr>
    </thead>
    <tbody>
        @forelse($recurrenceCollections as $recurrence)
        <tr>
            <td>{{ $recurrence['start'] }}</td>
            <td><a href="{{ route('admin.rounds.jobs.show', ['round' => $round, 'job' => $recurrence['id']]) }}">{{ $recurrence['title'] }}</a></td>
            <td>{{ $recurrence['location'] }}</td>
            <td>{{ $recurrence['rule']['freq'] }} @if ($recurrence['rule']['freq'] == 'WEEKLY')  on @foreach($recurrence['rule']['week_days'] as $weekDays) {{ $weekDays }}, @endforeach @endif</td>
        </tr>
        @empty
            <tr>
                <td colspan="10">
                    You have no current forecasts.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
