<div class="modal fade" id="invite-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">New Invite</h4>
            </div>
            <div class="modal-body">
                <form class="" action="{{ $formAction }}" method="post">
                    {{ csrf_field() }}
                    {{ $methodField }}


                    <!-- This is important for the label to submit the form -->
                    <input class="hidden" type="submit" id="invite">

                    <div class="form-group">
                        <label for="recipient-email" class="control-label">Recipient:</label>
                        <input type="email" class="form-control" id="recipient-email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="recipient-email" class="control-label">Invite As:</label>
                        <select id="role_id" class="form-control select2" name="role_id" {{ $disabled ? 'disabled' : ''}}>
                            @include('includes.forms.defaultSelectOption')
                            @if (isset($roles))
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="control-label">Message:</label>
                        <textarea class="form-control" id="message-text" name="message"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <label for="invite" class="btn btn-primary">{{ $submit }}</button>
            </div>
        </div>
    </div>
</div>
