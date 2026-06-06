<style>
      .page.profile .payment_information~.submit_row .right {
            display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: center;
        }
    @media screen and (max-width : 768px) {

        .stepper .step .text {
            position: absolute;
            top: -34px;
            width: max-content;
        }

        .stepper .step:nth-child(2n) .text {
            position: static;
        }

        .stepper .step.complete .text {
            color: #336AEA;
        }

        .page.profile .account_verification .account_status .faint_text {
            padding-left: 20px;
            margin-bottom: 58px;
        }

        .account_status .card_body {
            position: relative
        }

        .page.profile .total_amount {
            left: 0;
        }

        .card .card_body {
            padding: 20px 0;
        }

        .page.profile .account_verification .card_head {
            background: #336AEA !important;
            padding: 12px !important;
            text-align: center !important;
            color: white !important;
            font-size: 18px;
        }

        body .account_status .card_body {
            padding-top: 20px;
        }

        .page.profile .total_amount {
            top: 245px;
        }

        .page.profile .account_verification .submit_row {
            margin-top: 40px;
        }

        .page.profile .account_verification .submit_row label {
            line-height: 18px;
            margin-left: 10px
        }

      

        .page.profile .account_verification .submit_row .right a {
            font-size: 16px;
            line-height: 18px;
            padding: 17px 27px;
            max-width: 132px;
        }

        .page.profile .account_verification .submit_row .right .secondary_button {
            background: none;
            color: #336AEA;
            border: 1px solid #336AEA;
        }

        .payment_option_1 {
            margin-bottom: 15px;
        }
    }

    @media screen and (max-width : 450px) {
        .stepper .step:first-child {
            width: 92px;
        }

        .stepper .step {
            position: relative;
            width: 70px;
        }

        .stepper .step.complete:not(:first-child)::before {
            width: 70px;
        }

        .page.profile .account_verification .card_head {
            justify-content: center;
        }
    }
