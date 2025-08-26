<div class="col-lg-3">
    <div class="panel panel-default">

        <div class="panel-body">
            <div class="col-md-12">
                <div style="display:flex; align-items:left; justify-content:center;flex-direction:column;">
                    <h4>INCOME FORECAST</h4>
                    <!-- <h5>THIS MONTH: <span>Widget update in progress</span></h5>
                    <h5>NEXT MONTH: <span>Widget update in progress</span></h5> -->
                    <div style="display: flex; align-items:center; justify-content:space-between;">
                        <h5>
                            THIS MONTH: 
                            <span id="forecasted-income"></span>
                        </h5>
                        @if(auth()->user()->vendor)
                            <vendor-monthly-export :vendor="{{auth()->user()->vendor}}"></vendor-monthly-export>
                        @endif
                    </div>
                    <h5>NEXT MONTH: <span id="forecasted-yearly-income"></span></h5>
                    <p style="font-size: 10px;"><em>If you are a GST registered vendor this amount is GST inclusive. Forecast is based on jobs currently scheduled and is subject to change.</em></p>
                </div>
                
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    $(async function() {
        try {
            const res = await $.get('/v2/dashboard/vendors/{{$vendor->id}}/monthly-forecasts');
            $('#forecasted-income').text(`$${Number(res.monthly_forecast).toLocaleString('en-AU')}`);
            $('#forecasted-yearly-income').text(`$${Number(res.next_month_forecast).toLocaleString('en-AU')}`);
        } catch(err) {
            console.error(err);
        }
      
    })
</script>
@endsection
