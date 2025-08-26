<div class="row">

    <div class="col-md-9">
        @if ($record->img_urls)
            @foreach($record->img_urls as $index=> $url)
            <div class="col-lg-2 col-sm-3 col-xs-4">
                <a href="/i/{{$record->id}}?referrer={{$index}}">
                    <img src="{{ $url }}" class="thumbnail img-responsive">
                </a>
            </div>
            @endforeach
        @else
            @if (Auth::user()->hasRole(['admin', 'manager','owner']))
                <!-- <p>Nothing uploaded yet!</p> 'owner' -->
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <!-- chnages -->
                    <form action="{{ url('/jobs/records/image-upload/'.$record->id) }}" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                    <input type="file" class="custom-file-input" name="img_urls[]" accept="image/*" required multiple>
                    <!-- <input type ="text" value="{{$record->id}}" name="record" /> -->
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    </form>
                </div>
            @endif
        @endif
     
    </div>

    <div class="col-md-3">
        @if ($record->signature_url)
        <div class="col-md-12">
            <h4>Signature:</h1>
            <a href="{{ $record->reorientImage() }}">
                <img src="{{ $record->reorientImage() }}" class="thumbnail img-responsive">
            </a>
        </div>
        @else
        <p>No signature uploaded yet!</p>
        @endif
        
    </div>

</div>
