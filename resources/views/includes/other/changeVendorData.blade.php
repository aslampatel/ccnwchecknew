<div class="row">

    <div class="col-md-12">
            <!-- <p>Nothing uploaded yet!</p> -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <!-- chnages -->
           <form action="{{ url('/jobs/records/update-vendor-data/'.$record->id) }}" method="post" enctype="multipart/form-data">
           {{ csrf_field() }}
           <div class="form-group col-md-6">
                <label class="col-md-3" for="name">Vendor List</label>
                <div class="col-md-9">
                <select id="vendor_id" name="vendor_id" class="form-control select2">
                    @foreach($vendors as $key=>$vendor_list)
                        <option value="{{$vendor_list->id}}" @if($vendor_list->id == $record->vendor_id) selected @endif>{{$vendor_list->user['first_name'].' '.$vendor_list->user['last_name']}}</option>
                    @endforeach
                </select>
                </div>
            </div>
           


           <div class="form-group col-md-6">
           <button type="submit" class="btn btn-primary">Update Vendor</button>
           </div>
           </form>
       </div>
       
     
    </div>

    

</div>
