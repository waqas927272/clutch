@extends('layouts.driver')

@section('content')
    <style>
        input[type="radio"] {}

        .reservationsPay.page.profile .payment_information .payment_option .option .block.receipt .left {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .reservationsPay.page.profile.dashboard.article-container {
            padding-left: 400px;
            padding-top: 128px;
        }
        @media (max-width : 768px){
            .reservationsPay.page.profile .total_amount {
                top: 158px !important;
            }
            .reservationsPay.page.profile .payment_information .section_title{
                padding-left: 15px;
                padding-right: 15px;
            }
            .reservationsPay.page.profile .total_amount #amount{
                text-align: right;
            }
        }
        @media (max-width : 500px){
            .page.profile .payment_information .section_title{
                margin-bottom: 120px;
                margin-top: 20px !important;
            }
            .page.profile .total_amount #amount{
                font-size: 30px !important
            }
            .reservationsPay.page.profile .total_amount {
                top: 212px !important;
            }
        }
        @media (max-width : 450px){
            .reservationsPay.page.profile .payment_information .payment_option{
                padding: 0 !important
            }
            .reservationsPay.page.profile .payment_information .section_title{    
                color: #336AEA !important;
            }
        }
    </style>
    <div class="page driver reservationsPay dashboard profile article-container profile-article m-0">
        <div class="card account_status m-0" style="width: 100%;">
            <div class="card_head">
                Rental Payment
            </div>
            <form action="{{ route('driver.order.payment-process') }}" method="POST" class="card_body payment-form"
                enctype="multipart/form-data">
                @csrf
                {{-- Total Amount row --}}
                <div class="total_amount">
                    <label for="amount">Total Amount:</label>
                    <div id="amount">{{ $order->getEarning() }}</div>
                    <input type="hidden" name="amount" value="{{ $order->getEarning() }}">
                </div>

                @if ($order->timeframe == 'indefinite')
                    <p class="text-danger">Your period is indefinite you must pay 1 week in advance.</p>
                @endif

                {{-- Payment information section --}}
                <section class="payment_information">
                    <div class="section_title">Payment Informations</div>
                    <hr class="section_separator">
                    {{-- option 1 --}}
                    {{-- <div class="payment_option payment_option_1">
                    <div class="option_title"><div class="radio default" data-radio-id="1" data-radio-value="card" data-callback="payment_option"></div> <div class="text">Card Information</div></div>
                    <hr class="section_separator">
                    <div class="option">
                        <div class="block card_number">
                            <label for="card_number">Card Number</label>
                            <div class="subtext">Enter the 16-digit card number on the card  </div>
                            <input type="text" name="card_number" id="card_number" placeholder="1234 - 1234 - 1234 - 1234">
                        </div>
                        <div class="block card_name">
                            <label for="card_name">Card Holder Name</label>
                            <div class="subtext">Enter the name on card  </div>
                            <input type="text" name="card_name" id="card_name" placeholder="Olivia Rhye">
                        </div>
    
                        <div class="block cvv">
                            <div class="left">
                                <label for="cvv">CVV Number</label>
                                <div class="subtext">Enter the 3-digit number on card  </div>
                            </div>
                            <div class="right">
                                <input type="text" name="cvv" id="cvv" placeholder="327">
                            </div>
                        </div>
    
                        <div class="block expiry">
                            <div class="left">
                                <label for="expiry">Expiry Date</label>
                                <div class="subtext">Enter the 3-digit number on card  </div>
                            </div>
                            <div class="input_wrapper right">
                                <input type="text" name="expiry_month" id="expiry_month" placeholder="02">
                                /
                                <input type="text" name="expiry_year" id="expiry_year" placeholder="22">
                            </div>
                        </div>
    
                    </div>
                </div>
     --}}
                    {{-- option 2 --}}
                    <div class="payment_option payment_option_2">
                        <div class="option_title">
                            <div class="radio default" data-radio-id="1" data-radio-value="bank"
                                data-callback="payment_option"></div>
                            <div class="text">Bank Transfer</div>
                        </div>
                        <span>Make a transfer to the bank account below. Pay the exact amount owed and upload the payment receipt.</span>
                        <hr class="section_separator">
                        <div class="option">
                            <div class="block bank_name">
                                <label for="bank_name">Bank Name</label>
                                {{-- <div class="subtext">Enter the bank name</div> --}}
                                <input type="text" name="bank_name" id="bank_name" value="{{ $bank_details->bank_name }}"
                                    placeholder="1234 - 1234 - 1234 - 1234" disabled>
                            </div>
                            <div class="block account_number" style="position : relative">
                                <label for="account_number">Account Number</label>
                                {{-- <div class="subtext">Enter the 16-digit card number on the card </div> --}}
                                    <input type="text" name="account_number" id="account_number"
                                    value="{{ $bank_details->account_number }}" placeholder="Olivia Rhye" disabled>
                                    <div class="mt-2" id="copy_msg" style="display: none; color: green; position: absolute; text-align: right; width: 100%; bottom: -20px;">Account number copied!
                                    </div>
                                    <svg onclick="copyAccountNumber()" style="    width: 20px;
                                    height: 20px;
                                    top: 51px;
                                    position: absolute;
                                    right: 7px;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M384 336H192c-8.8 0-16-7.2-16-16V64c0-8.8 7.2-16 16-16l140.1 0L400 115.9V320c0 8.8-7.2 16-16 16zM192 384H384c35.3 0 64-28.7 64-64V115.9c0-12.7-5.1-24.9-14.1-33.9L366.1 14.1c-9-9-21.2-14.1-33.9-14.1H192c-35.3 0-64 28.7-64 64V320c0 35.3 28.7 64 64 64zM64 128c-35.3 0-64 28.7-64 64V448c0 35.3 28.7 64 64 64H256c35.3 0 64-28.7 64-64V416H272v32c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192c0-8.8 7.2-16 16-16H96V128H64z"></path></svg>
                            </div>

                            <div class="block account_name">
                                <label for="account_name">Account Name</label>
                                {{-- <div class="subtext">Enter the account name</div> --}}
                                <input type="text" name="account_name" id="account_name"
                                    value="{{ $bank_details->account_name }}" placeholder="Olivia Rhye" disabled>
                            </div>

                            {{-- <div class="block bsb">
                                <label for="expiry">BSB</label>
                                <div class="subtext">Enter the bsb number</div>
                                <input type="text" name="bsb" id="bsb" placeholder="000000">
                            </div> --}}

                            <div class="block receipt">
                                <label for="bank_receipt">Upload Receipt</label>
                                <div class="left">
                                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.1436 11.918C21.3874 11.9303 22.5768 12.4299 23.4564 13.3094C24.3359 14.189 24.8355 15.3784 24.8479 16.6222C24.8637 17.8501 24.3531 19.0236 23.5228 19.8952C22.627 20.8354 21.4175 21.31 20.1436 21.3264C18.2787 21.3504 18.2765 24.2445 20.1436 24.2205C24.3177 24.1668 27.6882 20.7963 27.742 16.6221C27.7957 12.4477 24.2368 9.07647 20.1436 9.02389C18.2765 8.99988 18.2787 11.894 20.1436 11.918ZM7.80013 21.3091C6.55631 21.2968 5.36691 20.7972 4.48735 19.9177C3.60779 19.0381 3.1082 17.8487 3.09586 16.6049C3.08008 15.3769 3.59051 14.2035 4.42097 13.3317C5.31672 12.3915 6.52611 11.917 7.80011 11.9006C9.66495 11.8766 9.66725 8.98246 7.80011 9.0065C3.62592 9.06014 0.255419 12.4306 0.201771 16.6049C0.148122 20.7793 3.70686 24.1506 7.80013 24.2032C9.66728 24.2272 9.66498 21.3331 7.80013 21.3091Z"
                                            fill="#336AEA" />
                                        <path
                                            d="M9.28779 10.5056C9.30007 9.26178 9.79963 8.07238 10.6792 7.19283C11.5587 6.31328 12.7481 5.81371 13.9919 5.80143C15.2199 5.78565 16.3933 6.29613 17.2649 7.12656C18.2052 8.02231 18.6798 9.23162 18.6962 10.5056C18.7202 12.3704 21.6143 12.3727 21.5903 10.5056C21.5366 6.33149 18.166 2.96099 13.9919 2.90734C9.81752 2.85369 6.44631 6.41231 6.3937 10.5056C6.36964 12.3727 9.26381 12.3704 9.28779 10.5056Z"
                                            fill="#383838" />
                                        <path
                                            d="M14.9037 12.9357C15.356 13.388 15.356 14.1212 14.9037 14.5735L11.5434 17.9339C11.0911 18.3861 10.3579 18.3861 9.90565 17.9339C9.45333 17.4814 9.45333 16.7482 9.90565 16.296L13.266 12.9357C13.7182 12.4834 14.4515 12.4834 14.9037 12.9357Z"
                                            fill="#383838" />
                                        <path
                                            d="M13.2661 12.9357C13.7183 12.4835 14.4516 12.4835 14.9038 12.9357L18.2642 16.2962C18.7164 16.7482 18.7164 17.4816 18.2642 17.934C17.8119 18.3862 17.0786 18.3862 16.6264 17.934L13.2661 14.5737C12.8136 14.1213 12.8136 13.3881 13.2661 12.9357Z"
                                            fill="#383838" />
                                        <path
                                            d="M14.0557 17.3386C14.7112 17.3386 15.2425 17.87 15.2425 18.5253V23.3949C15.2425 24.0502 14.7112 24.5815 14.0557 24.5815C13.4005 24.5815 12.8691 24.0502 12.8691 23.3949V18.5253C12.8692 17.8699 13.4005 17.3386 14.0557 17.3386Z"
                                            fill="#336AEA" />
                                    </svg>

                                    <div class="subtext">Browse to select receipt/invoice</div>
                                    <input type="file" name="bank_receipt" id="bank_receipt" class="d-none"
                                        onchange="this.files[0] ? document.querySelector('#bank_receipt_file_name').innerHTML = this.files[0].name : void(0)">
                                    <a href="javascript:void(0)" onclick="document.querySelector('#bank_receipt').click()"
                                        class="button primary_button radio_status">Choose File</a>
                                </div>
                                <!-- <div class="right">
                                    </div> -->
                                <span id="bank_receipt_file_name" class="w-100"></span>
                            </div>

                        </div>
                    </div>

                </section>



                <div class="submit_row d-flex justify-content-end">
                    <div class="right">
                        <a href="javascript:void(0)" class="submit primary_button"
                            onclick="this.validate('required');">Submit</a>
                    </div>
                </div>
                {{-- end of Card Body --}}
                <input type="hidden" name="payment_option" id="payment_option" value="bank">
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="owner_id" value="{{ $order->listing->user->id ?? '' }}">
            </form>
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


            const MbCardAccordian = (el) => {
                const cards = document.querySelectorAll('.account_verification .card')
                cards.forEach(element => {
                    if (element.classList.contains(el)) {
                        if (element.classList.contains("active")) {
                            element.classList.remove("active")
                        } else {
                            element.classList.add("active")
                        }
                    } else {
                        element.classList.remove("active")
                    }

                });
            }
            const MbPaymentAccordian = (el) => {
                const cards = document.querySelectorAll('.payment_information .payment_option')
                cards.forEach(element => {
                    if (element.classList.contains(el)) {
                        if (element.classList.contains("active")) {
                            element.classList.remove("active")
                        } else {
                            element.classList.add("active")
                        }
                    } else {
                        element.classList.remove("active")
                    }

                });
            }
            if (window.innerWidth <= 768) {
                const cards = document.querySelectorAll('.account_verification .card')
                cards.forEach(element => {
                    if (element.querySelector('.card_head .right') != null) {
                        element.querySelector(".card_head .text").setAttribute("onclick",
                            `MbCardAccordian('${element.classList[1]}')`)
                    } else {
                        element.querySelector(".card_head").setAttribute("onclick",
                            `MbCardAccordian('${element.classList[1]}')`)
                    }
                });
            }
            const paymentOptions = document.querySelectorAll(".payment_option")
            paymentOptions.forEach(element => {
                element.querySelector(".option_title").setAttribute("onclick",
                    `MbPaymentAccordian('${element.classList[1]}')`)
            });

            const MbTabSwitch = (event) => {
                document.querySelectorAll('.MbTab').forEach(element => {
                    element.classList.remove("activeTab")
                });
                document.querySelector(`.${event.target.value}`).classList.add("activeTab")
                console.log(event.target.value)
            }
        </script>


    </div>
@endsection
