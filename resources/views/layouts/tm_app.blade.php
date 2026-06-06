<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ config('app.name', 'RideFlex') }}</title>

	<script src="{{ asset('js/awn.js') }}"></script>


	<script>
		var on_load = [];
		var notifier = new AWN({})
	</script>

	{{-- Libraries --}}
	<link rel="stylesheet" href="{{ asset('css/awn.css') }}">
	<script src="https://cdn.tailwindcss.com"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
	<script type="text/javascript" src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>


	<link rel="stylesheet" href="{{ asset('css/slick.css') }}">
	<link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
	<script src="{{ asset('js/slick.min.js') }}"></script>


	{{-- Local --}}
	<link rel="stylesheet" href="{{ asset('css/style.css') }}">
	<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
	<script src="{{ asset('js/script.js') }}"></script>
	<script src="{{ asset('js/main.js') }}"></script>


	<script>
		window.addEventListener('load', ()=>{
	        {{ tm_notifiers($errors) }}
    	});
	</script>
</head>

<body>


	<div class="wrapper">
		@include('partials.topbar')
		@include('partials.sidebar')
		@yield('content')
		
	</div>
	{{-- Google maps --}}
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAiD6pS0roHdY0sfb1BDif4QAf5vKUcsAg=&callback=initMap" async defer></script>
	<script>
		// JavaScript code to initialize and display the map
		function initMap() {
    		// Replace the latitude and longitude with your desired location
			const myLatLng = { lat: 37.7749, lng: -122.4194 };

    		// Create a new map centered at the specified latitude and longitude
    		var map_el = document.getElementById('map');
    		if(!map_el){
    			return;
    		}
			const map = new google.maps.Map(map_el, {
				center: myLatLng,
        		// Adjust the zoom level as needed (1 = World view, 20 = Very close)
				zoom: 12 
			});

    		// Create a marker at the specified location
			const marker = new google.maps.Marker({
				position: myLatLng,
				map: map,
        		// Change the title of the marker if needed
				title: 'My Location' 
			});
		}
		// Slick
		$('.tm_carousel').slick({dots:true,arrows:false});
		$('.tm_sync_slider').slick({
			slidesToShow: 1,
			slidesToScroll: 1,
			arrows: false,
			fade: true,
			asNavFor: '.tm_sync_nav',
		});
		$('.tm_sync_nav').slick({
			slidesToShow: 3,
			slidesToScroll: 1,
			dots: true,
			// centerMode: true,
			focusOnSelect: true,
			asNavFor: '.tm_sync_slider',
		});
	    function online_ping() {
	        fetch('{{ route('online.ping') }}');
	    }
		window.onload = ()=>{
	        // Sending Online Ping to server
	        setInterval(online_ping, 5000);
		}
	</script>
</body>
</html>