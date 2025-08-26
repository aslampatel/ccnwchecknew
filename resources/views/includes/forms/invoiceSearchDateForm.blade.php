<div class="row">
    <div class="col-sm-12 col-md-3">
        Invoicing
    </div>
	<div class="col-sm-12 col-md-9 date-range" style="display:flex; align-items: center; justify-content:space-between;"><!--  col-md-offset-4  -->
		<div>
			<p>Date Range</p>
			<form class="" action="{{ url('invoices') }}" method="GET">
		        <div class="form-group"><!--  -->
		            <div class="input-group input-daterange">
		                <input type="text" name="start_date" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ app('request')->input('start_date') }}" class="form-control"><!-- placeholder value and name pulled from jobForm-blade NOT ACTUAL CODE-->
		                <p class="date-range-to">to</p>
		                <input type="text" name="end_date" data-provide="datepicker" data-date-format="yyyy-mm-dd" value="{{ app('request')->input('end_date') }}" class="form-control"><!-- placeholder value and name pulled from jobForm-blade NOT ACTUAL CODE-->
		                <button class="btn btn-default btn-sm safety_btn btn-date-range" type="submit">Go</button>
		            </div>
		        </div>
		    </form>
		</div>
		<div>
			<p>- OR -</p>
		</div>
		<div>
			<form class="" action="{{ url('invoices') }}" method="GET">
				<div class="month-select-row"><!-- row  -->
					<!-- select month -->
					
					<div class="form-group date-select" style="width:200px; margin-bottom:0px;"><!-- col-sm-12 col-md-3 -->
						<div>
							<select id="vendor" class="form-control select2-custom" name="month_date">
								<option selected disabled>- Select Month -</option>
								@foreach($monthArray as $month)
									<option value="{{ $month->date }}">{{ $month->month }}</option>
								@endforeach
							</select>
						</div>
						<button class="btn btn-default btn-sm safety_btn btn-date-range" type="submit">Go</button>
					</div><!-- end select month -->

				</div>
			</form>
		</div>
	</div>
</div>

<!-- Original location for month select row (and its form) -->

