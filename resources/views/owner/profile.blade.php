@extends('layouts.owner')

@section('content')
    <style>
        .page.profile section.verification_pending .title{
            text-align: center !important;
            line-height: 1.2 !important;
        }
        .page.profile section.verification_pending .text{
            margin-bottom:20px !important;
        }
        .FileSizeError{
            padding: 0px 10px;
        }
        .card {
            position: relative;
        }
        .upload_photo {
            position : relative;
        }
        .upload_photo .button{
            position : static !important
        }
        .upload_photo .button input{
            opacity: 0;
            display: flex !important;
            position: absolute;
            left: 0;
            width: 100%;
            height: 100%;
            top: 0;
        }
        .tabSwitch input{
            height: 13px !important;
            width: 13px!important;
        }
        .tabSwitch{
            display : none
        }
        .tabSwitch label{
            margin-left: 12px;
            font-weight : 400
        }
        
        .edit_profile.activeTab{
            display : flex ;
        }
        form.account_verification.activeTab{
            display : block
        }
        .profile a.submit{border-radius: 0;}
        input[type="radio"] {
            display: inline-block; /* Ensures inline alignment with other form elements */
            padding: 10px; /* Adjust padding to match desired size */
            border: 1px solid #ccc; /* Add an optional border for visual feedback */
            border-radius: 50%; /* Set the desired border radius for consistent rounded appearance */
            cursor: pointer; /* Indicate clickable behavior */
        }
        .page.profile .account_verification input#liscence_number, 
        .page.profile .account_verification .driver_nin input, 
        .page.profile .account_verification .driver_bvn input{
            color: black;
            font-weight: 400
        }
        @media screen and (max-width :768px){
            form.account_verification,
            .edit_profile{
                display : none
            }
            .page.profile .account_verification .card_head .text
            {
                padding: 10px !important;
            }
            .card .card_head .right label{
                display :flex;
                align-items: center;
            }
            .account_status {
                display: none
            }

            .page .account_verification .card_head .right,
            .page .account_verification .card_body {
                display: none !important;
            }

            .page .account_verification .card.active .card_body {
                display: flex !important;
            }

            .page .account_verification .card.active .card_head .right {
                display: flex !important;
            }
            .tabSwitch{
                display : flex;
                gap : 14px;
                justify-content:center;
            }
            .tabSwitch label{
                margin-left: 12px;
                font-weight : 400
            }
            .page.owner .card {
                border-radius: 0px;
                border: 1px solid #336AEA;
                padding: 0px !important;
            }
            .page.profile .card_head .text{
                text-align: left;
                color: #336AEA !important;
                border: 1px solid #336AEA;
            }
            .page .account_verification .card.active .card_head .right {
                padding: 10px 26px;
                justify-content: space-between;
            }
            .card_head{
                padding: 0 !important
            }
            .card_head.no_border .text{
                padding: 10px !important;
            }
            .card .card_head.no_border .right input{
                border-radius: 0px !important;
                border: 1px 336AEA !important;
                width: 80%;
            }
            .page.profile .account_verification .driver_bvn input{
                border-radius: 0px !important;
                border: 1px 336AEA !important;
                width: 100%;
            }
            .upload_box .upload_progress{
                border-radius: 0px !important;
            }
            .page.profile .edit_profile .card_body .top_section{
                flex-direction: column;
                margin-top: 25px;
                gap: 15px;
            }
            form {
                padding: 0 18px;
            }
            .page.profile .edit_profile .card_body .top_section .profile_pic{
                width: 156px;
                height: 156px;
            }
            .page.profile .edit_profile .card_body .top_section .change_dp{
                background: #336AEA;
                color: white;
                border-radius: 0;
            }
            body input:disabled{
                height: 54px;
                border: 1px solid #B3B6DA;
                border-radius: 0;       
            }
            .form-group input, .form-group select {
                border-radius: 0px;
                border: 1px solid #B3B6DA;
                background: #FFF;
                height: 54px;
                padding: 14px 18px;
                width: 100%;
            }
            .form-group input, .form-group select{
                padding: 14px
            }
            .form-group .button{
                background: #336AEA;
                color: white;
                border-radius: 0;
            }
            .profile a{
                /* width: 250px; */
                /* height: 55px; */
                display: flex;
                justify-content: center;
                align-items: center;
                border-radius: 0;
            }
            .page.profile {
                flex-direction: column !important;
            }
        }
            @media screen and (max-width: 500px) {
                .card .card_head .text{
                    height: auto !important;
                    padding: 20px 28px !important;
                }
                .card.driver_photos.field.required .right{
                    margin: 0px !important;
                }
                
            }

            @media screen and (max-width: 450px){
                .page.profile .account_verification .driver_bvn input{
                    width: 60% !important;
                }
                form{
                    margin-top: 29px !important;
                }
                .form-group input, .form-group select {
                    padding: 14px;
                    line-height: 10px;
                    padding: 17px 6px;
                    height: 40px !important;
                }
                .page.profile .account_verification .card_head .text{
                    padding: 10px !important;
                    background: #336AEA1A;
                }
                body .page.profile .edit_profile .card_head {
                    padding: 12px 18px !important;
                    background: #336AEA1A;
                    height: 37px;
                    display: flex;
                    justify-content: center;
                }
                .page.profile .edit_profile .card_body .top_section .change_dp{
                    padding: 13px 19px !important;
                    width: 224px;
                    height: 47px !important;
                }
            } 
    </style>




    <article class="page owner profile">
        <div class="tabSwitch">
            <div>
                <input checked onclick="MbTabSwitch(event)" type="radio" value="account_verification" name="tabSwitch">
                <label for="">Account</label>
            </div>
            <div>
                <input onclick="MbTabSwitch(event)" type="radio" value="edit_profile" name="tabSwitch">
                <label for="">Profile</label>
            </div>
        </div>
        <div class="card fat edit_profile MbTab">
            <div class="card_head">
                Profile
            </div>
            <div class="card_body">
                <div class="top_section">
                    <div class="img profile_pic" style="background-image: url({{ $user->getProfilePic() }});"></div>
                    <a href="javascript:void(0)" class="button change_dp" onclick="dp_el.click()">Change Profile
                        Picture</a>
                </div>

                <form action="{{ route('owner.profile.update.basic') }}" class="form" method="post"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="file" class="d-none" id="profile_pic" name="profile_pic">
                    <div class="form-group">
                        <label for="firstname">First name</label>
                        <input type="text" id="firstname" name="firstname" placeholder="Enter your first name"
                            value="{{ $user->firstname }}" disabled autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="lastname">Last name</label>
                        <input type="text" id="lastname" name="lastname" placeholder="Enter your last name"
                            value="{{ $user->lastname }}" disabled autocomplete="off">
                    </div>
                    {{-- <div class="form-group">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" placeholder="Enter Username" value="{{ $user->username }}" required autocomplete="off">
				</div> --}}


                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter email address"
                            value="{{ $user->email }}" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="language">Language</label>
                        <div class="subtext">Enter your Preferred language</div>
                        <select name="language" id="language" autocomplete="off">
                            <option value="">Select a language</option>
                            @foreach (get_languages() as $l)
                                <option value="{{ $l }}"
                                    {{ $user->getMetaValue('d_language') == $l ? 'selected' : '' }}>{{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address">Home Address</label>
                        <input type="text" id="address" name="address" placeholder="Enter home address"
                            value="{{ $user->getMetaValue('d_address') }}" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="password">New password</label>
                        <input type="password" id="password" name="password" placeholder="Enter new password"
                            autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Re-enter New password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Re-enter new password" autocomplete="off">
                    </div>
                    <div class="form-group">
                        <a href="#" class="link">Change Password</a>
                    </div>
                    <div class="form-group">
                        <a href="javascript:void(0)" class="button"
                            onclick="this.validate(['required', 'email', 'password', 'confirm_password'])">Update
                            Profile</a>
                    </div>
                </form>
            </div>
        </div>
       
        <form class="account_verification activeTab MbTab" action="{{ route('owner.profile.verification') }}" enctype="multipart/form-data"
            method="post">
            @if (session('profile_verify'))
            <div class="alert alert-danger">
                {{ session('profile_verify') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
            @csrf
            @include('partials.owner.account_status_' . $step)

        </form>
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
        })
        const MbCardAccordian = (el)=>{
            const cards = document.querySelectorAll('.account_verification .card')
            cards.forEach(element => {
                if(element.classList.contains(el)){
                    if(element.classList.contains("active")){
                        element.classList.remove("active")
                    }else{
                        element.classList.add("active")
                    }
                }else{
                    element.classList.remove("active")
                }

            });
        }
        const MbPaymentAccordian = (el)=>{
            const cards = document.querySelectorAll('.payment_information .payment_option')
            var cardRadio = document.getElementById('card_radio');
            var bankRadio = document.getElementById('bank_radio');
            cards.forEach(element => {
                if(element.classList.contains(el)){
                    if(element.classList.contains("active")){
                        element.classList.remove("active")
                    }else{
                        element.classList.add("active")
                    }
                }else{
                    element.classList.remove("active")
                }
                cardRadio.checked = false;
                bankRadio.checked = false;

            });
        }
        if(window.innerWidth <= 768){
            const cards = document.querySelectorAll('.account_verification .card')
            cards.forEach(element => {
                if(element.querySelector('.card_head .right') != null){
                    element.querySelector(".card_head .text").setAttribute("onclick",`MbCardAccordian('${element.classList[1]}')` )            
                }else{
                    element.querySelector(".card_head").setAttribute("onclick",`MbCardAccordian('${element.classList[1]}')` )            
                }
            });
        }
      
        const MbTabSwitch = (event)=>{
            document.querySelectorAll('.MbTab').forEach(element => {
                element.classList.remove("activeTab")
            });
            document.querySelector(`.${event.target.value}`).classList.add("activeTab")
            console.log(event.target.value)
        }
        const paymentOptions = document.querySelectorAll(".payment_option")
        paymentOptions.forEach(element => {
            console.log("first")
            element.querySelector(".option_title").setAttribute("onclick",`MbPaymentAccordian('${element.classList[1]}')` )            
        });
    </script>
@endsection
