<div class="modal fade" id="notes-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">New Note</h4>
            </div>
            <div class="modal-body">
                <form action="{{ $formAction }}" method="post">
                    {{ csrf_field() }}
                    {{ $methodField }}

                    <input type="submit" class="hidden" id="add-history" value="">

                    <div class="form-group">
                        <label for="context" class="control-label" for="status">Context:</label>
                        <select id="context" class="form-control select2" name="context">
                            @include('includes.forms.defaultSelectOption')
                            @foreach($contexts as $code => $context)
                                <option value="{{ $code }}">{{ $context }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="notes" class="control-label">Notes:</label>
                        <textarea class="form-control" name="notes" rows="8" cols="80"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <label for="add-history" class="btn {{ $btnClass }}">{{ $submit }}</button>
            </div>
        </div>
    </div>
</div>
