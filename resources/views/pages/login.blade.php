@extends('layouts.auth')

@section('content')
    <div class="page login auth">

        <style>
            /* Style for the password container */
            .password-container {
                position: relative;
            }

            .password-container input {
                width: 100%;
            }

            /* Style for the eye icon */
            .toggle-password {
                position: absolute;
                top: 50%;
                right: 10px;
                transform: translateY(-50%);
                cursor: pointer;
            }

            .toggle-password:hover {
                cursor: pointer;
            }
            @media screen and (max-width:768px) {
                select,
                input{
                    border-radius: 0px !important;
                }
            }
        </style>

        <div class="inner">

            {{-- left --}}
            <div class="left">
                <div style="background-image:url({{ asset('img/car_bg.png') }})" alt="" class="bg_image"></div>
                <div class="inner_content">
                    <div class="row top">
                        <img src="{{ asset('img/logos/alt_white.png') }}" alt="" class="logo">
                    </div>
                    <div class="row text">
                        <p>
                            <span class="quote">“</span>
                            Democratizing access to vehicles across africa. Add a vehicle or register as a driver to start
                            earning today!
                            <span class="quote">”</span>
                        </p>
                    </div>
                </div>
            </div>
            {{-- right --}}
            <div class="right">
                <div class="content">


                    <h3 class="title">Welcome back</h3>
                    <div class="subtitle"></div>

                    <form action="{{ route('login.post') }}" class="flex_form" method="post">
                        @csrf

                        <div class="form-group">
                            <label for="email">Email <span class="reqstar"></span></label>
                            <input type="email" name="email" id="email" placeholder="Enter your email" required>
                        </div>
                        {{-- <div class="form-group">
						<label for="password">Password <span class="reqstar"></span></label>
						<input type="password" name="password" id="password" placeholder="Enter your password" required>
					</div> --}}

                        <div class="form-group">
                            <label for="password">Password <span class="reqstar"></span></label>
                            <div class="password-container">
                                <input type="password" name="password" id="password" placeholder="Enter your password"
                                    required>
                                <i class="toggle-password fas fa-eye-slash" onclick="togglePasswordVisibility()"></i>
                            </div>
                        </div>

                        <div class="signup_buttons_wrapper">

                            <div class="bars_wrapper">
                                <p class="with_bars">Or signup with</p>
                                <a href="{{ route('password.request') }}">Forgot Password?</a>
                            </div>

                            <!-- <div class="signup_buttons">
                                <a href="{{ route('oauth.google.get') }}" class="button google_signup">
                                    <span class="icon">
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect width="16" height="16" fill="#B6B6B6" />
                                            <g id="SignUp">
                                                <rect width="1920" height="964" transform="translate(-1232 -242)"
                                                    fill="white" />
                                                <g id="Group 1000005521">
                                                    <g id="Group 1000005520">
                                                        <g id="Group 1000005517">
                                                            <g id="Group 1000005516">
                                                                <g id="Group 1000005515">
                                                                    <g id="Group 1000005512">
                                                                        <g id="Group 1000005511">
                                                                            <g id="Group 1000005510">
                                                                                <g id="Group 1000005509">
                                                                                    <g id="Google button" opacity="0.8">
                                                                                        <g id="Group 1000005508">
                                                                                            <path id="Vector"
                                                                                                d="M15.8444 6.4332H15.2V6.4H8V9.6H12.5212C11.8616 11.4628 10.0892 12.8 8 12.8C5.3492 12.8 3.2 10.6508 3.2 8C3.2 5.3492 5.3492 3.2 8 3.2C9.2236 3.2 10.3368 3.6616 11.1844 4.4156L13.4472 2.1528C12.0184 0.8212 10.1072 0 8 0C3.582 0 0 3.582 0 8C0 12.418 3.582 16 8 16C12.418 16 16 12.418 16 8C16 7.4636 15.9448 6.94 15.8444 6.4332Z"
                                                                                                fill="#FFC107" />
                                                                                            <path id="Vector_2"
                                                                                                d="M0.922668 4.2764L3.55107 6.204C4.26227 4.4432 5.98467 3.2 8.00027 3.2C9.22387 3.2 10.3371 3.6616 11.1847 4.4156L13.4475 2.1528C12.0187 0.8212 10.1075 0 8.00027 0C4.92747 0 2.26267 1.7348 0.922668 4.2764Z"
                                                                                                fill="#FF3D00" />
                                                                                            <path id="Vector_3"
                                                                                                d="M8.00011 16C10.0665 16 11.9441 15.2092 13.3637 13.9232L10.8877 11.828C10.0575 12.4593 9.0431 12.8008 8.00011 12.8C5.91931 12.8 4.15251 11.4732 3.48691 9.62158L0.878113 11.6316C2.20211 14.2224 4.89091 16 8.00011 16Z"
                                                                                                fill="#4CAF50" />
                                                                                            <path id="Vector_4"
                                                                                                d="M15.8444 6.4331H15.2V6.3999H8V9.5999H12.5212C12.2057 10.4865 11.6373 11.2612 10.8864 11.8283L10.8876 11.8275L13.3636 13.9227C13.1884 14.0819 16 11.9999 16 7.9999C16 7.4635 15.9448 6.9399 15.8444 6.4331Z"
                                                                                                fill="#1976D2" />
                                                                                        </g>
                                                                                        <rect x="-31.25" y="-14.25"
                                                                                            width="234.5" height="44.5"
                                                                                            rx="9.25" stroke="#B3B6DA"
                                                                                            stroke-width="1.5" />
                                                                                    </g>
                                                                                </g>
                                                                            </g>
                                                                        </g>
                                                                    </g>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </svg>
                                    </span>
                                    Signup With Google
                                </a>
                                <a href="{{ route('oauth.facebook.get') }}" class="button facebook_signup">
                                    <span class="icon">
                                        <img src="{{ asset('img/facebook.png') }}" width="20px" />
                                    </span>
                                    Signup With Facebook
                                </a>
                            </div> -->
                        </div>

                        <div class="bottom_row">
                            <a href="javascript:void(0)" class="button"
                                onclick="validate(['basic', 'login'], this)">Login</a>
                            <div class="text">
                                Don't have an account? <a href="{{ route('register') }}">Signup</a>
                            </div>
                        </div>

                    </form>

                </div>
            </div>


        </div>
    </div>
@endsection


<script>
    function togglePasswordVisibility() {
        var passwordInput = document.getElementById("password");
        var eyeIcon = document.querySelector(".toggle-password");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeIcon.classList.remove("fa-eye-slash");
            eyeIcon.classList.add("fa-eye");
        } else {
            passwordInput.type = "password";
            eyeIcon.classList.remove("fa-eye");
            eyeIcon.classList.add("fa-eye-slash");
        }
    }
</script>
