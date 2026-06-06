@extends('layouts.driver')

@section('content')
    <style>
        .page.profile .account_verification input#liscence_number, 
        .page.profile .account_verification .driver_nin input, 
        .page.profile .account_verification .driver_bvn input{
            color: black;
            font-weight: 400
        }
        .tabSwitch {
            display: none
        }
        input[type="radio"] {
            display: inline-block; /* Ensures inline alignment with other form elements */
            padding: 10px; /* Adjust padding to match desired size */
            border: 1px solid #ccc; /* Add an optional border for visual feedback */
            border-radius: 50%; /* Set the desired border radius for consistent rounded appearance */
            cursor: pointer; /* Indicate clickable behavior */
        }
        .page.profile .payment_information .payment_option .option_title{
            cursor: pointer;
        }
        @media screen and (max-width : 768px) {
            .tabSwitch input{
                height: 13px !important;
                width: 13px!important;
            }
            .tabSwitch {
                display: flex;
                gap: 14px;
                justify-content: center;
            }

            .tabSwitch label {
                margin-left: 12px;
                font-weight: 400
            }

            form.account_verification,
            .edit_profile {
                display: none
            }

            .edit_profile.activeTab {
                display: flex;
            }

            form.account_verification.activeTab {
                display: block
            }

            .profile a.submit {
                border-radius: 0;
            }

        }
        @media screen and (min-width : 450px) {
            .profile a.submit {
                width: 250px;
                height: 55px;
                display: flex;
                justify-content: center;
                align-items: center;
            }
        }

        .upload_photo {
            position: relative;
        }

        .upload_photo .button {
            position: static !important
        }

        .upload_photo .button input {
            opacity: 0;
            display: flex !important;
            position: absolute;
            left: 0;
            width: 100%;
            height: 100%;
            top: 0;
        }
    </style>
    <div class="page driver dashboard profile article-container profile-article m-0">
        <div class="tabSwitch">
            <div>
                <input checked onclick="MbTabSwitch(event)" type="radio" value="account_verification" name="tabSwitch">
                <label for="">Profile Verification</label>
            </div>
            <div>
                <input onclick="MbTabSwitch(event)" type="radio" value="edit_profile" name="tabSwitch">
                <label for="">Profile Update</label>
            </div>
        </div>
        <div class=" MbTab card fat edit_profile profile-edit-container m-0 w-50">
            <div class="card_head">
                Profile
            </div>
            <div class="card_body profile-card-body">
                <div class="top_section">
                    <div class="img profile_pic" style="background-image: url({{ $user->getProfilePic() }});"></div>
                    <a href="javascript:void(0)" class="button change_dp" onclick="dp_el.click()">Change Profile Picture</a>
                </div>

                <form action="{{ route('driver.profile.update.basic') }}" class="form" method="post"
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
					<input type="text" id="username" name="username" placeholder="Enter Username" value="{{ $user->username }}" autocomplete="off">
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
                    <br>
                    <div class="form-group">
                        <a href="javascript:void(0)" class="button"
                            onclick="this.validate(['required', 'email', 'password', 'confirm_password'])">Update
                            Profile</a>
                    </div>
                </form>
            </div>
        </div>
        <form class="activeTab MbTab account_verification account-verfification-container m-0"
            action="{{ route('driver.profile.verification') }}" enctype="multipart/form-data" method="post">
            @if (session('profile_verify'))
                <div class="alert alert-danger">
                    {{ session('profile_verify') }}
                </div>
            @endif
            @csrf
            @include('partials.driver.account_status_' . $step)

        </form>
    </div>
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
            if(element.querySelector(".option_title")){

                element.querySelector(".option_title").setAttribute("onclick",
                `MbPaymentAccordian('${element.classList[1]}')`)
            }
        });
        const MbTabSwitch = (event) => {
            document.querySelectorAll('.MbTab').forEach(element => {
                element.classList.remove("activeTab")
            });
            document.querySelector(`.${event.target.value}`).classList.add("activeTab")
            console.log(event.target.value)
        }
    </script>
@endsection
