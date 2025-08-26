<div class=""><!-- table-responsive -->
    <table class="table">
        <thead class="capt-table-head">
            <tr>
                <th>Status</th>
                <th>Job Name, Round Name</th>
                <th>Type</th>
                <th>Frequency</th>
                <th>Outcome</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($problemRecords as $record)
            <tr>
                <td>{{ $record->status }}</td>
                <td>{{ $record->job->name }}, {{ $record->job->round->name }}</td>
                <td>{{ $record->job->type }}</td>
                <td>{{ $record->job->activeRule[0]->freq }}</td>
                <td>{{ $record->complaint_status }}</td>
                <td><a class="btn btn-default btn-sm " type="button" aria-expanded="false" href="{{ url('jobs/'.$record->job->id.'/records/'.$record->id) }}" style="color: #fff;">Proof of Service</a></td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>
