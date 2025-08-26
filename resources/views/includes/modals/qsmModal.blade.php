<div id="qsm-modal" tabindex="-1" role="dialog" style="" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="glyphicon glyphicon-remove"></span></button>
                <h4 class="modal-title" id="gridSystemModalLabel">{{ $modalHeader }}</h4>
            </div>
            <div class="modal-body">
                <div class="text-left">

                    <!-- Form action is added dynamically using javascript -->
                    <form class="mod-form" id="qsm-form" action="" method="POST">
                        {{ csrf_field() }}
                        {{ $methodField }}

                        <div class="form-group">
                            <label for="recipient-email" class="control-label">Details / Comment:</label>
                            <input type="text" class="form-control" id="edit-job_name" disabled />
                        </div>

                        <div class="form-group">
                            <label for="recipient-email" class="control-label">Outcome:</label>
                            <select id="edit-safety_status" class="form-control select2" name="safety_status" >
                                @include('includes.forms.defaultSelectOption') 
                                <option value="none">None</option>
                                <option value="outstanding">Outstanding</option>
                                <option value="waiting">waiting</option>
                                <option value="completed">Completed</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="recipient-email" class="control-label">Details / Comment:</label>
                            <textarea class="form-control" id="edit-safety_comment" name="safety_comment"></textarea>
                        </div>

                        <button type="button" data-dismiss="modal" class="btn btn-space btn-default">Close</button>
                        <button type="submit" class="btn btn-space {{ $btnClass }}">{{ $submit }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
