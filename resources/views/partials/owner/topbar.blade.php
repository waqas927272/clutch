<style>

    .messages ul li:nth-child(2){
        display: none;
    }

    .messages ul li:nth-child(1){
        display: none;
    }
    @media screen and (max-width :768px) {
        .messages ul li:nth-child(2){
            display: none;
        }
        
        .messages ul li:nth-child(1){
            display: block;
        }
        .messages ul li:nth-child(1) a .img,
        .messages ul li:nth-child(1) a .text{
            display: none;
        }

        
        .mobileBottomNav .menu__box {
            left: initial !important;
            right: 0 !important;
            height: 640px !important;
            bottom: -1000px !important;
            top: auto;
            width: 100% !important;
            z-index: 10000;
            background: #fff;
            overflow: hidden;
            padding-top: 70px !important;
        }

        #menu-overlay {
            opacity: 0;
            width: 100%;
            height: 100vh;
            position: fixed;
            background: #346BEA;
            z-index: 95;
            left: 0;
            top: 0;
            transition: .25s all;
            pointer-events: none;
        }

        .menu__box.moved-up {
            left: initial;
            right: 0;
            bottom: 0px !important;
        }

        .mobileBottomNav .menu__box .item.mobile-item.new-item.aside-items {
            display: none;
        }

        .mobileBottomNav .hamburger-menu {
            position: relative;
        }

        .mobileBottomNav #menu__toggle {
            width: 100%;
            height: 100%;
            position: absolute;
            z-index: 11;
        }

        #close-menu_box {
            display: none;
            position: absolute;
            top: 30px;
            right: 20px;
            scale: 1.2;
        }

        .mobile-item {
            margin-top: 0;
            padding-bottom: 0;
            padding: 0 20px;
        }

        .mobile-item ul li:nth-child(1) {
            display: none;
        }

        .items ul li:last-child {
            margin-bottom: 0px;
            height: 60px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            border: 1.5px solid #346BEA;
        }

        .menu__box button {
            height: 60px;
            background: #346BEA !important;
            color: #fff !important;
            border-radius: 5px;
        }

        .mobile-item h3 {
            font-weight: 500;
            position: absolute;
            top: 25px;
            font-size: 22px;
            color: #141F2B !important;
        }

        .mobileBottomNav #menu__toggle:checked~.menu__box {
            right: 0
        }

        .mobileBottomNav {
            position: fixed;
            bottom: 0;
            z-index: 100;
            align-items: center;
            background: white;
            width: 100%;
            display: flex;

        }

        .mobileBottomNav .container {
            display: flex;
            width: 100%;
            padding: 0;
            justify-content: space-between;
            align-items: center;
            height: 84px;
            max-width: 100%;
        }

        .page.referrals>.left>.top_row {
            display: none
        }

        .mobileBottomNav .container .navItem {
            width: 20%;
            padding: 20px 0;
            justify-content: center;
            display: flex;
        }

        .mobileBottomNav .container .navItem .menu__btn {
            padding-left: 0 !important;
            padding-bottom: 0;
            position: static !important;
            display: flex;
            justify-content: center;
        }

        .mobileBottomNav .container .navItem.active {
            width: 82px;
            border-top: 2px solid #336AEA;
        }

        .mobileBottomNav .container img.hover-img {
            display: none;
        }

        .mobileBottomNav .container .navItem.active img.hover-img {
            display: flex;
        }

        .mobileBottomNav .container .navItem.active img.img {
            display: none;
        }

        button.add-btn {
            margin-top: 10px;
        }
    }

    @media screen annd (max-width : 450px) {
        .mobileBottomNav .menu__box {
            height: 465px !important;
            padding-top: 94px !important;
        }

        .menu__box button {
            height: 49px;
            border-radius: 0;
        }

        .mobile-item h3 {
            font-weight: 700
        }
    }

    .bell-icon-notication .message-count {
        position: absolute;
        right: 7px;
        top: -8px;
        background: #ff2f2f;
        height: 20px;
        width: 20px;
        border-radius: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 15px;
    }

    .notification-item {
        width: 100%;
        padding: 10px 0px;
        cursor: pointer;
    }

    .notification-item p {
        cursor: pointer;
    }
    .MessageCount{
        display : none
    }

    header{
        transition: 1s;
    }
    @media screen and (max-width: 767px) {
.MessageCount{
    display: flex;
    padding: 2px 8px;
    font-size: 13px;
    position: absolute;
    top: -50%;
    right: -50%;
    background: #336aea;
    color: white;
    border-radius: 100%;
}
        .bell-icon-notication #msg_img,
        #msg_count {
            display: none !important;
        }
        header.moved-up {
            top: -300px !important;
            /* Move the menu up by its height */
        }

    }
    
