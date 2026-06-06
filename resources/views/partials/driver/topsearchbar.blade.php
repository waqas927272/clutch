<style>
    #header .open-filter-popup {
        display: none !important;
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

    @media screen and (max-width: 768px) {
        
        .bell-icon-notication #msg_img, #msg_count{
            display: none !important;
        }
        .bell-icon-notication.ml-4:nth-child(3) {
            display: none;
        }
    }
</style>
<header id="header" class="header">
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- <div class="container-fluid"> -->
        <a class="navbar-brand" href="{{ route('driver.dashboard') }}"><img src="{{ asset('/img/logos/alt_colored.png') }}"
                alt="{{ route('driver.dashboard') }}"></a>

        <div class="search web-search-box">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path
                    d="M15.75 15.75L11.25 11.25M12.75 7.5C12.75 10.3995 10.3995 12.75 7.5 12.75C4.60051 12.75 2.25 10.3995 2.25 7.5C2.25 4.60051 4.60051 2.25 7.5 2.25C10.3995 2.25 12.75 4.60051 12.75 7.5Z"
                    stroke="#A1A1AA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>

            <form action="{{ route('driver.dashboard') }}" method="GET" style="width: 100%">
                <input type="text" name="search_glob" class="form-control header-search-field"
                    placeholder="Type To Search" autocomplete="off">
            </form>
            <div class="searchResultsPc"></div>
        </div>
        <!-- </form> -->

        <div class="profile d-flex align-items-center">
            <a href="{{ route('driver.dashboard') }}" class="button booking_button book-btn">Book a Car</a>
            <div class="bell-icon-notication ml-4">
                @php
                    $count = auth()->user()->getUnseenNotifications();
                @endphp
                @if ($count > 0)
                    <span class="notification-count">{{ $count }}</span>
                @endif
                <img src="{{ asset('/img/bell-icon.png') }}" class="bell-icon" alt="#" onclick="notifications()">
            </div>

            <div class="bell-icon-notication ml-4">

                @php
                    $countMessages = auth()->user()->getUnseenMessages();
                    $messages = auth()->user()->getMessages();
                @endphp

                @if ($countMessages > 0)
                    <span class="message-count" id="msg_count">{{ $countMessages }}</span>
                @endif

                <img src="{{ asset('/img/chat-hover.png') }}" id="msg_img" class="bell-icon" alt="#" onclick="message(this)">

                <div class="dropdown">
                    <div class="wrapper">
                        <div class="row top">
                            @if (count($messages) > 0)
                                @foreach ($messages as $message)
                                    <div class="notification-item">
                                        <a href="{{ route('chats') }}">{{ $message->sender->getFullName() }}</a>
                                        <p></p>
                                    </div>
                                @endforeach
                            @else
                                No Message !
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- ADDED THE CHATS SECTION HERE TOO -->
            {{ driver_secondary_nav() }}

            <img src="{{ auth()->user()->getProfilePic() }}" class="profile-pic"
                onclick="this.nextElementSibling.classList.toggle('active')">

            <div class="dropdown">
                <div class="wrapper">
                    <div class="row top">
                        <a href="javascript:void(0)" class="name">{{ auth()->user()->getFullName() }}</a>

                        <a class="type">Driver </a>
                    </div>
                    <div class="row with_border">
                        <a href="{{ route('driver.profile') }}">My Profile</a>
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
        .mobile-aside-menu {
            background: #fff;
        }

        .header {
            transition: 1s;
            position: relative;
            box-shadow: 0px 1px 0px 0px rgba(18, 32, 59, 0.1);
            background: #fff;
            top: 0%;
            z-index: -10;
        }
        .MessageCount{
        display : none
    }
        @media screen and (max-width : 768px){
            
            .header.moved-up {
                top: -300% !important;
            }
            .MessageCount{
    display: flex;
    padding: 2px 8px;
    font-size: 13px;
    position: absolute;
    top: -50%;
    right: -23%;
    background: #336aea;
    color: white;
    border-radius: 100%;
}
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
                <button type="button" class="btn btn-primary add-btn switch-owner-dashboard "
                    onclick="window.location = '{{ route('owner.dashboard') }}';">Switch to Owner
                    Dashboard</button>
                <div class="item mobile-item new-item aside-items">
                    <h3>Dashboard</h3>
                    {{ driver_main_nav(auth()->user()) }}

                </div>
                <div class="mobile-item items aside-items">
                    <h3>Settings</h3>
                    {{ driver_secondary_nav() }}
                </div>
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
        <button class="open-filter-popup" id="open-filter-popup">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M8.16666 2.91675H9.33332C10.1488 2.91675 10.8339 3.47446 11.0282 4.22925H12.25C12.4916 4.22925 12.6875 4.42512 12.6875 4.66675C12.6875 4.90837 12.4916 5.10425 12.25 5.10425H11.0282C10.8339 5.85904 10.1488 6.41675 9.33332 6.41675H8.16666C7.20016 6.41675 6.41666 5.63325 6.41666 4.66675C6.41666 3.70025 7.20016 2.91675 8.16666 2.91675ZM1.75 4.22925C1.50838 4.22925 1.3125 4.42512 1.3125 4.66675C1.3125 4.90837 1.50838 5.10425 1.75 5.10425H4.66667C4.90829 5.10425 5.10417 4.90837 5.10417 4.66675C5.10417 4.42512 4.90829 4.22925 4.66667 4.22925H1.75ZM9.33334 8.89587C9.09171 8.89587 8.89584 9.09175 8.89584 9.33337C8.89584 9.575 9.09171 9.77087 9.33334 9.77087H12.25C12.4916 9.77087 12.6875 9.575 12.6875 9.33337C12.6875 9.09175 12.4916 8.89587 12.25 8.89587H9.33334ZM5.83333 7.58337H4.66667C3.85124 7.58337 3.16607 8.14109 2.9718 8.89587H1.75C1.50838 8.89587 1.3125 9.09175 1.3125 9.33337C1.3125 9.575 1.50838 9.77087 1.75 9.77087H2.9718C3.16607 10.5257 3.85124 11.0834 4.66667 11.0834H5.83333C6.79983 11.0834 7.58333 10.2999 7.58333 9.33337C7.58333 8.36688 6.79983 7.58337 5.83333 7.58337Z"
                    fill="white" />
            </svg>
            Filters</button>
    </div>
</header>
<div class="mobileBottomNav">
    <div class="container">
        <div class="navItem <?= active_state('driver_reservations') ?>">
            <a href="<?= route('driver.order.index') ?>" class="navLink active">
                <img src="<?= asset('/img/car.png') ?>" class="img">
                <img src="<?= asset('/img/car-hover.png') ?>" class="hover-img">
                <div style="font-size:12px; margin-top:0px;">Orders</div>

            </a>
        </div>
        <div class="navItem <?= active_state('driver_dashboard') ?>">
            <a href="<?= route('driver.dashboard') ?>" class="navLink">
                <img src="<?= asset('/img/aside-clock.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/aside-clock-hover.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:3px;">Dashboard</div>
            </a>
        </div>
        <div class="navItem <?= active_state('driver_transactions') ?>">
            <a href="<?= route('driver.transaction.index') ?>" class="navLink">
                <img src="<?= asset('/img/aside-icon.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/transaction-hover.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:5px;">Trans</div>
            </a>
        </div>
        <div class="navItem <?= active_state('driver_referrals') ?>">
            <a href="<?= route('driver.referrals') ?>" class="navLink">
                <img src="<?= asset('/img/Group 1000006261.png') ?>" class="img" alt="user">
                <img src="<?= asset('/img/profiles-hover.png') ?>" class="hover-img" alt="#">
                <div style="font-size:12px; margin-top:6px;">Refer</div>

            </a>
        </div>
        <div class="navItem">
            <div class="hamburger-menu"  style=" max-width:40px;">
                <input id="menu__toggle_button" type="checkbox" />
                <label class="menu__btn" for="menu__toggle_button">
                    <div>
                        <span style="margin-bottom:20px"></span>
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
                    <button type="button" class="btn btn-primary add-btn switch-owner-dashboard "
                        onclick="window.location = '{{ route('owner.dashboard') }}';">Switch to Owner
                        Dashboard</button>
                    <div class="item mobile-item new-item aside-items">
                        <h3>Dashboard</h3>
                        {{ driver_main_nav(auth()->user()) }}
                    </div>
                    <div class="terms-and-privacy">
                        <a href="{{ route('driver.refund.request') }}" class="privacy">Refunds</a>
                        <a href="{{ route('get.privacy') }}" class="privacy">Privacy Policy</a>
                        <a href="{{ route('get.terms') }}" class="terms mt-0">Terms & Conditions</a>
                        {{-- <a href="{{ route('home') }}" class="terms mt-0">Move To Website</a> --}}
                    </div>
                    <!-- ADDED THE REFUNDS HERE -->
                    
                    <div class="refund-add-navbar">
                        {{ driver_main_nav(auth()->user()) }}
                    </div>
                    <div class="mobile-item items aside-items">
                        <h3>Settings</h3>
                        {{ driver_secondary_nav() }}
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

<section class="notifications" id="notifications">
    <div class="overlay" onclick="notifications()"></div>
    <div class="wrapper">
        <div class="close_button" onclick="notifications()"><svg width="80" height="84" viewBox="0 0 80 84"
                fill="none" xmlns="http://www.w3.org/2000/svg">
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
            </svg></div>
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
        const mainElement = document.querySelector("#toggle_profile_drop");
        if(mainElement){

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
        const mobileAsideMenu = document.querySelector(".header");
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
