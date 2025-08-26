<div class="row">

    <div class="col-md-12">
            <!-- <p>Nothing uploaded yet!</p> -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <!-- chnages -->
           <form action="{{ url('/jobs/records/update-data/'.$record->id) }}" method="post" enctype="multipart/form-data">
           {{ csrf_field() }}
           <div class="form-group col-md-4">
                <label class="col-md-3" for="name">Due Date</label>
                <div class="col-md-9">
                    <first-date-service initial_date="{{ $record->due_date or old('due_date')}}" require  name="due_date" element-id="due_date"></first-date-service>
                </div>
            </div>
            <div class="form-group col-md-4">
            <label class="col-md-3" for="name">Price</label>
            <div class="col-md-9">
                <price-field name="price" require @if(isset($record)):initial_job="{{json_encode($record)}}"@endif></price-field>
            </div>
            </div>


           <div class="form-group col-md-4">
           <button type="submit" class="btn btn-primary">Submit</button>
           </div>
           </form>
       </div>
       
     
    </div>

    

</div>