</style>
<header id="header">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- <div class="container-fluid"> -->
        <a class="navbar-brand" href="{{ route('owner.dashboard') }}"><img src="{{ asset('/img/logos/alt_colored.png') }}"
                alt="{{ route('owner.dashboard') }}"></a>
        {{-- <div class="search web-search-box">
			<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
				<path
					d="M15.75 15.75L11.25 11.25M12.75 7.5C12.75 10.3995 10.3995 12.75 7.5 12.75C4.60051 12.75 2.25 10.3995 2.25 7.5C2.25 4.60051 4.60051 2.25 7.5 2.25C10.3995 2.25 12.75 4.60051 12.75 7.5Z"
					stroke="#A1A1AA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
			</svg>
			<input type="text" class="form-control header-search-field" placeholder="Type To Search">
		</div> --}}
        <!-- </form> -->



        <div class="profile d-flex align-items-center">
            <div class="bell-icon-notication">
                @php
                    $count = auth()->user()->getUnseenNotifications();
                @endphp
                @if ($count > 0)
                    <span class="notification-count">{{ $count }}</span>
                @endif
                <img src="{{ asset('/img/bell-icon.png') }}" class="bell-icon" alt="#" onclick="notifications()">
            </div>

            <!-- <div class="bell-icon-notication ml-4">

                @php
                    $countMessages = auth()->user()->getUnseenMessages();
                    $messages = auth()->user()->getMessages();
                @endphp

                @if ($countMessages > 0)
                    <span class="message-count" id="msg_count">{{ $countMessages }}</span>
                @endif

                <img src="{{ asset('/img/chat-hover.png') }}" id="msg_img" class="bell-icon" alt="#"
                    onclick="message(this)">

                <div class="dropdown">
                    <div class="wrapper">
                        <div class="row top">
                            @if (count($messages) > 0)
                                @foreach ($messages as $message)
                                    <div class="notification-item">
                                        <a href="{{ route('owner.chats') }}">{{ $message->sender->getFullName() }}</a>
                                        <p></p>
                                    </div>
                                @endforeach
                            @else
                                No Message !
                            @endif
                        </div>
                    </div>
                </div>

            </div> -->

            <div class="messages" style="position : relative">
                {{ owner_secondary_nav()}}
            </div>
     
            <!-- ADDED IT IN A SEPARATE DIV SO THAT WE CAN SHOW THE NOTIFICATION COUNT HERE -->
            <!-- <img src="{{ asset('/img/bell-icon.png') }}" class="bell-icon" alt="#" onclick="notifications()"> -->
            <div class="dropdown_trigger d-flex align-items-center"
                onclick="this.nextElementSibling.classList.toggle('active')">
                <img src="{{ auth()->user()->getProfilePic() }}" class="profile-pic"
                    style="height: 48px;width:48px; object-fit:cover;border-radius: 100%;">
                {{-- <h3 class="name mx-3">{{ auth()->user()->getFullName() }}</h3> --}}
                <img src="{{ asset('img/caret-down.png') }}" alt="" class="caret">
            </div>

            <div class="dropdown">
                <div class="wrapper">
                    <div class="row top">
                        <a href="javascript:void(0)" class="name">{{ auth()->user()->getFullName() }}</a>

                        <a class="type">Owner</a>
                    </div>
                    <div class="row with_border">
                        <a href="{{ route('owner.profile') }}">My Profile</a>
                    </div>
                    <div class="row">
                        <a href="{{ route('contact') }}">Contact Us</a>
                    </div>
                    <div class="row">
                        <a href="<?= route('logout') ?>">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <style>
        /* Add these styles to your CSS stylesheet */
        .mobile-aside-menu {
            transition: 0.3s;
            position: relative;
            box-shadow: 0px 1px 0px 0px rgba(18, 32, 59, 0.1);
            background: #fff;
            top: 0%;
            z-index: -10;
            /* Add smooth transition */
        }

    </style>
    <div class="mobile-aside-menu">
        <div class="hamburger-menu">
            <input id="menu__toggle" type="checkbox" />
            <label class="menu__btn" for="menu__toggle">
                <div>
                    <span></span>
                </div>
            </label>
            <ul class="menu__box">
                <button type="button" class="btn btn-primary add-btn"
                    onclick="window.location = '{{ route('owner.listing.create') }}';"><span class="plus">+</span>Add
                    New Listing</button>
                <div class="item mobile-item new-item aside-items">
                    <h3>Dashboard</h3>
                    {{ owner_main_nav() }}
                </div>
                <div class="mobile-item items aside-items">
                    <h3>Setting</h3>
                    {{ owner_secondary_nav() }}
                </div>
                <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                    onclick="window.location = '{{ route('driver.dashboard') }}';">
                    Switch to Driver Dashboard
                </button>
            </ul>
        </div>
        <div class="search mobile-search">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path
                    d="M15.75 15.75L11.25 11.25M12.75 7.5C12.75 10.3995 10.3995 12.75 7.5 12.75C4.60051 12.75 2.25 10.3995 2.25 7.5C2.25 4.60051 4.60051 2.25 7.5 2.25C10.3995 2.25 12.75 4.60051 12.75 7.5Z"
                    stroke="#A1A1AA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <input type="text" class="mobile-text-box" placeholder="Type To Search">
        </div>
    </div>
