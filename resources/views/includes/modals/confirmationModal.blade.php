<div id="{{ $modalId }}" tabindex="-1" role="dialog" style="" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="glyphicon glyphicon-remove"></span></button>
                <h4 class="modal-title" id="gridSystemModalLabel">{{ $modalHeader }}</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h3>{{ $confirmationText }}</h3>

                    <!-- Form action is added dynamically using javascript -->
                    <form class="mod-form" action="" method="POST" id="{{$modalId}}-form">
                        {{ csrf_field() }}
                        {{ $methodField }}

                        @if(isset($pause_fields))
                        <div style="margin-top: 20px;">
                            <div class="form-group col-md-6 text-left">
                                <label class="col-md-12" for="round">Start date</label>
                                <div class="col-md-12">
                                    <input type="date" name="start_at" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ Carbon\Carbon::now()->toDateString() }}" class="form-control start_at" required>
                                </div>
                            </div>
                            <div class="form-group col-md-6 text-left">
                                <label class="col-md-12" for="round">End date</label>
                                <div class="col-md-12">
                                    <input type="date"name="end_at" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="" class="form-control end_at">
                                </div>
                            </div>
                            <div class="form-group col-md-12 text-left">
                                <label class="col-md-12" for="round">Comments</label>
                                <div class="col-md-12">
                                    <textarea class="form-control comments" style="margin: 10px 0px;" name="comments" placeholder="comments" required></textarea>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if(isset($canceled_fields))
                        <div style="margin-top: 20px;">
                            <div class="form-group col-md-12 text-left">
                                <label class="col-md-12" for="round">Comments</label>
                                <div class="col-md-12">
                                    <textarea class="form-control comments" style="margin: 10px 0px;" name="comments" placeholder="comments" required></textarea>
                                </div>
                            </div>
                        </div>
                        @endif

                        <button type="button" data-dismiss="modal" class="btn btn-space btn-default">No, thanks!</button>
                        <button type="submit" class="btn btn-space {{ $btnClass }}">{{ $submit }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
