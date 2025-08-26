<div class="col-md-9">
    <div class="panel panel-default">
        <div class="panel-heading capt-dash-heading">
            <h2 class="dash-panel-heading">LAST MONTH CHARGE RATE</h2>
        </div>
        <div class="panel-body">
            <div class="col-md-12">
                <p></p>
                 {{-- <table class="table" id="last-invoice-jobs-table">
                    <thead class="capt-table-head">
                        <tr>
                            <th>Month</th>
                            <th width="25%">Rate (inc GST if applicable)</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>  --}}
                <last-invoice-jobs :vendor="{{json_encode(auth()->user()->vendor)}}">
                </last-invoice-jobs>
            </div>
        </div>
    </div>
   
</div>