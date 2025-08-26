@extends('layouts.app')

@section('styles')
@endsection

@section('content')
<!-- Success/Error messages -->
@include('includes.messages')

{!! Breadcrumbs::render('admin.rounds.map') !!}

<div class="panel panel-default">
    <div class="panel-heading">
        <div class="row">
            <div class="col-sm-8">
                Rounds
            </div>
            @if (Auth::user()->hasRole(['owner', 'admin', 'manager']))
              <div class="col-sm-4 text-right">
                  @can('modify', App\Models\Round::class)
                      <a href="{{ route('admin.rounds.create') }}" class="btn btn-primary">Add Round</a>
                  @endcan
                  <a href="{{ route('admin.rounds.index') }}" class="btn btn-default">View Rounds</a>
              </div>
            @endif
        </div>
    </div>
</div>
<div id="map" style="width:auto;height:500px; margin-bottom:15px;left:0;"></div>
<div class="panel panel-default">
    <div class="panel-heading">
        Errors
    </div>
    <div class="panel-body">
        <table style="width:100%">
            <thead class="capt-table-head">
               <tr>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Type</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody id="error-list">
                </tbody>
            </table>
    </div>
</div>

@forelse($rounds as $round)
  <input type="hidden" class="address_list" value="{!! $round->address->getAddressString() !!}" data-status="{{$round->status}}"  data-jobs={{$round->jobs->count()}} data-id="{{$round->id}}" data-lat="{{$round->address->lat}}" data-lng="{{$round->address->lng}}" data-vendor="{{$round->vendor->user->first_name}} {{$round->vendor->user->last_name}}" data-vendorid="{{$round->vendor->id}}">
@empty
@endforelse

@forelse($vendors as $vendor)
  <input type="hidden" class="vendor_list" value="{!! $vendor->address->getAddressString() !!}" data-status="{{$vendor->is_active}}"  data-name="{{$vendor->user->first_name}} {{$vendor->user->last_name}}" data-id="{{$vendor->id}}" data-lat="{{$vendor->address->lat}}" data-lng="{{$vendor->address->lng}}">
@empty
@endforelse

