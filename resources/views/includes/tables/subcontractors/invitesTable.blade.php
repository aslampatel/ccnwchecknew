<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Sent To</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invites as $invite)
            <tr>
                <td>{{ $invite->id }}</td>
                <td>{{ $invite->email }}</td>
                <td>{{ $invite->message }}</td>
                <td>
                    <span class="label label-{{ $invite->getOriginal('accepted_at') ? 'primary' : 'danger' }}">
                        {{ $invite->accepted_at }}
                    </span>
                </td>

                @can('modify', App\Models\Subcontractor::class)
                <td>
                    <div class="btn-group">
                        <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Actions<span class="caret"></span>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="resource-actions delete-invite-button" data-target="#delete-invite" data-toggle="modal" data-href="{{ route('admin.subcontractors.invites.destroy', ['invite' => $invite]) }}">Delete</a></li>
                        </ul>
                    </div>
                </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    You have not sent any invitations yet!
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@section('scripts')
<script>
$(function() {
    $('.delete-invite-button').click(function(e) {
        let link = $(this).data('href');
        $('#delete-invite-form').attr('action', link);
    })
})
</script>
@endsection
