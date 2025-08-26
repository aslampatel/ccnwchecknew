<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>File Name</th>
            <th>Type</th>
            <th>Notes</th>
            <th>Date Uploaded</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($attachments as $attachment)
        <tr>
            <td><a href="{{ $attachment->url }}">{{ $attachment->name }}</a></td>
            <td>{{ $attachment->type }}</td>
            <td>{{ $attachment->notes }}</td>
            <td>{{ $attachment->created_at }}</td>
            <td>
                <div class="btn-group">
                    <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions<span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="resource-actions" data-target="#delete-modal" href="{{ route($deleteAttachmentRouteName, $parameters + ['revision' => $attachment]) }}">Delete</a></li>
                    </ul>
                </div>
            </td>
        </tr>
        @empty
            <tr>
                <td colspan="4">
                    You don't have any attachments yet!
                </td>
            </tr>
        @endif
    </tbody>
</table>
