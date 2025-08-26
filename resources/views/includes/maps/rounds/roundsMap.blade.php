<div id="map" style="width:auto;height:300px"></div>

<script>
	function initMap() {
        // Create a map object and specify the DOM element for display.
        var map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: -34.397, lng: 150.644},
          zoom: 8
        });

        var geocoder = new google.maps.Geocoder();
        for (var i = 0; i < document.getElementsByClassName('address_list').length; i++ )
        {
         	geocodeAddress(geocoder, map, document.getElementsByClassName('address_list')[i].value);
        }
    }

    function geocodeAddress(geocoder, resultsMap, address) {
   
	        geocoder.geocode({'address': address}, function(results, status) {
	          if (status === 'OK') {
	            resultsMap.setCenter(results[0].geometry.location);
	            var marker = new google.maps.Marker({
	              map: resultsMap,
	              position: results[0].geometry.location
	            });
	          } else {
	            console.log('Geocode was not successful for the following reason: ' + status);
	            console.log(address);
	          }
	        });
    	
      }

</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API_KEY')}}&callback=initMap" async defer></script>