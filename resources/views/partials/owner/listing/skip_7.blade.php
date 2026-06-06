<div class="row align-items-start" style="gap: 16px;">
    {{-- < div class="rentals-main-listing listing-96-width"> --}}
    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Driver Account Status</h1>
        </div>
        <div class="rental-items">

            {{ tm_listing_stepper(7, $edit) }}
        </div>
    </div>
    <div class="rentals-main-listing2" id="listing_tracker">
        <div class="rental-title-listing">
            <h1>Add Tracker</h1>
        </div>
        <div class="tracker-text">
            <h1>
                do you need a tracker?
            </h1>
            <div class="tracker-price">
                <h2>
                    Tracker Installation Price:
                </h2>
                <span>
                    {{ tm_curr() }} <p class="tracker-price-span">{{ $listing && $listing->tracker ? '7.3' : 0}}</p>
                </span>
            </div>
            <input type="hidden" name="id" id="listing_id"
                value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="7">

            <div class="tracker-add">
                <div class="form-check pl-2 pull-right">
                    <input class="form-check-input" type="radio" name="tracker" id="tracker1"
                        onchange="updateTracker(1)" value="1" {{ $listing && $listing->tracker ? 'checked' : '' }}>
                    <h1>Yes</h1>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tracker" id="tracker2"
                        onchange="updateTracker(0)" value="0"
                        {{ $listing && !$listing->tracker ? 'checked' : '' }}>
                    <h1>No</h1>
                </div>
            </div>
        </div>



        <div class="d-flex align-items-center justify-content-between">
            <button class="exit" onclick="update_form(-1)">
                <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
            </button>
            <button class="start" onclick="update_form()">
                <a href="javascript:void(0)" style="color: white; text-decoration: none;">Continue</a>
            </button>
        </div>
    </div>
    <!-- HELPFULL SECTION -->

    <div class="rentals-main-listing3 pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box tips">
                <h1>Don't have these?</h1>
                <p>
                    No problem. Just let us know by checking the box and you can add these in later.
                </p>
            </div>
            <div class="helpful-box tips">
                <h1>Don't have these?</h1>
                <p>
                    No problem. Just let us know by checking the box and you can add these in later.
                </p>
            </div>
            <div class="helpful-box tips">
                <h1>Don't have these?</h1>
                <p>
                    No problem. Just let us know by checking the box and you can add these in later.
                </p>
            </div>
        </div>
    </div>

    <!-- HELPFULL SECTION END -->

</div>
<script>
    function updateTracker(val) {
        if (val == 1) {
            $('.tracker-price-span').text('7.3');
        } else {
            $('.tracker-price-span').text('0');
        }
    };
</script>