</header>
<div class="mobileBottomNav">
    <div class="container">
        <div class="navItem <?= active_state('owner_orders') ?>">
            <a href="<?= route('owner.order.index') ?>" class="navLink active">
                <img src="<?= asset('/img/Orentals.png') ?>" class="img">
                <img src="<?= asset('/img/Orentals.png') ?>" class="hover-img">
                <div style="font-size:12px; margin-top:0px;">Orders</div>

            </a>
        </div>
        <div class="navItem <?= active_state('owner_dashboard') ?>">
            <a href="<?= route('owner.dashboard') ?>" class="navLink">
                <img src="<?= asset('/img/Odashboard.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/Odashboard.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:0px;">Dashboard</div>
            </a>
        </div>
        <div class="navItem <?= active_state('owner_listings') ?>">
            <a href="{{ route('owner.listing.create') }}" class="navLink">
                <img src="<?= asset('/img/OcreateListing.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/OcreateListing.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:0px;">Add a Car</div>
            </a>
        </div>
        <div class="navItem <?= active_state('owner_referrals') ?>">
            <a href="<?= route('owner.referrals') ?>" class="navLink">
                <img src="<?= asset('/img/Oreferrals.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/Oreferrals.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:0px;">Refer</div>
            </a>
        </div>
        <div class="navItem">
            <div class="hamburger-menu" style=" max-width:40px;">
                <input id="menu__toggle_button" type="checkbox" style="width: max-content; max-width:60px;"/>
                <label class="menu__btn" for="menu__toggle_button" >
                    <div>
                        <span style="margin-bottom:10px"></span>
                        <div style="font-size:12px; margin-top: 30px; font-weight:400;">Menu</div>
                    </div>
                </label>
                <ul class="menu__box" id="menu__box">
                    <span id="close-menu_box">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 1L15 15M1 15L15 1" stroke="#336AEA" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </span>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('driver.dashboard') }}';">
                        Switch to Driver Dashboard
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.transaction.index') }}';">
                        Transaction
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.settings') }}';">
                        Settings
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('get.privacy') }}';">
                        Privacy Policy
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('get.terms') }}';">
                        Terms And Conditions
                    </button>
                    <div class="item mobile-item new-item aside-items">
                        <h3>Dashboard</h3>
                        {{ driver_main_nav(auth()->user()) }}

                    </div>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.listing.create') }}';">
                        Add New Listing
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.wallet') }}';">
                        My Wallet
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.insurance.index') }}';">
                        Insurance
                    </button>
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.listing.index') }}';">
                        Listings
                    </button>
                    <!-- <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('owner.refund.request') }}';">
                        Refund
                    </button> -->
                    <button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
                        onclick="window.location = '{{ route('home') }}';">
                        Move To Website
                    </button>
                  
                    <div class="mobile-item items aside-items">
                        <h3>Menu</h3>
                        <!-- {{ driver_secondary_nav() }} -->
                    </div>
                </ul>
            </div>
        </div>
    </div>
