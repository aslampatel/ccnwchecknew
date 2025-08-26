<div class="row">
    <div class="col-md-6">
        <div class="form-group col-md-12">
            <label class="col-md-3" for="name">Notes</label>
            <div class="col-md-9">
                <textarea id="notes" name="record[notes]" class="form-control" disabled>{{ $record->notes }}</textarea>
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-md-3" for="issues">Safety Issues</label>
            <div class="col-md-9">
                <textarea id="issues" name="record[issues]" class="form-control" disabled>{{ $record->issues }}</textarea>
            </div>
        </div>
    </div>
    @if(isset($review))
        <div class="col-md-6">
            <div class="form-group col-md-12">
                <label class="col-md-3" for="name">Review Rating</label>
                <div class="col-md-9">

                    <p>
                        @for ($i = 0; $i < $review->rating; $i++)  
                            <i class="fa fa-star" aria-hidden="true"></i> 
                        @endfor 
                        @for ($i = 0; $i < 5 - $review->rating; $i++)
                            <i class="fa fa-star-o" aria-hidden="true"></i> 
                        @endfor
                        - {{ $review->user->full_name() }} - {{ $review->created_at }}
                    </p>
                    <textarea class="form-control" disabled> {{ $review->comments }} </textarea> 
                    <br>
                    <button class="btn btn-primary pull-right disabled">View Chat Log</button>
                </div>
            </div>
        </div>
    @endif

</div>
