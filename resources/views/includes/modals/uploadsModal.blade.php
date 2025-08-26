<div class="modal fade" id="uploads-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="exampleModalLabel">Upload Files</h4>
            </div>
            <div class="modal-body">
                <form class="" action="{{ $formAction }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    {{ $methodField }}

                    <input type="submit" class="hidden" id="upload" name="action" value="upload">

                    <div class="form-group">
                        <input type="file" name="files[]" value="" multiple>
                    </div>
                    <div class="form-group">
                        <label for="message-text" class="control-label">Notes:</label>
                        <textarea class="form-control" id="file-notes" name="file[notes]"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <label for="upload" class="btn btn-primary">{{ $submit }}</button>
            </div>
        </div>
    </div>
</div>
