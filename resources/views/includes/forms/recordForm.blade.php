<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="row">
        <div class="form-group col-md-6">
            <label class="col-md-3" for="name">Job Name</label>
            <div class="col-md-9">
                <input id="name" type="text" name="job[name]" value="{{ $job->name }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>

        <!-- <div class="form-group col-md-6">
            <label class="col-md-3" for="price">Price</label>
            <div class="col-md-9">
                <input id="price" type="text" name="record[price]" value="" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div> -->

        <div class="form-group col-md-6">
            <label class="col-md-3" for="address">Address</label>
            <div class="col-md-9">
                <input id="address" type="text" name="job[address]" value="{{ $job->location }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>

        <div class="form-group col-md-6">
            <label class="col-md-3" for="type">Type</label>
            <div class="col-md-9">
                <input id="type" type="text" name="job[type]" value="{{ $job->type }}" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>
        </div>

        <div class="form-group col-md-6">
            <label class="col-md-3" for="status">Status</label>
            <div class="col-md-9">
                {{-- <input id="status" type="text" name="record[status]" value="{{ $record->status }}" class="form-control" {{ $disabled ? 'disabled' : $record->is_ignorable ? '' : 'disabled'}}> --}}
                <select id="record_status" name="record[status]" class="form-control select2" {{ $disabled ? 'disabled' : $record->is_ignorable ? '' : 'disabled'}}>
                    <option value="complete" @if($record->status == 'Complete') selected @endif>Complete</option>
                    <option value="missed"  @if($record->status == 'Missed') selected @endif>Missed</option>
                </select>
            </div>

            @if(Auth::user()->hasRole(['admin', 'owner']))
                <div class="col-md-3"></div>
                <div class="col-md-9" style="margin-top:10px;">
                    <a class="btn btn-primary" id="update-status-button">Update Status</a>
                </div>
            @endif
        </div>
    </div><!-- end row -->


    <div class="row">
        <div class="form-group col-md-12">
            <div class="col-md-12 text-right">
                @if (!$disabled)
                <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
                <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
                @endif
            </div>
        </div>
    </div>
</form>

@section('scripts')
<script>
$(function() {
    let newstatus = 'missed';
    $('#update-status-button').hide();
    $('#record_status').on('select2:select', function (e) {
        newstatus = $(this).val();
        $('#update-status-button').show();
    });
    // update function
    $('#update-status-button').click(async function (e) {
        try {
            const res = await $.ajax(
                {
                    url: '/v2/records/{{$record->id}}', 
                    method: 'PUT', 
                    data : {
                        status: newstatus, 
                        _token: "{{csrf_token() }}"
                    }
                }
            );
            location.reload()
        } catch(err) {
            window.alert('Cannot Set Job to Missed');
            console.error(err);
        }
    })
})
</script>
@endsection