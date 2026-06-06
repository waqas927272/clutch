<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Listing Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(0, $edit) }}
        </div>
    </div>


    <div class="rentals-main-listing2 responsive-screen" id="listing_getting_started">
        <div class="rental-title-listing">
            <h1>Getting Started</h1>
        </div>
        <div class="box-content">
            <input type="hidden" name="id" id="listing_id" value="{{ (isset($listing) && $listing) ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="0">

            <ol>
                <li>Basic car information (Reg No., Make, Model, Year, Color)</li>
                <li>Images of the car</li>
            </ol>
            <h1>What you'll need eventually</h1>
            <ol>
                <li>Upload your vehicle registration document.</li>
                <li>Upload your proof of ownership document.</li>
                <li>Upload any form of Identification. (ID and vehicle documents must have matching names.).</li>
                <li>Upload a 4document with your name and house address. Ex. Utility bill.</li>
            </ol>
            <div class="d-flex align-items-center justify-content-between">
                <button class="exit" style="text-decoration: none;">Exit</button>
                <button class="start" style="color: white; text-decoration: none;" onclick="update_form()">Start</button>
            </div>
        </div>
    </div>


    <div class="rentals-main-listing3 responsive-screen pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box">
                <h1>ID, Address and Registration</h1>
                <p>We will need proof of these documents before your listing becomes live. We can stage
                    these cars without these documents for now, but we suggest submitting everything if
                you have it.</p>
            </div>
            <div class="helpful-box">
                <h1>What does my state require?</h1>
                <p>All the documents are mandatory to upload to authorize your listing </p>
                <!--<p>Learn more about how your car qualifies for clutch and what documents
                    your state requires <span> <a href="#">here</a> </span></p>-->
                </div>
                <div class="helpful-box">
                    <h1>Thinking about a GPS tracker?</h1>
                    <p>Tracking your car will give you the peace of mind that you need.</p>
                <!--<p>Tracking your car will give you the peace of mind that you need. Check out our
                        partner PassTime GPS <span> <a href="#">Passtime GPS</a> </span></p>-->
                    </div>
                </div>
            </div>

        </div>
