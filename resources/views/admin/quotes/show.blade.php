@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{{-- {!! Breadcrumbs::render('admin.dashboard') !!} --}}

<div class="panel panel-default">
    <div class="panel-heading">Quotes</div>
    <div class="panel-body">
        <div class="container">
            <div class="col col-lg-16">
                <div class="row">
                    <div class="col col-lg-4">
                        <label>Name: </label>
                    </div>
                    <div class="col col-lg-4">
                        {{$quote->name}}
                    </div>
                        
                </div>
                <div class="row">
                    <div class="col col-lg-4">
                        <label>Email:</label>
                    </div>
                    <div class="col col-lg-4">
                        {{$quote->email}}
                    </div>
                    
                </div>
                <div class="row">
                    <div class="col col-lg-4">
                        <label> Subject: </label>
                    </div>
                    <div class="col col-lg-4">
                        {{$quote->subject}}
                    </div>
                            
                        
                </div>
                <div class="row">
                    <div class="col col-lg-4">
                        <label> Message: </label>
                    </div>
                    <div class="col col-lg-4">
                        {{$quote->message}}
                    </div>
                    
                </div>
        
                <div class="row">
                    <div class="col col-lg-4">
                        <label> Attachment: </label>
                    </div>
                    <div class="col col-lg-4">
                        <a href="/quotes/image/{{$quote->id}}">See Attachment</a>
                        {{-- <img src="/quotes/image/{{$quote->id}}" style="width:80%;"/> --}}
                    </div>
                    
                    </div>
            </div>
            
        </div>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading">Sent Replies</div>
        <div class="panel-body">
            <div class="container">
                <table class="table">
                    <thead class="capt-table-head">
                        <tr>
                            {{-- <th></th> --}}
                            <th>Message</th>
                            <th>Sent at</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quote->replies as $reply)
                        <tr>
                            <td class="safetyRecordName">{{ $reply->reply}}</td>
                            <td>{{ $reply->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<div class="panel panel-default">
    <div class="panel-heading">Reply</div>
        <div class="panel-body">
            <div class="container">
                <form method="post" action="/quotes/reply">
                    {{ csrf_field() }}
                    <input type="hidden" name="id" value="{{$quote->id }}">
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">Textarea</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" name="message" rows="5"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    

    </div>

@endsection

@section('modals')
@endsection

@section('scripts')
@endsection
