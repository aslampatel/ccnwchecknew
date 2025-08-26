<div class=""><!-- table-responsive -->
    <table class="table">
        <thead class="capt-table-head">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Outcome</th>
                <th>Comment</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($safetyRecords as $index => $record)
            <tr>
                <td class="safetyRecordName">{{ $record->job->name . ' ' . $record->job->address->suburb }}</td>
                <td>{{ $record->issues }}</td>
                <td class="safetyRecordStatus">{{ ucwords($record->safety_status) }}</td>
                <td class="safetyRecordComment">{{ $record->safety_comment }}</td>
                <td><button class="btn btn-default btn-sm safety_btn" type="button" aria-expanded="false" data-action="{{ url('qualities/'.$record->id) }}" >Edit</button></td>
            </tr>
            @empty
                <tr>
                    <td colspan="11">
                        All jobs are safe!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
