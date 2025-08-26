@extends('layouts.app')

@section('styles')
@endsection

@section('content')


<div class="panel panel-default">
    <div class="panel-heading">Job Record Proof of Work</div>
    <div class="panel-body">
        @if($images->isEmpty())
            <p>Automated proof of service is not yet enabled for your location</p>
        @else
            @if (!isset($referrer))

                @if($record->job)
                    <div class="row">
                        <div class="col-md-12">
                            {{ $record->job->name}} - {{$record->job->address ? $record->job->address->full_address : ''}} 
                        </div>
                        <div class="col-md-12">
                            {{$record->job->jobType ? $record->job->jobType->job_type_name : ''}}
                        </div>
                    </div>
                @endif

                @foreach($filterImages as $image)
                    <div class="row">
                        <div class="col-md-6">
                            <date-time-show 
                                initial_ts="{{$image->taken_at_ts}}"
                                datetime-original="{{$image->taken_at}}"
                                :version="{{$image->version ?? 0}}"
                            ></date-time-show>
                            <img src="{{$image->url}}" class="img-responsive" />
                        </div>    
                    </div>
                @endforeach
            @else

                @if($record->job)
                    <div class="row">
                        <div class="col-md-12">
                            {{ $record->job->name}} - {{$record->job->address ? $record->job->address->full_address : ''}} 
                        </div>
                        <div class="col-md-12">
                            {{$record->job->jobType ? $record->job->jobType->job_type_name : ''}}
                        </div>
                    </div>
                @endif

                @foreach($filterImages as $index => $image)
                    @if($index == $referrer)
                        <div class="row">
                            <div class="col-md-6">
                                <date-time-show 
                                    initial_ts="{{$image->taken_at_ts}}"
                                    datetime-original="{{$image->taken_at}}"
                                    :version="{{$image->version ?? 0}}"
                                >
                                </date-time-show>
                                <img src="{{$image->url}}" class="img-responsive" />
                            </div>    
                        </div>
                    @endif
                @endforeach
            @endif
        @endif
    </div>
</div>


@endsection

@section('scripts')
@endsection


