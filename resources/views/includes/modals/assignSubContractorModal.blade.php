
<div id="assignSubContractorModal" tabindex="-1" role="dialog" style="" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="glyphicon glyphicon-remove"></span></button>
                <h4 class="modal-title" id="gridSystemModalLabel">Assign a Subcontractor</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">

                    <!-- Form action is added dynamically using javascript -->
                    <form class="mod-form" action="{{ url('rounds/'.$round->id.'/assign') }}" method="POST">
                        {{ csrf_field() }}
                        {{ $methodField }}
                        <div class="row">
	                        @if (!empty($subcontractors))
                                <div class="form-group col-md-12">
                                    <label class="col-md-3" for="status">Subcontractor</label>
                                    <div class="col-md-9">
        					            <select class="form-control select2-custom" name="subcontractor_id" required>
        					                @include('includes.forms.defaultSelectOption')
        					                <!-- The Edit Page -->
        				                    <!-- In case the user changes the offer and submits with validation error -->
        			                        @foreach($subcontractors as $subcontractor)
        			                            <option value="{{ $subcontractor->id }}"}>{{ $subcontractor->user->first_name . ' ' . $subcontractor->user->last_name }}</option>
        			                        @endforeach
        					            </select>
                                    </div>
                                </div>
	                        @endif
                            <div class="form-group col-md-12">
                                <label class="col-md-3" for="name">Subcontractor share (10% - 100%)</label>
                                <div class="col-md-9">
                                    <input id="line_2" type="number" min="10" max="100" name="subcontractor_share" value="{{ $round->subcontractor_share or old('round.subcontractor_share')}}" placeholder="50" class="form-control" required>
                                </div>
                            </div>
                    	</div>

                        <div class="row" style="margin-top: 10px">

	                        <button type="button" data-dismiss="modal" class="btn btn-space btn-default">No, thanks!</button>
	                        <button type="submit" class="btn btn-space btn-primary">Assign</button>
	                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