</style>
<div class="card account_status m-0">
    <div class="card_head">
        Driver Account Status
    </div>
    <div class="card_body">
        <div class="faint_text">
            Step 2 complete: Background check!
        </div>
        {{ tm_stepper($step) }}

        {{-- Total Amount row --}}
        <div class="total_amount">
            <label for="amount">Total Amount:</label>
            <input type="hidden" name="amount" value="{{ get_otp_amount() }}">
            <div id="amount">{{ get_otp_amount() }}</div>
        </div>

        {{-- Payment information section --}}
        <section class="payment_information">
            <div class="section_title">Payment Information</div>
            <hr class="section_separator">
            {{-- option 1 --}}
            <div class="payment_option payment_option_1">
                <!-- <div class="option_title">
                    <div class="radio" data-radio-id="1" data-radio-value="card" data-callback="payment_option">
                    </div>
                    <div class="text">Card Information</div>
                </div> -->
                <hr class="section_separator">
                <div class="option" id="option_card">
                    
                    <div class="block card_number">
                        <label for="card_number">Card Number</label>
                        <div class="subtext">Enter the 16-digit card number on the card </div>
                        <input type="text" class="input" name="card_number" value="{{ $d_card_number }}"
                            id="card_number" placeholder="1234 - 1234 - 1234 - 1234">
                    </div>
                    <div class="block card_name">
                        <label for="card_name">Card Holder Name</label>
                        <div class="subtext">Enter the name on card </div>
                        <input type="text" class="input" name="card_name" value="{{ $d_card_name }}" id="card_name"
                            placeholder="Olivia Rhye">
                    </div>

                    <div class="block cvv">
                        <div class="left">
                            <label for="cvv">CVV Number</label>
                            <div class="subtext">Enter the 3-digit number on card </div>
                        </div>
                        <div class="right">
                            <input type="text" class="input" name="cvv" value="{{ $d_cvv }}"
                                id="cvv" placeholder="327">
                        </div>
                    </div>

                    <div class="block expiry">
                        <div class="left">
                            <label for="expiry">Expiry Date</label>
                            <div class="subtext">Enter the 3-digit number on card </div>
                        </div>
                        <div class="input_wrapper right">
                            <input type="text" class="input" name="expiry_month" value="{{ $d_expiry_month }}"
                                id="expiry_month" placeholder="02">
                            /
                            <input type="text" class="input" name="expiry_year" value="{{ $d_expiry_year }}"
                                id="expiry_year" placeholder="22">
                        </div>
                    </div>

                </div>
            </div>

            {{-- option 2 --}}
            <div class="payment_option payment_option_2">
                <input type="hidden" name="card_radio" id="card_radio">
                <input type="hidden" name="card_radio" id="bank_radio">
                <div class="option_title" >
                    <div class="radio" data-radio-id="1" data-radio-value="bank" data-callback="payment_option"></div>
                    <div class="text">Bank Transfer</div>
                </div>
                <hr class="section_separator">
                <div class="option" id="option_bank">
                    <p>Make a transfer to the bank account below. Pay the exact amount owed and upload the payment receipt.
                    </p>
                    <div class="block bank_name">
                        <label for="bank_name">Bank Name</label>
                        {{-- <div class="subtext">Enter the bank name</div> --}}
                        <input type="text" name="bank_name" value="{{ $bank_details->bank_name }}" id="bank_name"
                            placeholder="1234 - 1234 - 1234 - 1234" disabled>
                    </div>
                    <div class="block account_number" style="position : relative">
                        <label for="account_number">Account Number</label>
                        {{-- <div class="subtext">Enter the 16-digit card number on the card </div> --}}
                        <input type="text" name="account_number" value="{{ $bank_details->account_number }}"
                            id="account_number" placeholder="Olivia Rhye" disabled>
                        <div class="mt-2" id="copy_msg" style="    position: absolute;
                        bottom: -25px; display:none; color: green; text-align: right;">Account number copied!
                        </div>
                        <svg style="    width: 20px;
                        height: 20px;
                        position: absolute;    top: 56px;
                        right: 7px;"
                            onclick="copyAccountNumber()" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 448 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                            <path
                                d="M384 336H192c-8.8 0-16-7.2-16-16V64c0-8.8 7.2-16 16-16l140.1 0L400 115.9V320c0 8.8-7.2 16-16 16zM192 384H384c35.3 0 64-28.7 64-64V115.9c0-12.7-5.1-24.9-14.1-33.9L366.1 14.1c-9-9-21.2-14.1-33.9-14.1H192c-35.3 0-64 28.7-64 64V320c0 35.3 28.7 64 64 64zM64 128c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H256c35.3 0 64-28.7 64-64V416H272v32c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192c0-8.8 7.2-16 16-16H96V128H64z" />
                        </svg>
                    </div>

                    <div class="block account_name">
                        <label for="account_name">Account Name</label>
                        {{-- <div class="subtext">Enter the account name</div> --}}
                        <input type="text" name="account_name" value="{{ $bank_details->account_name }}"
                            id="account_name" placeholder="Olivia Rhye" disabled>
                    </div>

                    {{-- <div class="block bsb">
                        <label for="expiry">BSB</label>
                        <div class="subtext">Enter the bsb number</div>
                        <input type="text" name="bsb" value="{{ $d_bsb }}" id="bsb"
                            placeholder="000000">
                    </div> --}}

                    <div class="block receipt">
                        <div class="left">
                            <label for="bank_receipt">Upload Bank Receipt</label>
                            <div class="subtext">Browse to select receipt/invoice</div>
                            <input type="file" name="bank_receipt" id="bank_receipt" class="d-none"
                                onchange="this.files[0] ? document.querySelector('#bank_receipt_file_name').innerHTML = this.files[0].name : void(0)">
                        </div>
                        <div class="right">
                            <a href="javascript:void(0)" onclick="document.querySelector('#bank_receipt').click()"
                                class="button primary_button radio_status">Choose File</a>
                        </div>
                        <span id="bank_receipt_file_name" class="w-100"></span>
                    </div>

                </div>
            </div>

        </section>



        <div class="submit_row">
            <div class="left">
                <div class="check_wrap">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">I agree to <a href="#">Clutch Terms of Service</a></label>
                </div>
            </div>
            <div class="right">
                <a href="{{ route('driver.profile', ['step' => 2]) }}" class="submit secondary_button">Back</a>
                <a href="javascript:void(0)" class="submit primary_button"
                    onclick="this.validate('profile_step_3')">Submit</a>

            </div>
        </div>
        <input type="hidden" name="payment_option" id="payment_option"
            value="{{ $d_payment_option == 'bank' ? 'bank' : 'card' }}">
        {{-- end of Card Body --}}
    </div>
</div>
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



    function payment_option(el, status, value) {
        while (!el.classList.contains('payment_option')) {
            el = el.parentElement;
        }

        for (let i of el.querySelectorAll('.input')) {
            i.disabled = !status;
        }
        for (let i of el.querySelectorAll('.radio_status')) {
            if (status) {
                i.classList.remove('disabled');
            } else {
                i.classList.add('disabled');
            }
        }

        document.querySelector('#payment_option').value = el.querySelector('.radio').dataset.radioValue;
    }

    function showPaymentMethod(value) {
        // Check which payment option is selected and show/hide corresponding elements
        if (value == 'card') {
            document.getElementById('option_card').classList.remove('d-none');
            document.getElementById('option_bank').classList.add('d-none');
        } else {
            document.getElementById('option_card').classList.add('d-none');
            document.getElementById('option_bank').classList.remove('d-none');
        }

        // Uncheck both radio buttons

    }
</script>
