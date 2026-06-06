@extends('layouts.admin')

@section('content')
    <style>
        .card {
            position: relative;
        }

        .input[disabled] {
            background: #EFEFEF;
            color: #8F92A1;
            cursor: not-allowed;
        }
        @media screen and (max-width:1300px) {
            .card.fat .card_body {
                padding: 24px 30px;
            }
        }
        @media screen and (max-width:1169px){
            article{
                padding-top: 120px !important;
            }
        }
        
        @media screen and (max-width:768px){
            .page.settings .card.settings_profile{
                border: 1px solid #336AEA !important;
            }
            .card .card_head:not(.no_border)::after{
                display: none !important;
            }
            article{
                padding-top: 90px !important;
                padding-bottom: 70px !important;
            }
            .card.fat .card_body {
                padding: 20px 18px;
            }
            .page.settings .tab_switcher{
                display: none !important;
            }
            .card.settings_profile{
                margin: 0px;
                border-radius: 0px; 
            }
            .settings_profile .card_head{
                padding: 12px;
                width: 100%;
                text-align: center;
                background: #336AEA;
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }
            .page.settings .settings_profile .card_body .top_section{
                flex-direction: column;
                margin-top: 25px;
                gap: 15px;
            }
            .page.settings .settings_profile .card_body .top_section .profile_pic{
                width: 156px;
                height: 156px;
            }
            .page.settings .settings_profile .card_body .top_section .change_dp{
                background: #336AEA;
                color: white;
                border-radius: 0;
            }
            .page.settings .settings_profile .card_body .top_section .edit_button{
                background: #336AEA;
                color: white;
                border-radius: 0;
            }
            .page.settings .settings_profile .card_body form .form-group {
                width: 48%;
            }
            body .page.settings .settings_profile .card_body form input, body .page.settings .settings_profile .card_body form textarea{
                border-radius: 0px !important;
            }
            .page.settings .settings_profile .card_body form input:disabled, .page.settings .settings_profile .card_body form textarea:disabled{
                border-radius: 0px!important;
            }
            .page.settings .settings_profile .card_body form .form-group.submit_row .button {
                margin-right: 0;
                border-radius: 0px;
            }
        }
        @media screen and (max-width: 500px){
            .page.settings .settings_profile .card_body form .form-group {
                width: 100% !important;
            }
            .page.settings .settings_profile .card_body form .form-group.bio_field {
                width: 100% !important;
            }
        }
    </style>
    <article class="page owner settings">
        <div class="tab_switcher d-flex w-100">
            <div class="switch profile" onclick="switch_tab('profile')">
                Settings
            </div>
            {{-- <div class="switch account" onclick="switch_tab('account')">
            Account
        </div> --}}
        </div>
        <div class="tabs">
            {{-- Profile Tab --}}
            <div class="tab profile">

                <div class="card fat settings_profile w-100">
                    <div class="card_head">
                        Settings
                    </div>
                    <div class="card_body">
                        <div class="top_section">
                            <div class="img profile_pic" style="background-image: url({{ $user->getProfilePic() }});"></div>
                            <a href="javascript:void(0)" class="button change_dp" onclick="dp_el.click()">Change Profile
                                Picture</a>
                            {{--  --}}
                            <a href="javascript:void(0)" class="edit_button" onclick="toggle_profile_edit()">Edit</a>
                        </div>

                        <form action="{{ route('admin.settings.profile.update') }}" class="form" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="file" class="d-none" id="profile_pic" name="profile_pic">
                            <div class="form-group">
                                <label for="firstname">First name</label>
                                <input type="text" class="input" id="firstname" name="firstname"
                                    placeholder="Enter your first name" value="{{ $user->firstname }}" required
                                    autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="lastname">Last name</label>
                                <input type="text" class="input" id="lastname" name="lastname"
                                    placeholder="Enter your last name" value="{{ $user->lastname }}" required
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="input" id="email" name="email"
                                    placeholder="Enter email address" value="{{ $user->email }}" required
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="input" id="phone" name="phone"
                                    placeholder="Enter phone number" value="{{ $phone }}" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" class="input" id="address" name="address"
                                    placeholder="Enter address" value="{{ $address }}" autocomplete="off">
                            </div>

                            <hr class="w-100 my-8">

                            <div class="form-group">
                                <label for="address">Listing Fee</label>
                                <input type="number" class="input" id="listing_fee" name="listing_fee"
                                    placeholder="Enter Listing Fee" value="{{ $listing_fee }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="address">Profile Fee</label>
                                <input type="number" class="input" id="profile_fee" name="profile_fee"
                                    placeholder="Enter Profile Fee" value="{{ $profile_fee }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="address">Tracker Fee</label>
                                <input type="number" class="input" id="tracker_fee" name="tracker_fee"
                                    placeholder="Enter Tracker Fee" value="{{ $tracker_fee }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="address">Admin Commission</label>
                                <input type="number" class="input" id="commission" name="commission"
                                    placeholder="Enter Commission" value="{{ $commission }}" autocomplete="off">
                            </div>

                            <hr class="w-100 my-8">

                            <div class="form-group bio_field">
                                <label for="bio">Bio</label>
                                <textarea type="text" class="input" id="bio" name="bio" placeholder="Enter bio" autocomplete="off">{{ $bio }}</textarea>
                            </div>


                            <div class="form-group submit_row">
                                <a href="javascript:void(0)" class="button"
                                    onclick="this.validate(['required', 'email'])">Update Profile</a>
                            </div>
                        </form>

                        <hr class="w-100 my-8">

                        <div class="top_section">
                            <a href="javascript:void(0)" class="edit_button" onclick="toggle_bank_edit()">Edit</a>
                        </div>
                        <form action="{{ route('admin.settings.bank.update') }}" method="POST">

                            @csrf

                            <div class="form-group">
                                <label for="bankname">Bank Name</label>
                                <input type="text" class="bank_input" id="bank_name" name="bank_name"
                                    placeholder="Enter Bank Name" value="{{ $user->bankdetail->bank_name }}" required
                                    autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="accountnumber">Account Name</label>
                                <input type="text" class="bank_input" id="account_name" name="account_name"
                                    placeholder="Enter Account Name" value="{{ $user->bankdetail->account_name }}"
                                    required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="accountnumber">Account Number</label>
                                <input type="text" class="bank_input" id="account_number" name="account_number"
                                    placeholder="Enter Account Number" value="{{ $user->bankdetail->account_number }}"
                                    required autocomplete="off">
                            </div>

                            <div class="form-group submit_row w-100 mt-4" style="float: right;">
                                <button type="submit" class="button" id="bank">Update Bank Details</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            {{-- Account Tab --}}
            <div class="tab account">
                {{-- Blank Card --}}
                <div class="card blank_account bank_card">
                    <div class="card_head">
                        <div class="main">Automated Clearing House</div>
                        <div class="subtext">Setup your ACH to receive payment directly into your bank account.</div>
                    </div>
                    <div class="card_body">
                        <div class="bank_icon">
                            <div class="icon">
                                <svg width="74" height="74" viewBox="0 0 74 74" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M35.6077 0L0 17.1445V26.064H73.7477V17.0972L35.6077 0ZM68.8312 21.1475H4.91651V20.2339L35.6818 5.42107L68.8312 20.2812V21.1475ZM4.91651 60.4796H68.8312V65.3961H4.91651V60.4796ZM0 69.0835H73.7477V74H0V69.0835ZM6.14564 30.9805H11.0622V55.5631H6.14564V30.9805ZM62.6856 30.9805H67.6021V55.5631H62.6856V30.9805ZM47.936 30.9805H52.8525V55.5631H47.936V30.9805ZM20.8952 30.9805H25.8117V55.5631H20.8952V30.9805ZM34.4156 30.9805H39.3321V55.5631H34.4156V30.9805Z"
                                        fill="#336AEA" />
                                </svg>
                            </div>
                            <div class="text">
                                <div class="top">No Account</div>
                                <div class="bottom">No Bank</div>
                            </div>
                        </div>
                        <a href="javascript:void(0)" class="setup_button" onclick="add_account()">Setup</a>
                    </div>
                </div>
                {{-- Add Account Card --}}
                <div class="card add_account bank_card active">
                    <div class="card_head">
                        Legal Business Representative
                    </div>
                    <div class="card_body">
                        <form action="{{ route('owner.settings.account.update') }}" class="form" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="file" class="d-none" id="profile_pic" name="profile_pic">
                            <div class="form-group">
                                <label for="lbr_firstname">First name</label>
                                <input type="text" id="lbr_firstname" name="lbr_firstname"
                                    placeholder="Enter your first name" value="{{ $lbr_firstname }}" required
                                    autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="lbr_lastname">Last name</label>
                                <input type="text" id="lbr_lastname" name="lbr_lastname"
                                    placeholder="Enter your last name" value="{{ $lbr_lastname }}" required
                                    autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="lbr_dob">Date of Birth</label>
                                <input type="text" id="lbr_dob" name="lbr_dob" placeholder="Enter Date of Birth"
                                    value="{{ $lbr_dob }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="lbr_ssn">Social Security Number</label>
                                <input type="text" id="lbr_ssn" name="lbr_ssn" placeholder="Enter Phone Number"
                                    value="{{ $lbr_ssn }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="lbr_phone">Phone Number</label>
                                <input type="text" id="lbr_phone" name="lbr_phone" placeholder="Enter Phone Number"
                                    value="{{ $lbr_phone }}" required autocomplete="off">
                            </div>
                            {{-- Business section --}}
                            <div class="business_section mt-10 w-100 d-flex flex-wrap justify-content-between">
                                <div class="section_title">
                                    <h1>Business Information</h1>
                                </div>
                                <div class="form-group">
                                    <label for="business_name">Business Name</label>
                                    <input type="text" id="business_name" name="business_name"
                                        placeholder="Enter Your Business name" value="{{ $business_name }}" required
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="tax_id">Tax ID Number</label>
                                    <input type="text" id="tax_id" name="tax_id"
                                        placeholder="Enter your Tax ID number" value="{{ $tax_id }}" required
                                        autocomplete="off">
                                </div>
                                <div class="form-group flex-row align-items-center">
                                    <input class="mr-4" type="checkbox" id="no_business" name="no_business"
                                        placeholder="Enter your Tax ID number" {{ $no_business ? 'checked' : '' }}
                                        required autocomplete="off" onclick="update_business()">
                                    <label for="no_business">I don't have a Business or Tax ID Number</label>
                                </div>
                            </div>
                            {{-- Billing section --}}
                            <div class="billing_section mt-10 w-100 d-flex flex-wrap justify-content-between">
                                <div class="section_title">
                                    <h1>Billing Address</h1>
                                </div>
                                <div class="form-group">
                                    <label for="billing_address">Address</label>
                                    <input type="text" id="billing_address" name="billing_address"
                                        placeholder="Enter Your Billing Address" value="{{ $billing_address }}" required
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="billing_city">City</label>
                                    <input type="text" id="billing_city" name="billing_city"
                                        placeholder="Enter Your Billing City" value="{{ $billing_city }}" required
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="billing_state">State</label>
                                    <input type="text" id="billing_state" name="billing_state"
                                        placeholder="Enter Your Billing State" value="{{ $billing_state }}" required
                                        autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="billing_zip">Zip</label>
                                    <input type="text" id="billing_zip" name="billing_zip"
                                        placeholder="Enter Your Billing Zip Code" value="{{ $billing_zip }}" required
                                        autocomplete="off">
                                </div>

                            </div>

                            {{-- Payment section --}}
                            <div class="payment_section mt-10 w-100">
                                <div class="section_title">
                                    <h1>Bank Account Information</h1>
                                </div>

                                <div class="bank-info ml-0">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="bank-submited-info">
                                                <h4>
                                                    Bank Name
                                                </h4>
                                                <span>
                                                    Enter the bank name
                                                </span>
                                                <div class="card-field">
                                                    <select type="text" id="bank_name" class="banking-field"
                                                        name="lbr_bank" placeholder="ING Direct">
                                                        <option value="">Select a Bank</option>
                                                        @foreach ($banks as $b)
                                                            <option value="{{ $b->name }}"
                                                                @if (($user->bankdetail->bank_name ?? '') == $b->name) selected @endif>
                                                                {{ $b->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="bank-submited-info">
                                                <h4>
                                                    Account Name
                                                </h4>
                                                <span>
                                                    Enter the account name
                                                </span>
                                                <div class="card-field">
                                                    <input type="text" id="account_name" class="banking-field"
                                                        name="lbr_account_name" placeholder="Melissa Freeman"
                                                        value="{{ $lbr_account_name }}">
                                                </div>
                                            </div>

                                        </div>



                                        <div class="col-md-6">
                                            <div class="account-info">
                                                <h4>
                                                    Account Number
                                                </h4>
                                                <span>
                                                    Enter the Account Number
                                                </span>
                                                <div class="card-field">
                                                    <input type="text" id="account_number" class="banking-field"
                                                        name="lbr_account_number" placeholder="1234 - 1234 - 1234 - 1234"
                                                        value="{{ $lbr_account_number }}">
                                                </div>
                                            </div>

                                            <!-- BANK INFO AREA CLOSE-->
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="submit_row w-100 d-flex ">

                                <div class="right ml-auto">
                                    <a href="javascript:void(0)" class="submit primary_button"
                                        onclick="this.validate()">Submit</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- helpful section --}}
                <div class="rentals-main-listing3 helpful-content pb-0 mt-4" id="listing_helpful">
                    <div class="rental-title-listing">
                        <h1>Helpful Tips</h1>
                    </div>
                    <div class="helpful-content">
                        <div class="helpful-box">
                            <h1>Privacy</h1>
                            <p>Clutch does not store your personal information like social security, account and routing
                                numbers, or Tax ID.</p>
                        </div>
                        <div class="helpful-box">
                            <h1>Need Help?</h1>
                            <p>If you have questions about updating your payout information or general inquiries, please
                                contact CUSTOMER SUPPORT.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </article>
    <script>
        var dp_el = document.querySelector('#profile_pic');
        window.addEventListener('load', () => {
            var i = document.querySelector('.img.profile_pic');
            dp_el.onchange = (e) => {
                getBase64(e.target.files[0]).then(
                    data => {
                        i.style.backgroundImage = `url(${data})`;
                    });
            }
            for (let i of document.querySelectorAll(
                    '.tab.profile .input, .tab.profile textarea, .tab.profile .submit_row a')) {
                i.setAttribute('disabled', 'disabled');
            }
            document.querySelector('.switch.profile').click();

            $('#lbr_dob').datepicker({
                dateFormat: "dd-mm-yy"
            });
            update_business();
        })

        function switch_tab(tab) {
            for (let i of document.querySelectorAll('.tab_switcher .switch, .tabs .tab')) {
                if (i.classList.contains(tab)) {
                    i.classList.add('active');
                } else {
                    i.classList.remove('active');
                }
            }
        }

        // profile edit
        function toggle_profile_edit() {
            for (let i of document.querySelectorAll(
                    '.tab.profile .input, .tab.profile textarea, .tab.profile .submit_row a')) {
                if (i.getAttribute('disabled')) {
                    i.removeAttribute('disabled');
                } else {
                    i.setAttribute('disabled', 'disabled');
                }
            }
        }

        //bank edit
        function toggle_bank_edit() {
            for (let i of document.querySelectorAll(
                    '.tab.profile .bank_input, .submit_row #bank')) {
                if (i.getAttribute('disabled')) {
                    i.removeAttribute('disabled');
                } else {
                    i.setAttribute('disabled', 'disabled');
                }
            }
        }

        function add_account() {
            document.querySelector('.bank_card.blank_account').classList.remove('active');
            document.querySelector('.bank_card.add_account').classList.add('active');
        }

        function update_business() {
            var check = document.querySelector('#no_business');
            if (check.checked) {
                document.querySelector('#business_name').setAttribute('disabled', 'disabled');
                document.querySelector('#tax_id').setAttribute('disabled', 'disabled');
            } else {
                document.querySelector('#business_name').removeAttribute('disabled');
                document.querySelector('#tax_id').removeAttribute('disabled');
            }
        }

        $(document).ready(function() {
            toggle_bank_edit();
        });
    </script>
@endsection