</div>
<section class="notifications" id="notifications">
    <div class="overlay" onclick="notifications()"></div>
    <div class="wrapper">
        <div class="close_button" onclick="notifications()">

            <svg class="mobile-close" xmlns="http://www.w3.org/2000/svg" width="84" height="80"
                viewBox="0 0 64 68" fill="none">
                <g filter="url(#filter0_d_598_5140)">
                    <path d="M39 30H21M21 30L30 21M21 30L30 39" stroke="#141F2B" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" />
                </g>
                <defs>
                    <filter id="filter0_d_598_5140" x="-4" y="0" width="68" height="68"
                        filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix"
                            values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset dy="4" />
                        <feGaussianBlur stdDeviation="12" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.14 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_598_5140" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_598_5140"
                            result="shape" />
                    </filter>
                </defs>
            </svg>


            <svg class="desktop-close" width="80" height="84" viewBox="0 0 80 84" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <g filter="url(#filter0_d_1357_6785)">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M24 38C24 33.2261 25.8964 28.6477 29.2721 25.2721C32.6477 21.8964 37.2261 20 42 20C46.7739 20 51.3523 21.8964 54.7279 25.2721C58.1036 28.6477 60 33.2261 60 38C60 42.7739 58.1036 47.3523 54.7279 50.7279C51.3523 54.1036 46.7739 56 42 56C37.2261 56 32.6477 54.1036 29.2721 50.7279C25.8964 47.3523 24 42.7739 24 38ZM42 22.5819C37.9109 22.5819 33.9892 24.2063 31.0978 27.0978C28.2063 29.9892 26.5819 33.9109 26.5819 38C26.5819 42.0891 28.2063 46.0108 31.0978 48.9022C33.9892 51.7937 37.9109 53.4181 42 53.4181C46.0891 53.4181 50.0108 51.7937 52.9022 48.9022C55.7937 46.0108 57.4181 42.0891 57.4181 38C57.4181 33.9109 55.7937 29.9892 52.9022 27.0978C50.0108 24.2063 46.0891 22.5819 42 22.5819ZM48.3977 31.605C48.6525 31.8598 48.7956 32.2054 48.7956 32.5658C48.7956 32.9261 48.6525 33.2717 48.3977 33.5265L43.9215 38L48.3977 42.4735C48.6529 42.7287 48.7962 43.0747 48.7962 43.4356C48.7962 43.7965 48.6529 44.1425 48.3977 44.3977C48.1425 44.6529 47.7965 44.7962 47.4356 44.7962C47.0747 44.7962 46.7287 44.6529 46.4735 44.3977L42 39.9215L37.5265 44.3977C37.4002 44.524 37.2502 44.6243 37.0851 44.6926C36.92 44.761 36.7431 44.7962 36.5644 44.7962C36.3857 44.7962 36.2088 44.761 36.0437 44.6926C35.8786 44.6243 35.7286 44.524 35.6023 44.3977C35.476 44.2714 35.3757 44.1214 35.3074 43.9563C35.239 43.7912 35.2038 43.6143 35.2038 43.4356C35.2038 43.2569 35.239 43.08 35.3074 42.9149C35.3757 42.7498 35.476 42.5998 35.6023 42.4735L40.0785 38L35.6023 33.5265C35.3471 33.2713 35.2038 32.9253 35.2038 32.5644C35.2038 32.2035 35.3471 31.8575 35.6023 31.6023C35.8575 31.3471 36.2035 31.2038 36.5644 31.2038C36.9253 31.2038 37.2713 31.3471 37.5265 31.6023L42 36.0785L46.4735 31.6023C46.5997 31.4757 46.7497 31.3753 46.9148 31.3068C47.0799 31.2383 47.2569 31.2031 47.4356 31.2031C47.6143 31.2031 47.7913 31.2383 47.9564 31.3068C48.1215 31.3753 48.2715 31.4785 48.3977 31.605Z"
                        fill="#141F2B" />
                </g>
                <defs>
                    <filter id="filter0_d_1357_6785" x="0" y="0" width="84" height="84"
                        filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix" />
                        <feColorMatrix in="SourceAlpha" type="matrix"
                            values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha" />
                        <feOffset dy="4" />
                        <feGaussianBlur stdDeviation="12" />
                        <feComposite in2="hardAlpha" operator="out" />
                        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.14 0" />
                        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1357_6785" />
                        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1357_6785"
                            result="shape" />
                    </filter>
                </defs>
            </svg>
        </div>
        <div class="main_area">
            <div class="title">Notifications</div>
            <div class="not_list">
                @foreach (auth()->user()->getNotifications() as $n)
                    <a class="not" href="{{ $n['link'] ?? '#' }}">
                        <div class="img" style="background-image:url({{ $n['dp'] }})"></div>
                        <div class="text">
                            <span>{{ $n['body'] }}</span>
                            <div class="time">{{ $n['time'] }}</div>
                            <hr>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
