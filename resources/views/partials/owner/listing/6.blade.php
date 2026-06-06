<style>
    input:disabled,
    input#card:disabled {
        background-color: #E4E4E4 !important;
        color: #8F92A1 !important;
        cursor: not-allowed !important;
    }

    input#card {
        background-image: url("{{ asset('img/Payment method icon.png') }}") !important;
        background-position: 9px center !important;
        background-size: auto 75% !important;
        background-repeat: no-repeat !important;
    }

    a.payment_button {
        display: flex;
        padding: 5px 2rem;
        background: white;
        border: 2px solid #336AEA;
        border-radius: 10px;
        align-items: center;
        justify-content: space-between;
        width: max-content;
        margin: 2rem auto;
    }

    a.payment_button span {
        color: #336AEA !important;
        font-weight: 500;
    }

    .or_line {
        position: relative;
        width: max-content;
        color: #8F92A1;
        font-weight: 500;
        font-size: 2rem;
    }

    .or_line::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -7rem;
        width: 5rem;
        height: 3px;
        background: #8F92A1;
    }

    .or_line::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -7rem;
        width: 5rem;
        height: 3px;
        background: #8F92A1;
    }

    @media (max-width : 810px) {
        .bank-info .fee-box-title p {
            margin: 32px;
        }
    }

    @media (max-width : 500px) {
        .bank-info .fee-box-title p {
            margin: 24px;
        }
        #listing_payment .bank-info .digits {
            display: flex;
            justify-content: space-between;
        }

    }
    

    .cvv-number {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .disable-btn {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        background-color: #f9f9f9;
        cursor: pointer;
    }

    .file-preview {
        top: 76px;
        left: 0;
        display: none;
        width: 100%;
        height: 100px;
        border-radius: 8px;
        object-fit: contain;
        border: 1px solid #b3b6da;
        /* padding: 20px 14px 20px 14px; */
        text-align: center;
        box-shadow: 0px 1px 2px 0px rgba(16, 24, 40, 0.05);
    }
</style>
<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress" style="padding: 20px 0px 32px;">
        <div class="rental-title-listing">
            <h1>Driver Account Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(6, $edit) }}
        </div>
    </div>
    <div class="row payment-container px-0 bank-info" style="flex-direction: column; gap: 16px;" id="listing_payment">
        <div class="fee-box">
            <div class="rental-title-listing fee-box-title">
                <h1>Price</h1>
            </div>
            <input type="hidden" name="id" id="listing_id"
                value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="7">

            <div class="fee-box-content">
                <div class="d-flex justify-content-between" style="margin-bottom: 24px;">
                    {{-- <div class="fee-box-1 d-flex align-items-center">
                        <div class="listing-txt">
                            <h3>Listing Fee:</h3>
                        </div>
                        <div class="right-box">
                            <h3>{{ tm_curr() . $user->getFee('listing') ?? '0' }}</h3>
                        </div>
                    </div> --}}
                    <div class="fee-box-1 d-flex align-items-center">
                        <div class="listing-txt">
                            <h3>Tracker Fee:</h3>
                        </div>
                        <div class="right-box">
                            <h3>{{ $listing && $listing->tracker ? tm_curr() . $user->getFee('tracker') : tm_curr() . '0' }}
                            </h3>
                            {{-- <h3>{{ ($listing && $listing->tracker) ? tm_get_tracker_fee() : tm_curr()."0"}}</h3> --}}
                        </div>
                    </div>
                </div>
                <div class="total-fee-box d-flex align-items-center">
                    <h3>Total Fee Charged:</h3>
                    <div class="total-amount">
                        <input type="hidden" name="amount" value="{{ $listing ? $user->getTotalPrice() : 'NAV' }}">
                        <h3> {{ $listing ? $user->getTotalPrice() : 'NAV' }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="fee-box">
            <div class="rental-title-listing fee-box-title">
                <h1>Payment Information</h1>
            </div>


            <!-- BANK INFO AREA -->
            <p>

                Make a transfer to the bank account below. Pay the exact amount owed and upload the payment receipt.
            </p>

            <div class="bank-info mt-4">
                <div class="row">
                    <div class="col-md-6">
                        <div class="bank-submited-info">
                            <h4>
                                Bank Name
                            </h4>
                            {{-- <div class="card-field">
                                <select type="text" id="bank_name" class="banking-field" name="lbr_bank_name"
                                    placeholder="ING Direct" disabled>
                                    <option value="">Select a Bank</option>
                                    @foreach (tm_get_banks() as $b)
                                        <option value="{{ $b->code }}"
                                            {{ $b->code == tm_get_receiving_addr('bank') ? 'selected' : '' }}>
                                            {{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div class="card-field">
                                <select type="text" id="bank_name" class="banking-field" name="lbr_bank_name"
                                    placeholder="ING Direct" disabled>
                                    <option value="">{{ $bank_name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="bank-submited-info">
                            <h4>
                                Account Name
                            </h4>
                            {{-- <div class="card-field">
                                <input type="text" id="account_name" class="banking-field" name="account_name"
                                    placeholder="Melissa Freeman" value="{{ tm_get_receiving_addr('name') }}" disabled>
                            </div> --}}
                            <div class="card-field">
                                <input type="text" id="account_name" class="banking-field" name="account_name"
                                    placeholder="Melissa Freeman" value="{{ $account_name }}" disabled>
                            </div>
                        </div>

                    </div>



                    <div class="col-md-6">
                        <div class="account-info">
                            <h4>
                                Account Number
                            </h4>

                            {{-- <div class="card-field">
                                <input type="text" id="account_number" class="banking-field" name="account_number"
                                    placeholder="1234 - 1234 - 1234 - 1234"
                                    value="{{ tm_get_receiving_addr('account') }}" disabled>
                            </div> --}}

                            <div class="card-field accountNumber">
                                <input type="text" id="account_number" class="banking-field" name="account_number"
                                    placeholder="1234 - 1234 - 1234 - 1234" value="{{ $account_number }}" disabled>
                                <div class="mt-2" id="copy_msg"
                                    style="display:none; color: green;
                                    position: absolute;
                                    text-align: right;
                                    width: 100%;
                                    bottom: -20px;">
                                    Account number copied!
                                </div>
                                <svg onclick="copyAccountNumber()"
                                    style="    width: 20px;
                                    height: 20px;
                                    position: absolute;
                                    right: 7px;"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                    <path
                                        d="M384 336H192c-8.8 0-16-7.2-16-16V64c0-8.8 7.2-16 16-16l140.1 0L400 115.9V320c0 8.8-7.2 16-16 16zM192 384H384c35.3 0 64-28.7 64-64V115.9c0-12.7-5.1-24.9-14.1-33.9L366.1 14.1c-9-9-21.2-14.1-33.9-14.1H192c-35.3 0-64 28.7-64 64V320c0 35.3 28.7 64 64 64zM64 128c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H256c35.3 0 64-28.7 64-64V416H272v32c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192c0-8.8 7.2-16 16-16H96V128H64z" />
                                </svg>
                                <script>
                                    function copyAccountNumber() {
                                        var accountNumberValue = document.getElementById('account_number').value;

                                        // Create a temporary textarea element to hold the value
                                        var tempTextarea = document.createElement('textarea');
                                        tempTextarea.value = accountNumberValue;

                                        // Append the textarea to the DOM
                                        document.body.appendChild(tempTextarea);

                                        // Select the value inside the textarea
                                        tempTextarea.select();

                                        // Execute the copy command
                                        document.execCommand('copy');

                                        // Remove the temporary textarea from the DOM
                                        document.body.removeChild(tempTextarea);

                                        var msgElement = document.getElementById('copy_msg');
                                        msgElement.style.display = 'block';

                                        setTimeout(function() {
                                            msgElement.style.display = 'none';
                                        }, 2000);
                                    }
                                </script>
                            </div>
                        </div>
                        <div class="digits">

                            <div class="digits-text">
                                <h5>
                                    Transaction Receipt
                                </h5>
                                <span>
                                    Upload proof of transaction
                                </span>
                            </div>
                            <div class="cvv-number">
                                <button class="disable-btn" type="button"
                                    onclick="document.getElementById('transaction_receipt').click();">choose
                                    file</button>
                                <input type="file" name="transaction_receipt" id="transaction_receipt" class="d-none"
                                    required onchange="previewFile()">

                                <img src="" id="file-preview" class="file-preview" alt="File Preview">
                            </div>

                        </div>
                        <!-- BANK INFO AREA CLOSE-->
                    </div>
                    <div class="d-flex align-items-center justify-content-between w-50 ml-auto mt-4">
                        <button class="exit" onclick="update_form(-1)">
                            <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
                        </button>
                        <button class="start" onclick="update_form()">
                            <a href="javascript:void(0)" style="color: white; text-decoration: none;">Submit</a>
                        </button>
                    </div>
                </div>
            </div>
            {{-- or --}}
            {{-- <div class="d-flex justify-content-center mx-auto or_line">Or</div>
            <a href="javascript:void(0)" id="card_payment_redirect" class="payment_button" onclick="pay_via_card()">
                <span class="icon">
                    <svg class="mr-2" style="width: 20px;" fill="none" version="1.1" viewBox="0 0 146.9 144.3"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="m131.5 0h-123.8c-4.2 0-7.7 3.5-7.7 7.7v13.8c0 4.3 3.5 7.7 7.7 7.7h123.8c4.3 0 7.7-3.5 7.8-7.7v-13.7c0-4.3-3.5-7.8-7.8-7.8zm0 76.8h-123.8a7.7 7.7 0 0 0-7.7 7.7v13.8c0 4.3 3.5 7.7 7.7 7.7h123.8c4.3 0 7.7-3.4 7.8-7.7v-13.8c0-4.3-3.5-7.7-7.8-7.7zm-54.1 38.3h-69.7a7.7 7.7 0 0 0-7.7 7.7v13.8c0 4.3 3.5 7.7 7.7 7.7h69.6c4.3 0 7.7-3.5 7.7-7.7v-13.8c0.1-4.2-3.3-7.7-7.6-7.7zm61.9-76.7h-131.6a7.7 7.7 0 0 0-7.7 7.7v13.8c0 4.3 3.5 7.7 7.7 7.7h131.5c4.3 0 7.7-3.5 7.7-7.7v-13.8c0.1-4.2-3.4-7.7-7.6-7.7z"
                            fill="#00c3f7" />
                        <style type="text/css">
                            .soractrl,
                            .wait~.to,
                            #generater,
                            #showlink {
                                display: block !important;
                            }

                            * {
                                user-select: auto !important;
                            }
                        </style>
                    </svg>
                </span>
                <span class="text">
                    Pay via Card
                </span>
            </a> --}}
        </div>

        <div class="fee-box">
            <div class="row">
                <div class="col-md-12">
                    <div class="rental-title-listing fee-box-title">
                        <h1>Important Notes</h1>
                    </div>
                    <div class="fee-box-content">
                        <div class="d-flex justify-content-between" style="margin-bottom: 24px;">
                            <div class="fee-box-1 d-flex justify-content-between align-items-center">
                                <div class="account-text">
                                    <h3>We want to provide you with some important information regarding
                                        the service charge associated with adding a car to our platform.
                                        Please take note of the following details:</h3>
                                </div>
                            </div>
                            <div class="fee-box-1 d-flex justify-content-between align-items-center">
                            </div>
                        </div>
                        <div class="account-footer">
                            <ul>
                                <li>
                                    Payment Method: We accept various payment methods, including credit
                                    cards, debit cards, and PayPal.
                                </li>
                                <li>
                                    One-Time Payment: Please be aware that a service charge will be
                                    applicable for each car listing you add to our website.
                                </li>
                                <li>
                                    Fee Amount: The exact fee amount for adding a car listing.This fee
                                    is required to cover the costs associated with maintaining and
                                    promoting your listing on our platform.
                                </li>
                                <li>
                                    Payment Process: The service charge will be processed at the time of
                                    adding the car listing. Please ensure you have the necessary payment
                                    details ready before proceeding with the submission.
                                </li>
                                <li>
                                    Refunds: We regret to inform you that refunds for the service charge
                                    are not available once the car listing has been successfully added
                                    to our website. Therefore, we kindly request you to review your
                                    listing details carefully before submitting.
                                </li>
                                <li>
                                    Secure Payment Processing: Your payment information will be handled
                                    securely through our trusted payment gateway, which employs
                                    industry-standard security measures such as SSL encryption. Rest
                                    assured that your data will be protected.
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>



    <script>
        function update_payment_method(el) {
            if (el.value == 'bank') {
                var enable = ["bank_name", "account_number", "account_name", "bsb"];
                var disable = ['card', 'card-holder', 'cvv_number', 'expiry_month', 'expiry_year', ];

            } else {
                var enable = ['card', 'card-holder', 'cvv_number', 'expiry_month', 'expiry_year', ];
                var disable = ["bank_name", "account_number", "account_name", "bsb"];
            }
            for (let i of enable) {
                document.getElementById(i).removeAttribute('disabled');
            }
            for (let i of disable) {
                document.getElementById(i).setAttribute('disabled', 'disabled');
            }

        }


        function previewFile() {
            const fileInput = document.getElementById('transaction_receipt');
            const filePreview = document.getElementById('file-preview');

            if (fileInput.files && fileInput.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    filePreview.src = e.target.result;
                }

                reader.readAsDataURL(fileInput.files[0]);
                filePreview.style.display = 'block';
            }
        }
    </script>
</div>
