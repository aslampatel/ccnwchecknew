<table class="table">
    <thead class="capt-table-head">
        <tr>
            <th>ID</th>
            <th>Sent To</th>
            <th>Sent By</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @if ($invites->isEmpty())
            <tr>
                <td colspan="6">
                    You have not sent any invitations yet!
                </td>
            </tr>
        @else
            @foreach($invites as $invite)
                <tr>
                    <td>{{ $invite->id }}</td>
                    <td>{{ $invite->email }}</td>
                    <td>{{ $invite->user_id }}</td>
                    <td>{{ $invite->message }}</td>
                    <td>
                        <span class="label label-{{ $invite->getOriginal('accepted_at') ? 'primary' : 'danger' }}">
                            {{ $invite->accepted_at }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-default btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Actions<span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                @if (!$invite->getOriginal('accepted_at'))
                                <li><a class="resource-actions invite-action-button" data-target="#resend-invite"  data-href="{{ route('admin.clients.users.invite.resend', ['client' => $client, 'invite' => $invite, 'token'=> $invite->token]) }}">Resend</a></li>
                                <li role="separator" class="divider"></li>
                                @endif
                                @if (!$invite->trashed())
                                <li><a class="resource-actions invite-action-button" data-target="#delete-invite"  data-href="{{ route('admin.clients.users.invite.destroy', ['client' => $client, 'invite' => $invite, 'token'=> $invite->token]) }}">Delete</a></li>
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

@section('scripts')
<script>
    $(function() {
        $('.invite-action-button').click(function(e) {
            let link = $(this).data('href');
            const target = $(this).data('target');
            $(target + '-form').attr('action', link);
        });
    })
</script>
@endsection
