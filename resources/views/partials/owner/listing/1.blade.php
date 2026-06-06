<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing  responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Listing Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(1, $edit) }}
        </div>
    </div>


    <div class="rentals-main-listing2  responsive-screen" id="listing_address">
        <div class="rental-title-listing">
            <h1>Where will drivers pickup the car? </h1>
        </div>
        <div class="box-content">
            <input type="hidden" name="id" id="listing_id"
                value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="1">
            <label for="pickup-address">Please Select your address from the map below. <span>*</span></label>
            <input type="text" id="pickupAddress" name="address" placeholder="Your Address will display here"
                value="{{ isset($listing) && $listing ? $listing->address : '' }}">
            <input type="hidden" id="pickupCity" name="city"
                value="{{ isset($listing) && $listing ? $listing->city : '' }}">
            <div id="map" style="width: 100%; height: 521px; border: 0; margin-bottom: 25px;"></div>
            <input type="hidden" id="selectedLocation">

            <div class="d-flex align-items-center justify-content-between">
                <button class="exit" onclick="update_form(-1)">
                    <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
                </button>
                <button class="start" onclick="validate_listing()">
                    <a href="javascript:void(0)" style="color: white; text-decoration: none;">Continue</a>
                </button>
            </div>

        </div>
    </div>


    <div class="rentals-main-listing3  responsive-screen pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box">
                <h1>Address Privacy</h1>
                <p>To protect your privacy, the pickup location will remain hidden from Guests.</p>
            </div>
        </div>
    </div>

</div>
<!-- {{-- Google maps --}} -->
<!-- Replace YOUR_API_KEY with your actual API key -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ gmap_api_key() }}&libraries=places&callback=initMap" async
    defer></script>

<script>
    let map;
    let marker;
    var defaultLocation = {
        lat: 6.5244,
        lng: 3.3792
    };

    function initMap() {
        const mapDiv = document.getElementById('map');
        map = new google.maps.Map(mapDiv, {
            center: defaultLocation,
            zoom: 12
        });
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var pos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                // Update map center to the user's location
                map.setCenter(pos);

                // Add a marker at the user's location
                var marker = new google.maps.Marker({
                    position: pos,
                    map: map,
                    title: 'You are here!'
                });

                // Update pickup address and city fields with the user's location
                updateAddressAndCity(pos);
            }, function() {
                handleLocationError(true, map);
            });
        } else {
            // Browser doesn't support Geolocation
            handleLocationError(false, map);
        }
        // Listen for clicks on the map to set the marker and update the input field
        map.addListener('click', function(event) {
            placeMarker(event.latLng);
        });

        // Initialize address autocomplete
        const autocomplete = new google.maps.places.Autocomplete(document.getElementById('pickupAddress'));
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                window.alert("No details available for input: '" + place.name + "'");
                return;
            }
            map.setCenter(place.geometry.location);
            placeMarker(place.geometry.location);
        });

        // Set initial marker if address is provided
        var address = document.getElementById('pickupAddress').value;
        if (address) {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'address': address
            }, function(results, status) {
                if (status === 'OK') {
                    map.setCenter(results[0].geometry.location);
                    placeMarker(results[0].geometry.location);
                } else {
                    alert('Geocode was not successful for the following reason: ' + status);
                }
            });
        }
    }

    function updateAddressAndCity(location) {
        // Reverse geocode the location to get address and city
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({
            'location': location
        }, function(results, status) {
            if (status === 'OK' && results[0]) {
                var address = results[0].address_components;
                var formattedAddress = results[0].formatted_address;
                var city = '';
                address.forEach((item) => {
                    if (item.types.includes('administrative_area_level_2')) {
                        city = item.long_name.toLowerCase();
                    }
                });
                document.getElementById('pickupAddress').value = formattedAddress;
                document.getElementById('pickupCity').value = city;
            }
        });
    }

    function handleLocationError(browserHasGeolocation, map) {
        // Set map center to the default location
        map.setCenter(defaultLocation);

        // Add a marker at the default location
        var marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            title: 'Default Location'
        });

        var infoWindow = new google.maps.InfoWindow({
            content: browserHasGeolocation ?
                'Error: The Geolocation service failed.' : 'Error: Your browser doesn\'t support geolocation.'
        });

        // Show an info window with the error message
        infoWindow.open(map, marker);
    }

    function placeMarker(location) {
        if (marker) {
            marker.setMap(null);
        }

        marker = new google.maps.Marker({
            position: location,
            map: map
        });

        // Update the hidden input field with the selected location
        document.getElementById('selectedLocation').value = location.toString();

        // Reverse geocode the location to get an address (optional)
        reverseGeocode(location);
    }

    // Optional: Reverse geocode the location to get an address
    function reverseGeocode(location) {
        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({
            'location': location
        }, function(results, status) {
            if (status === 'OK' && results[0]) {
                var address = results[0].address_components;
                address.forEach((item) => {
                    if (item.types.includes('administrative_area_level_2')) {
                        document.getElementById('pickupCity').value = item.long_name.toLowerCase();
                    }
                });
                document.getElementById('pickupAddress').value = results[0].formatted_address;
            }
        });
    }
    initMap();

    function validate_listing() {
        // Validation

        update_form();
    }
</script>
