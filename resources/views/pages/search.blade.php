@extends('layouts.home')
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDHrouXMU1tozzlEpqq5IYFT1fEczaYFMk&libraries=places" async></script>

@section('content')
    {{-- Section Top Banner --}}
    <section class="section_top_banner inner_banner"
        style="background-image:url({{ asset('img/about_page_banner_bg.png') }})">
        <div class="wrapper">
            <div class="title">Search Cars</div>
            <div class="breadcrumbs">
                <a href="{{ route('home') }}" class="crumb">Home</a>
                <a href="{{ route('search') }}" class="crumb">Search</a>
            </div>
        </div>
    </section>

    {{-- 2nd Section (Get in Touch) --}}
    <section class="section_why_chose_us">
        <div class="wrapper" style="justify-content: center;">
            <form method="GET" action="{{ route('search') }}" autocomplete="off" data-testid="searchForm"
                class="form-inline">
                <input type="hidden" name="disableAutocomplete" value="1">
                <div class="form-group">
                    <label for="location" class="sr-only">Where</label>
                    <input type="text" name="location" id="location" placeholder="City, airport, address or hotel"
                        class="form-control">
                    <!-- Dropdown menu for location suggestions -->
                    <div class="dropdown-menu" id="locationDropdown">
                        <ul id="suggestionList" role="listbox" aria-labelledby="searchFormLocationTypeahead-label"
                            class="seo-pages-ly0tkq">
                            <!-- Dropdown options will be dynamically added here -->
                        </ul>
                    </div>
                </div>
                <div class="form-group">
                    <label for="start_date" class="sr-only">From</label>
                    <input type="date" name="start_date" id="start_date" class="form-control">
                </div>
                <div class="form-group">
                    <label for="end_date" class="sr-only">Until</label>
                    <input type="date" name="end_date" id="end_date" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Search for cars</button>
            </form>
        </div>
    </section>

    {{-- Section Footer --}}
    <section class="section_footer">
        @include('partials.footer')
    </section>

    @if (session('status'))
        <script>
            window.addEventListener('load', function() {
                notifier.success('{{ session('status') }}')
            });
        </script>
    @endif
@endsection

<style>
    /* Add your CSS styles here */
    .dropdown-menu {
        display: none;
        position: absolute;
        background-color: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        padding: 8px;
        z-index: 1000;
    }

    .dropdown-menu ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .dropdown-menu ul li {
        cursor: pointer;
        padding: 8px 0;
    }

    .dropdown-menu ul li:hover {
        background-color: #f5f5f5;
    }

    .disabled {
        color: #999;
        pointer-events: none;
        cursor: default;
    }

    .icon {
        margin-right: 5px;
        font-size: 1.2em;
    }
   
}

</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    var input = document.getElementById('location');
    var dropdown = document.getElementById('locationDropdown');

    // Function to set the value of the input field
    function setInputValue(value) {
        input.value = value;
        dropdown.style.display = 'none'; // Hide the dropdown menu
    }

    // Show the dropdown menu when the input field is focused
    input.addEventListener('focus', function() {
        dropdown.style.display = 'block';
    });

    // Hide the dropdown menu when the input field loses focus
    input.addEventListener('blur', function() {
        // Delay hiding the dropdown menu to allow the click event to register
        setTimeout(function() {
            dropdown.style.display = 'none';
        }, 200);
    });

    // Populate the dropdown menu with location suggestions
    function populateDropdown(predictions) {
        dropdown.innerHTML = ''; // Clear existing dropdown options
        predictions.forEach(function(prediction) {
            var option = document.createElement('li');
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'true');
            option.setAttribute('data-value', prediction.description);
            option.innerText = prediction.description;
            dropdown.appendChild(option);
        });
    }

    // Set up Autocomplete for the input field
    var autocomplete = new google.maps.places.Autocomplete(input);
    
    // Disable the default Google Places autocomplete dropdown
    autocomplete.setOptions({ suppressMarkers: true, suppressInfoWindows: true });

    autocomplete.addListener('place_changed', function() {
        var place = autocomplete.getPlace();
        if (!place.geometry) {
            return; // No place details available
        }
        // Extract address components from the place
        var addressComponents = place.address_components;
        // Add each address component as an option in the dropdown
        addressComponents.forEach(function(component) {
            var option = document.createElement('li');
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'true');
            option.setAttribute('data-value', component.long_name);
            option.innerText = component.long_name;
            dropdown.appendChild(option);
        });
    });

    // Listen for input event to fetch predictions
    input.addEventListener('input', function() {
        var inputText = input.value;
        if (inputText.length > 0) {
            var service = new google.maps.places.AutocompleteService();
            service.getPlacePredictions({
                input: inputText
            }, function(predictions, status) {
                if (status === google.maps.places.PlacesServiceStatus.OK) {
                    populateDropdown(predictions);
                } else {
                    dropdown.innerHTML = ''; // Clear dropdown if no predictions
                }
            });
        } else {
            dropdown.innerHTML = ''; // Clear dropdown if input is empty
        }
    });

    // Hide the dropdown menu when a suggestion is clicked and set the input value
    dropdown.addEventListener('click', function(event) {
        if (event.target.tagName === 'LI') {
            var selectedValue = event.target.getAttribute('data-value');
            input.value = selectedValue;
        }
    });
});

</script>
