<form class="" action="{{ $formAction }}" method="post">
    {{ csrf_field() }}
    {{ $methodField }}

    <div class="row">
        <div class="col-md-5 form-group">
            <label class="col-md-4" for="frequency">Frequency</label>
            <div class="col-md-8 form-list-alignment">
                @foreach($frequencies as $freq)
                <div class="radio">
                    <label>
                        @if (isset($rule))
                        <input class="freqCheckType" type="radio" name="frequency[freq]" id="{{ $freq }}" value="{{ $freq }}" {{ $rule->freq == $freq ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                        @else
                        <input class="freqCheckType" type="radio" name="frequency[freq]" id="{{ $freq }}" value="{{ $freq }}" {{ $freq == old('frequency.freq') ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                        @endif
                        {{ $freq }}
                    </label>
                </div>
                @endforeach
            </div>

            <label class="col-md-4" for="frequency">Interval</label>
            <div class="col-md-8" style="margin-bottom:20px;">
                <input id="interval" type="number" min="1" name="frequency[interval]" value="1" class="form-control" {{ $disabled ? 'disabled' : ''}}>
            </div>

            <div class="weekth">
                <label class="col-md-4" for="frequency">WEEK-TH (comma seperated)</label>
                <div class="col-md-8">
                    <input id="setpos" type="text" name="frequency[setpos]" class="form-control" {{ $disabled ? 'disabled' : ''}}>
                </div>
            </div>
        </div>


        <div class="col-md-6 form-group" id="weekDayCheckBoxes">
            <label class="col-md-3" for="frequency">Week Days</label>
            <div class="col-md-9 form-list-alignment">
                @foreach($week_days as $code => $day)
                    <div class="checkbox">
                        <label>
                            @if (isset($rule))
                            <input class="freqCheckDay" type="checkbox" name="frequency[week_days][]" value="{{ $code }}" {{ collect($rule->week_days)->contains($code) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                            @elseif (old('frequency.week_days') !== null)
                            <input class="freqCheckDay" type="checkbox" name="frequency[week_days][]" value="{{ $code }}" {{ array_has(old('frequency.week_days'), $code) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                            @else
                            <input class="freqCheckDay" type="checkbox" name="frequency[week_days][]" value="{{ $code }}" {{ $disabled ? 'disabled' : '' }}>
                            @endif

                            {{ $day }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>


        <!-- <div class="col-md-6 form-group">

        </div> -->


    </div><!-- end row -->




    <!--<div class="row">

    </div> end row -->


    <div class="row">
        <div class="form-group col-md-12">
            <div class="col-md-12 text-right">
                @if (!$disabled)
                <a href="{{ $cancelRoute }}" class="btn btn-default">{{ $cancelButton }}</a>
                <button type="submit" class="btn btn-primary">{{ $submitButton }}</button>
                @endif
            </div>
        </div>
    </div><!-- end row -->
</form>

@section('moreScripts')
<script>
    var freqType;
$( document ).ready(function() {
    freqType = $('.freqCheckType:checked').val();
    if (freqType == "YEARLY" || freqType == "MONTHLY" || freqType == "DAILY"){
        // $('#weekDayCheckBoxes').hide();
        $('.freqCheckDay').prop('checked', false);
    }else{
        // $('#weekDayCheckBoxes').show();
    } 

    if (freqType == 'MONTHLY') {
        $('.weekth').show();
    } else {
        $('.weekth').hide();
    }
});

$('.freqCheckType').click(function(e){
    freqType = $(this).val();
    if (freqType == "YEARLY" || freqType == "MONTHLY" || freqType == "DAILY"){
        // $('#weekDayCheckBoxes').hide();
        $('.freqCheckDay').prop('checked', false);
    }else{
        // $('#weekDayCheckBoxes').show();
    }  

    if (freqType == 'MONTHLY') {
        $('.weekth').show();
    } else {
        $('.weekth').hide();
    } 
});

</script>
@endsection