<div id="menu-overlay"></div>
<script>
    function message(dropdown) {
        dropdown.nextElementSibling.classList.toggle('active');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            type: "POST",
            url: '{{ route('message.read') }}',
            success: function(response) {
                $('.message-count').hide();
            },
            error: function(error) {
                console.error(error);
            },
        });
    }

    function notifications() {

        document.body.classList.toggle('notifications_active');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            type: "POST",
            url: '{{ route('notifications.read') }}',
            success: function(response) {
                $('.notification-count').hide();
            },
            error: function(error) {
                console.error(error);
            },
        });
    }
    document.addEventListener("DOMContentLoaded", function() {
        const mainElement = document.querySelector("#toggle_profile_drop") || false;
        if (mainElement) {
            const dropdownElement = mainElement.querySelector("#toggle_profile_drop .dropdown");
            mainElement.addEventListener("click", function(event) {
                // Check if the clicked element is within the dropdown
                if (!dropdownElement.contains(event.target)) {
                    dropdownElement.classList.toggle("active");
                }
            });
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const mobileAsideMenu = document.querySelector("#header");
        const initialTopPosition = mobileAsideMenu.offsetTop;

        let lastScrollPosition = 0;

        window.addEventListener("scroll", function() {
            const scrollPosition = window.scrollY;

            // Check if the current scroll position is greater than the last one
            if (scrollPosition > lastScrollPosition) {
                // Scrolling down, hide the mobile-aside-menu
                mobileAsideMenu.classList.add("moved-up");
            } else {
                mobileAsideMenu.classList.remove("moved-up");
                // Scrolling up, show the mobile-aside-menu
            }

            // Update the last scroll position
            lastScrollPosition = scrollPosition;
        });
    });

    document.getElementById('menu__toggle_button').addEventListener('click', () => {
        document.getElementById('menu__box').classList.add("moved-up");
        document.getElementById('menu-overlay').style.opacity = 0.4;
    });
    document.getElementById('close-menu_box').addEventListener('click', () => {
        document.getElementById('menu__box').classList.remove("moved-up");
        document.getElementById('menu-overlay').style.opacity = 0;
    });
</script>