<script>
  function initMap() {
        // Create a map object and specify the DOM element for display.
        var map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: -27.4698, lng: 153.0251},
          zoom: 10
        });

        //create a geocoder item to get the address
        var geocoder = new google.maps.Geocoder();

        for (var i = 0; i < document.getElementsByClassName('address_list').length; i++ ){
          //geocode the address to place on the map along with the variables to show on the marker
          var jobNum = document.getElementsByClassName('address_list')[i].getAttribute('data-jobs');
          var roundStatus = document.getElementsByClassName('address_list')[i].getAttribute('data-status');
          var roundId = document.getElementsByClassName('address_list')[i].getAttribute('data-id');
          var rLat = document.getElementsByClassName('address_list')[i].getAttribute('data-lat');
          var rLng = document.getElementsByClassName('address_list')[i].getAttribute('data-lng');
          var address = document.getElementsByClassName('address_list')[i].value;
          var roundVendorName = document.getElementsByClassName('address_list')[i].getAttribute('data-vendor');
          var roundVendorId = document.getElementsByClassName('address_list')[i].getAttribute('data-vendorid');

          if (rLat != undefined)
          {
              var myLatLng = {lat: parseFloat(rLat), lng: parseFloat(rLng)};
              
              addRoundMarker(map, myLatLng, roundId, address, jobNum, roundStatus, roundVendorName, roundVendorId);
          }
          else
          {
              if (address != 'default st unknown, unknown, 4000, unknown, Australia' && address != 'default st , Australia')
              {
                geocodeAddress(geocoder, map, address, jobNum, roundStatus, roundId, roundVendorName, roundVendorId);
              }
          }
        }

        for (var i = 0; i < document.getElementsByClassName('vendor_list').length; i++ ){
          //geocode the address to place on the map along with the variables to show on the marker
          var name = document.getElementsByClassName('vendor_list')[i].getAttribute('data-name');
          var id = document.getElementsByClassName('vendor_list')[i].getAttribute('data-id');
          var vLat = document.getElementsByClassName('vendor_list')[i].getAttribute('data-lat');
          var vLng = document.getElementsByClassName('vendor_list')[i].getAttribute('data-lng');
          var address = document.getElementsByClassName('vendor_list')[i].value;

          if(vLat)
          {
              var myLatLng = {lat: parseFloat(vLat), lng: parseFloat(vLng)};
              addVendorMarker(map, myLatLng, id, address, name);
          }
          else
          {            

             if (address.toString() != 'default st unknown, unknown, 4000, unknown, Australia' && address.toString() != 'default st , Australia')
             {
                geocodeVendor(geocoder, map, address, name, id);
             }
          }
        }
    }

    function addRoundMarker(resultsMap, latlng, roundId, address, jobNum, roundStatus, roundVendorName, roundVendorId){
          var marker = new google.maps.Marker({
              map: resultsMap,
              position: latlng
          });

          var infowindow = new google.maps.InfoWindow({
                content: '<h4> <a href="/rounds/'+ roundId +'">Round: ' + address + '</a></h4> <p> <b>Total Jobs:</b> ' + jobNum + '</p><p> <b>Round Status: </b>' + roundStatus + '</p><p> <b>Vendor:</b> ' + roundVendorName + ' - <a href="/vendors/' + roundVendorId +'"><b>View</b></a></p>' 
          });
          addListener(infowindow, marker);
    }

    function addVendorMarker(resultsMap, latlng, id, address, name){
        var marker = new google.maps.Marker({
                map: resultsMap,
                icon: 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                position: latlng
        });

        //add the info window
        var infowindow = new google.maps.InfoWindow({
             content: '<h4> <a href="/vendors/'+ id +'">Vendor: ' + name + '</a></h4> <p> Address: ' + address + '</p>'
        });

        addListener(infowindow, marker);
    }

    function addListener(infowindow, marker){
        //add the listener to marker
        google.maps.event.addListener(marker, 'click', (function(marker) {
            return function() {
                infowindow.open(map, marker);
              }
        })(marker));
    }

    function geocodeAddress(geocoder, resultsMap, address, jobNum, roundStatus, roundId, roundVendorName, roundVendorId) {
          geocoder.geocode({'address': address}, function(results, status) {
            if (status === 'OK') {
              //if it's found the location
              resultsMap.setCenter(results[0].geometry.location);
              addRoundMarker(resultsMap, results[0].geometry.location, roundId, address, jobNum, roundStatus, roundVendorName, roundVendorId);
            } else {
              //it couldn't find the address, either it was not a good address or we encountered an error like an API limit reach
              addToErrorList(status, address, 'Round', roundId)
            }
          });
    }


    function geocodeVendor(geocoder, resultsMap, address, name, id) {
          geocoder.geocode({'address': address}, function(results, status) {
            if (status === 'OK') {
              //if it's found the location
              resultsMap.setCenter(results[0].geometry.location);
              addVendorMarker(resultsMap, results[0].geometry.location, id, address, name);
            } else {
              //it couldn't find the address, either it was not a good address or we encountered an error like an API limit reach
              addToErrorList(status, address, 'Vendor', id)
            }
          });
    }
    function addToErrorList(status, address, type, id){
        var resourceUrl;

        if(type == 'Vendor')
        {
          resourceUrl = '/vendors/' + id;
        }
        else if (type == 'Round')
        {
          resourceUrl = '/rounds/' + id;
        }

        $("#error-list").append('<tr><td>'+status+'</td><td>' + address + '</td><td>' + type + '</td><td><a href="' + resourceUrl + '">Edit</a></td></tr>');
    }
</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API_KEY')}}&callback=initMap" async defer></script>
@endsection

@section('modals')

@endsection

@section('scripts')
@endsection
