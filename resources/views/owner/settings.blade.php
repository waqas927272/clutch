@extends('layouts.owner')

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


        @media (max-width : 1500px){
            #listing_helpful{
                margin-left: 1rem !important;
                width: -webkit-fill-available !important;
                margin-right: 1rem !important;
            }
        }
        @media screen and (max-width: 768px){
            .page.settings .tab.account .add_account form .section_title,
            .card .card_head{
                background: #336AEA;
                color: #fff;
                height: 50px;
                padding: 0;
                display: flex;
                font-size: 18px;
                padding-left: 20px;
                justify-content: center
            }
            .page.settings .tab.account .add_account form .section_title h1{
                width: 100%;
    display: flex;
    align-items: center;
            }
            .page.settings .settings_profile .card_body form input:disabled, .page.settings .settings_profile .card_body form textarea:disabled{
                border-radius: 0px !important;
            }
            .page.settings .settings_profile .card_body form .form-group.bio_field {
                width: 100% !important; 
            }
            .payment_section  {
                margin-top: 0;
            }
            .payment_section .bank-info {
                padding: 0 20px !important
            }
            .add_account.card .card_body{
                padding: 0 !important
            }
            body .page.settings .settings_profile .card_body form textarea:disabled{
                border: 1px solid #B3B6DA !important;
                height: 117px !important;
            }
            .page.settings .settings_profile .card_body form .form-group.bio_field {
                width: 100%;
                border: none !important;
            }
            .page.settings .settings_profile .card_body form input:disabled, .page.settings .settings_profile .card_body form textarea:disabled {
                height: 45px !important;
                border-radius: 0px !important;
            }
            .page.settings .settings_profile .card_body .top_section{
                flex-direction: column !important;
            }
            .page.settings .settings_profile .card_body .top_section .profile_pic{
                width: 156px;
                height: 156px;
                margin-bottom: 15px;
            }
            .page.settings .settings_profile .card_body .top_section .change_dp{
                border: 1px solid #336AEA;
                padding: 11px 20px;
                margin-left: 12px;
                background: #336AEA33;
                border-radius: 0px;
                color: #336AEA !important;
                height: 45px !important;
                margin-right: 84px;
            }
            .page.settings .settings_profile .card_body .top_section .edit_button{
                border: 1px solid #336AEA;
                padding: 15px 20px;
                margin-left: 12px;
                background: #336AEA33;
                border-radius: 0px;
                color: #336AEA!important;
                height: 45px !important;
                margin-top: -45px;
                margin-left: 195px;
                margin-right: -20px;
                display: flex;
                align-items: center;
            }
            .page.settings .tab.account .add_account{
                border-radius: 0
            }
            .submit_row {
                height: 41px;
                margin-right: 20px;
                margin-bottom: 10px;
            }
            #listing_helpful{
                margin-right: 0 !important;
            }
        }
       
        @media (max-width : 500px){
            .page.settings .settings_profile .card_body .top_section .edit_button {
                right: 40px;
            }
            .page.settings .settings_profile .card_body .top_section .change_dp{
                margin: auto
            }
        }
        @media (max-width : 450px){
            .page.settings .tab.account .add_account form .section_title,
            .card .card_head{
                height: 36px;
                font-size: 16px
            }
            .payment_section .bank-info{
                padding: 0 10px !important;
                padding: 15px;
    border-radius: 0;
            }
            input.banking-field,
            select.banking-field{
                height: 36px;
                padding: 0 15px ;
                border-radius: 0;
            }
            .bank-info h4{
                line-height: 11px;
            }
            
            .submit_row a{
                border-radius: 0
            }
            .card-field{
                height: max-content;
                margin-top: 0;
            }
           
        }
    </style>
    <article class="page owner settings">
        <div class="tab_switcher d-flex w-100">
            <div class="switch profile" onclick="switch_tab('profile')">
                Profile
            </div>
            <div class="switch account" onclick="switch_tab('account')">
                Account
            </div>
        </div>
        <div class="tabs">
            {{-- Profile Tab --}}
            <div class="tab profile">

                <div class="card fat settings_profile w-100">
                    <div class="card_head">
                        Profile
                    </div>
                    <div class="card_body">
                        <div class="top_section">
                            <div class="img profile_pic" style="background-image: url({{ $user->getProfilePic() }});"></div>
                            <a href="javascript:void(0)" class="button change_dp" onclick="dp_el.click()">Change Profile
                                Picture</a>
                            {{--  --}}
                            <a href="javascript:void(0)" class="edit_button" onclick="toggle_profile_edit()">Edit</a>
                        </div>

                        <form action="{{ route('owner.settings.profile.update') }}" class="form" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="file" class="d-none" id="profile_pic" name="profile_pic">
                            <div class="form-group">
                                <label for="firstname">First name</label>
                                <input type="text" id="firstname" name="firstname" placeholder="Enter your first name"
                                    value="{{ $user->firstname }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="middlename">Middle name</label>
                                <input type="text" id="middlename" name="middlename" placeholder="Enter your first name"
                                    value="{{ $middlename }}" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="lastname">Last name</label>
                                <input type="text" id="lastname" name="lastname" placeholder="Enter your last name"
                                    value="{{ $user->lastname }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter email address"
                                    value="{{ $user->email }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" id="phone" name="phone" placeholder="Enter phone number"
                                    value="{{ $phone }}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="zip">Zip Code</label>
                                <input type="text" id="zip" name="zip" placeholder="Enter Zip Code"
                                    value="{{ $zip }}" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address" placeholder="Enter address"
                                    value="{{ $address }}" autocomplete="off">
                            </div>

                            <hr class="w-100 my-8">

                            <div class="form-group bio_field">
                                <label for="bio">Bio</label>
                                <textarea type="text" id="bio" name="bio" placeholder="Enter bio" autocomplete="off">{{ $bio }}</textarea>
                            </div>


                            <div class="form-group submit_row">
                                <a href="javascript:void(0)" class="button"
                                    onclick="this.validate(['required', 'email'])">Update Profile</a>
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
                    {{-- <div class="card_head">
                    Legal Business Representative
                </div> --}}
                    <div class="card_body">
                        <form action="{{ route('owner.settings.bank.update') }}" class="form" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            {{-- <input type="file" class="d-none" id="profile_pic" name="profile_pic">
                        <div class="form-group">
                            <label for="lbr_firstname">First name</label>
                            <input type="text" id="lbr_firstname" name="lbr_firstname" placeholder="Enter your first name" value="{{ $lbr_firstname }}" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="lbr_lastname">Last name</label>
                            <input type="text" id="lbr_lastname" name="lbr_lastname" placeholder="Enter your last name" value="{{ $lbr_lastname }}" required autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="lbr_dob">Date of Birth</label>
                            <input type="text" id="lbr_dob" name="lbr_dob" placeholder="Enter Date of Birth" value="{{$lbr_dob}}" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="lbr_ssn">Social Security Number</label>
                            <input type="text" id="lbr_ssn" name="lbr_ssn" placeholder="Enter Phone Number" value="{{$lbr_ssn}}" required autocomplete="off">
                        </div>          
                        <div class="form-group">
                            <label for="lbr_phone">Phone Number</label>
                            <input type="text" id="lbr_phone" name="lbr_phone" placeholder="Enter Phone Number" value="{{$lbr_phone}}" required autocomplete="off">
                        </div> --}}
                            {{-- Business section --}}
                            {{-- <div class="business_section mt-10 w-100 d-flex flex-wrap justify-content-between">
                            <div class="section_title">
                                <h1>Business Information</h1>
                            </div>
                            <div class="form-group">
                                <label for="business_name">Business Name</label>
                                <input type="text" id="business_name" name="business_name" placeholder="Enter Your Business name" value="{{$business_name}}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="tax_id">Tax ID Number</label>
                                <input type="text" id="tax_id" name="tax_id" placeholder="Enter your Tax ID number" value="{{$tax_id}}" required autocomplete="off">
                            </div>
                            <div class="form-group flex-row align-items-center">
                                <input class="mr-4" type="checkbox" id="no_business" name="no_business" placeholder="Enter your Tax ID number" {{$no_business ? 'checked' : ''}} required autocomplete="off" onclick="update_business()">
                                <label for="no_business">I don't have a Business or Tax ID Number</label>
                            </div>
                        </div> --}}
                            {{-- Billing section --}}
                            {{-- <div class="billing_section mt-10 w-100 d-flex flex-wrap justify-content-between">
                            <div class="section_title">
                                <h1>Billing Address</h1>
                            </div>
                            <div class="form-group">
                                <label for="billing_address">Address</label>
                                <input type="text" id="billing_address" name="billing_address" placeholder="Enter Your Billing Address" value="{{$billing_address}}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="billing_city">City</label>
                                <input type="text" id="billing_city" name="billing_city" placeholder="Enter Your Billing City" value="{{$billing_city}}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="billing_state">State</label>
                                <input type="text" id="billing_state" name="billing_state" placeholder="Enter Your Billing State" value="{{$billing_state}}" required autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="billing_zip">Zip</label>
                                <input type="text" id="billing_zip" name="billing_zip" placeholder="Enter Your Billing Zip Code" value="{{$billing_zip}}" required autocomplete="off">
                            </div>

                        </div> --}}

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
                                                        name="bank_name" placeholder="ING Direct" required>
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
                                                        name="account_name" placeholder="Melissa Freeman"
                                                        value="{{ $user->bankdetail->account_name ?? '' }}" required>
                                                </div>
                                            </div>

                                        </div>



                                        <div class="col-md-6">
                                            <div class="account-info">
                                                <h4>
                                                    Account Number
                                                </h4>
                                                <span>
                                                    Enter Account Number
                                                </span>
                                                <div class="card-field">
                                                    <input type="text" id="account_number" class="banking-field"
                                                        name="account_number" placeholder="1234123412341234"
                                                        value="{{ $user->bankdetail->account_number ?? '' }}" required>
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
                    '.tab.profile input, .tab.profile textarea, .tab.profile .submit_row a')) {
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

        function toggle_profile_edit() {
            for (let i of document.querySelectorAll(
                    '.tab.profile input, .tab.profile textarea, .tab.profile .submit_row a')) {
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
    </script>
@endsection
