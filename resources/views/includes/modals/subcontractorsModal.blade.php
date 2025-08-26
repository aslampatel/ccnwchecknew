<div class="modal fade" id="assign-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">Assign to Subcontractor</h4>
            </div>
            <div class="modal-body">
                <form class="mod-form" action="" method="POST">
                    {{ csrf_field() }}
                    {{ $methodField }}

                    <!-- This is important for the label to submit the form -->
                    <input class="hidden" type="submit" id="assign">

                    <div class="form-group">
                        <label for="recipient-email" class="control-label">Subcontractor</label>
                        <select id="subcontractor_id" class="form-control select2" name="subcontractor_id">
                            @include('includes.forms.defaultSelectOption')
                            @if (isset($subcontractors))
                                @foreach($subcontractors as $subcontractor)
                                    <option value="{{ $subcontractor->id }}">{{ $subcontractor->user->first_name . ' ' . $subcontractor->user->last_name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <label for="assign" class="btn btn-primary">{{ $submit }}</button>
            </div>
        </div>
    </div>
</div>
