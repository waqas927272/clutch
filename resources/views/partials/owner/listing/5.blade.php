<style>
    input {
        height: 46px;
        border-radius: 10px;
        border: 1px solid #B3B6DA;
        padding: 0 10px;
    }

    output.image_display {
        position: relative;
    }

    output.image_display input {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        display: block;
    }
</style>
<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing doc-top" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Listing Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(5, $edit) }}
        </div>
    </div>

    <div class="rentals-main-listing2" id="listing_documents">
        <div class="rental-title-listing">
            <h1>Upload Documents</h1>
        </div>
        <input type="hidden" name="id" id="listing_id"
            value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
        <input type="hidden" name="step" id="listing_step" autocomplete="off" value="5">

        <div class="rental-title-listing protection-plan-title mt-5">
            <h1>Vehicle Registration</h1>
        </div>
        <div class="premium-text doc-content">
            <output class="image_display"
                style="background-image:url({{ $listing && $listing->registration_file ? asset($listing->registration_file->file) : '' }})">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                    fill="none">
                    <path
                        d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                        fill="#336AEA" />
                </svg>
                <label for="registration">
                    Add Image
                    <input id="registration" type="file" name="registration" onchange="update_image(this)" />
                </label>
            </output>
            <div class="calendar">
                <h1>Expiration Date</h1>
                <input type="date" id="registration_expiry" name="registration_expiry"
                    value="{{ $listing ? $listing->registration_expiry : '' }}">
            </div>


        </div>
        <div class="rental-title-listing protection-plan-title">
            <h1>Proof of Ownership</h1>
        </div>
        <div class="premium-text doc-content">
            <output class="image_display"
                style="background-image:url({{ $listing && $listing->owner_address_file ? asset($listing->owner_address_file->file) : '' }})">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                    fill="none">
                    <path
                        d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                        fill="#336AEA" />
                </svg>
                <label for="owner_address">
                    Add Image
                    <input id="owner_address" type="file" name="owner_address" onchange="update_image(this)" />
                </label>
            </output>
        </div>
        <div class="rental-title-listing protection-plan-title">
            <h1>Owner’s ID</h1>
        </div>
        <div class="premium-text doc-content">
            <output class="image_display"
                style="background-image:url({{ $listing && $listing->owner_id_file ? asset($listing->owner_id_file->file) : '' }})">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                    fill="none">
                    <path
                        d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                        fill="#336AEA" />
                </svg>
                <label for="owner_id">
                    Add Image
                    <input id="owner_id" type="file" name="owner_id" onchange="update_image(this)" />
                </label>
            </output>

            <div>
                {{-- <div class="">
                    <h1>Expiration Date</h1>
                    <input type="date" id="owner_id_expiry" name="owner_id_expiry"
                        value="{{ $listing ? $listing->owner_id_expiry : '' }}">
                </div> --}}
                <div class="" style="margin-top: -7rem">
                    <h1>NIN (ID number)</h1>
                    <input type="text" id="nin_number" name="nin_number" placeholder="NIN (ID number)"
                        value="{{ $listing ? $listing->nin_number : '' }}" maxlength="13">
                </div>
            </div>


        </div>
        <div class="rental-title-listing protection-plan-title">
            <h1>Proof Of Address</h1>
        </div>
        <div class="premium-text doc-content">
            <output class="image_display"
                style="background-image:url({{ $listing && $listing->owner_address_prof_file ? asset($listing->owner_address_prof_file->file) : '' }})">
                <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42"
                    fill="none">
                    <path
                        d="M6 34L16 24L19.76 27.76C18.66 29.58 18 31.72 18 34H6ZM12 17C12 15.34 10.66 14 9 14C7.34 14 6 15.34 6 17C6 18.66 7.34 20 9 20C10.66 20 12 18.66 12 17ZM18.18 36H4V4H18V14H28V22.18C28.66 22.08 29.32 22 30 22C30.68 22 31.34 22.08 32 22.18V12L20 0H4C2.93913 0 1.92172 0.421427 1.17157 1.17157C0.421427 1.92172 0 2.93913 0 4V36C0 38.22 1.78 40 4 40H19.62C18.92 38.78 18.42 37.44 18.18 36ZM28 26V32H22V36H28V42H32V36H38V32H32V26H28Z"
                        fill="#336AEA" />
                </svg>
                <label for="owner_address_prof">
                    Add Image
                    <input id="owner_address_prof" type="file" name="owner_address_prof"
                        onchange="update_image(this)" />
                </label>
            </output>
        </div>
        <div class="d-flex align-items-center justify-content-between">
            <button class="exit" onclick="update_form(-1)">
                <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
            </button>

            <button class="start" onclick="update_form()">
                <a href="javascript:void(0)" style="color: white; text-decoration: none;">{{ $edit_btn }}</a>
            </button>
        </div>
    </div>


    <!-- HELPFULL CONTENT  -->
    <div class="rentals-main-listing3 pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box tips">
                <h1>Upload your vehicle registration document.</h1>
                <p>
                    Upload the image of Vehicle Registration from the Document of the Vehicle.
                </p>
            </div>
            <div class="helpful-box tips">
                <h1>Upload your proof of ownership document.</h1>
                <p>
                    Upload the image of the page where the owner name has been written in the document of the
                    Vehicle.
                </p>
            </div>
            <div class="helpful-box tips">
                <h1>Upload any form of Identification. (ID and vehicle documents must have matching names.).</h1>
                <p>
                    Upload the Image of the ID card to match the ownership (mentioned in the documents of the
                    vehicle)
                </p>
            </div>
            <div class="helpful-box tips">
                <h1> Upload a document with your name and house address. Eg. Utility bill. </h1>
                <p>
                    Upload image of any document in which your name and your address is mentioned.
                </p>
            </div>
        </div>
    </div>
    <!-- HELPFULL CONTENT END -->


    <script>
        var registration = document.querySelector('#registration');
        var owner_id = document.querySelector('#owner_id');
        var owner_address = document.querySelector('#owner_address');
        var owner_address_prof = document.querySelector('#owner_address_prof');

        function update_image(f) {
            var p = f;
            while (p.tagName != 'OUTPUT') {
                p = p.parentElement;
            }
            console.log(f.files)
            getBase64(f.files[0]).then((b) => {
                p.style.backgroundImage = `url(${b})`;
            });
        }

        function populate_gallery() {
            var imgs = imagesInput.files;
            var html = '';
            var total = imgs.length;
            var done = 0;
            for (let i of imgs) {
                getBase64(i).then(
                    b => {
                        gallery.innerHTML = gallery.innerHTML + `<img src="${b}" alt="" class="image_display">`;
                    }
                );
            }
        }
    </script>
</div>
