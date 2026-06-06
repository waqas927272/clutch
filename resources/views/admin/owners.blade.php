@extends('layouts.admin')

@section('content')
    <article>

        <style>
            .inner.references {
                padding: 20px 0px;
            }

            .form_section a,
            .first-img a,
            .second-img a {
                background: #336aea;
                color: white;
                padding: 5px 20px;
                border-radius: 10px;
            }

            .form_section .inner {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active {
                color: #336aea !important;
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .img {
                display: none !important
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .hover-img {
                display: flex !important;
            }

            .top_row {
                display: flex;
            }

            .DetailsMb {
                display: none;
            }

            #DataTables_Table_0_wrapper,
            .mobiletable {
                display: none
            }

            .top_row .title {
                color: #141F2B;
                font-family: Rubik;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 26px;
                min-width: 100px;
                letter-spacing: -0.2px;
                margin-left: 13px;
            }

            .tm_tab_switchers {
                display: flex;
            }

            .tm_tab_switchers .tm_tab_switcher {
                cursor: pointer;
                height: 31px;
                width: 138px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 18px;
                margin-right: 10px;
                color: #8F92A1;
                font-family: Rubik;
                font-size: 16px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
                letter-spacing: -0.2px;
            }

            .tm_tab_switchers .tm_tab_switcher.active {
                background: #336AEA;
                color: white;
            }

            .tm_tab:not(.active) {
                display: none;
            }

            table td.actions_column {
                display: flex;
            }

            table td.actions_column a {
                margin: 0 5px;
            }

            .second-img,
            .first-img {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .form_section {
                padding: 0 42px;
            }

            .form_section .section_title {
                position: relative;
                color: #141F2B;
                font-family: Rubik;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 26px;
                letter-spacing: -0.2px;
            }

            .form_section .section_title::after {
                content: '';
                position: absolute;
                height: 1px;
                bottom: -12px;
                left: -58px;
                right: -58px;
                background: #E0E0E0;
            }

            .form_section .inner {
                padding: 36px 0px;
            }

            .form_section.double_image .inner .images {
                display: flex;
                justify-content: space-between;
                margin-left: -26px;
                margin-right: -26px;
            }

            .form_section.double_image .inner .images img {
                width: calc(100% - 12px);
            }

            .form_section .inner .text {
                color: #336AEA;
                font-family: Rubik;
                font-size: 16px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .text span {
                color: #141F2B;
                font-family: Rubik;
                font-size: 18px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .approval_form .title {
                display: flex;
                color: #141F2B;
                font-family: Rubik;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 32.051px;
                margin-top: 24px;
            }

            .form_section .inner .approval_form input {
                padding: 14px 18px;
                width: 100%;
                border: none;
                border-bottom: 1px solid #B3B6DA;
                background: #FFF;
            }

            .form_section .inner .approval_form .buttons .button {
                text-align: center;
                font-family: Rubik;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 26.709px;
                border-radius: 10px;
                padding: 11px 30px;
            }

            .rental-title-listing {
                display: flex;
            }

            .form_section .inner .approval_form .buttons {
                display: flex;
                justify-content: center;
                margin-top: 24px;
            }

            .form_section .inner .approval_form .buttons .button.reject_button {
                border: 1px solid #336AEA;
                color: #336AEA;
                margin-right: 24px;
            }

            .form_section .inner .approval_form .buttons .button.accept_button {
                background: #336AEA;
                color: white;
            }

            .btn_refund {
                display: flex;
                color: #FFF;
                text-align: center;
                font-size: 16px;
                font-weight: 500;
                line-height: 26.709px;
                padding: 10px 30px;
                margin-bottom: 21px;
                border-radius: 10px;
                background: #336AEA;
            }

            .btn_close {
                display: flex;
                color: #FFF;
                text-align: center;
                font-size: 16px;
                font-weight: 500;
                line-height: 26.709px;
                padding: 10px 30px;
                margin-bottom: 21px;
                border-radius: 10px;
                background: gray;
            }

            .verification_btn {
                cursor: pointer;
            }

            .request-box .title {
                display: none;
            }

            .rental-title-listing form {
                gap: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .rental-title-listing form input {
                padding-left: 15px;
                border: 1px solid silver;
                border-radius: 10px;
            }

            .rental-title-listing form button {
                background: #336aea;
                color: white;
                padding: 5px 10px;
                border-radius: 10px;
            }

            .canvas-content {
                border: 0px !important;
            }

            @media screen and (max-width: 1200px) {
                .offcanvas-end {
                    width: 550px !important;
                }

                .form_section .inner {
                    padding: 30px 0px;
                }
            }

            @media screen and (max-width: 768px) {
                .form_section .section_title::after {
                    bottom: 0px !important;
                }

                .inner.references {
                    padding: 10px 0px !important;
                }

                .form_section.double_image .inner .images {
                    flex-direction: column !important;
                    margin-left: 0px !important;
                    margin-right: 0px !important;
                    gap: 10px;
                }

                .form_section.double_image .inner .images img {
                    width: calc(80%);
                    height: auto;
                    object-fit: contain;
                }

                .canvas-rental-title {
                    background: #336AEA !important;
                    border: none !important;
                }

                .canvas-rental-title svg {
                    filter: brightness(0) invert(1);
                    opacity: 1 !important;
                    fill: #fff !important;
                }

                h5.offcanvasRightLabel {
                    color: #fff !important;
                }

                .offcanvas {
                    z-index: 100000;
                }

                .modal-backdrop {
                    z-index: 10001;
                }

                .offcanvas-end {
                    width: 100% !important;
                }

                .inner img {
                    height: 600px;
                    object-fit: scale-down;
                }

                .form_section {
                    padding: 0 20px;
                }

                .request-box .title {
                    display: flex;
                    padding: 12px;
                    width: 100%;
                    text-align: center;
                    background: #336AEA;
                    color: white;
                    color: #141F2B;
                    font-size: 20px;
                    font-weight: 600;
                    line-height: 26px;
                    letter-spacing: -0.2px;
                    margin-right: 32px;
                }

                .rental-title-listing {
                    flex-direction: column;
                    padding-bottom: 15px !important;
                }

                .rental-title-listing form {
                    padding-left: 15px;
                }

                .rental-title-listing form button {
                    border-radius: 0
                }

                .rental-title-listing form input {
                    border-radius: 0
                }

                .request-box ul li h2 {
                    display: none;
                }
            }

            @media screen and (max-width: 550px) {
                .form_section.double_image .inner .images img {
                    width: calc(100%);
                    height: auto;
                    object-fit: contain;
                }
            }

            @media screen and (max-width : 500px) {
                .form_section .inner {
                    padding: 29px 0px;
                }

                .canvas-rental-title {
                    padding: 0px;
                }

                h5.offcanvasRightLabel {
                    font-size: 20px !important;
                }

                #tm_datatable_wrapper,
                .orders_table {
                    display: none
                }

                #DataTables_Table_0_wrapper {
                    display: block
                }

                table.dataTable.mobiletable.no-footer {
                    width: auto !important;
                    overflow-x: hidden;
                }

                .DetailsMb.active {
                    display: flex;
                }

                .rental-title-listing form input {
                    widows: 200px !important;
                }
            }

            @media screen and (max-height : 768px) {
                .DetailsMb {
                    max-height: 77vh !important;
                    overflow: scroll !important;
                }
            }
        </style>
        {{-- <form action="{{ route('admin.user.document.verification') }}" method="POST" id="form-verification">
            @csrf
            <input type="hidden" name="status" />
            <input type="hidden" name="type" />
            <input type="hidden" name="comment" />
            <input type="hidden" name="user_id" />
            <input type="hidden" name="user" value="owner" />
        </form> --}}
        <div class="page reservations dashboard article-container mr-4 driver-owner-table">
            <div class="left left-top dashboard-left-full">

                <div class="orders">
                    <div class="request-box">
                        <div class="rental-title-listing rental-box-title">
                            <div class="title">Owners</div>
                            <ul>
                                <li>
                                    <h2>Owners</h2>
                                </li>
                                <li><a href="{{ route('admin.owners.index') }}"
                                        @if (request()->get('owner_status') != 'verified' && request()->get('owner_status') != 'requested') class="active" @endif>Pending</a></li>

                                <li><a href="{{ route('admin.owners.index', ['owner_status' => 'requested']) }}"
                                        @if (request()->get('owner_status') != 'verified' && request()->get('owner_status') == 'requested') class="active" @endif>Requested</a></li>

                                <li><a href="{{ route('admin.owners.index', ['owner_status' => 'verified']) }}"
                                        @if (request()->get('owner_status') == 'verified') class="active" @endif>Verified</a></li>
                            </ul>
                            <div class="top_row">
                                <form action="{{ route('driver.referrals') }}" method="POST">
                                    @csrf
                                    <input type="text" onkeyup="SearchInput(event)" name="name"
                                        placeholder="Search by name or email..." value="{{ request('name') }}">
                                    {{-- <button type="submit" class="search_button">Search</button> --}}
                                </form>

                            </div>
                        </div>
                        <!-- <div class="top_row top-row-order">
                                                                        <div class="title">
                                                                            Owners
                                                                        </div>
                                                                    </div> -->
                        <table class="mobiletable main_table orders_table  tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>NAME</th>
                                <th>Status</th>
                            </thead>
                            <tbody class="tableBody">
                                @foreach ($users as $u)
                                    @php
                                        $index += 1;
                                        $c = 'verified';
                                    @endphp
                                    <tr class="row {{ $u->status == 'completed' ? 'completed' : 'active' }}">
                                        <td>{{ $u->firstname ?? '' }} {{ $u->lastname ?? '' }}</td>
                                        <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                            <div class="pills">

                                                <div class="pill yellow_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ ucfirst($u->driver_status) }}
                                                </div>
                                            </div>
                                            <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                alt="">
                                        </td>
                                        <div class="DetailsMb DetailsMb{{ $index }}">
                                            <div class="top">
                                                <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                    alt=""
                                                    onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                <h2>User Details</h2>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2> Name</h2>
                                                </div>
                                                <div class=" face_row right">
                                                    <p>{{ $u->firstname ?? '' }} {{ $u->lastname ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2> Role</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $u->role ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Email</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $u->email ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Phone</h2>
                                                </div>
                                                <div class="right">
                                                    <p> {{ $u->phone ?? 'Not Added' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>License Number</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $u->getMetaValue('d_liscence_number') }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Status</h2>
                                                </div>
                                                <div class="right">
                                                    <div class="pills">
                                                        <div class="pill yellow_pill">
                                                            <svg width="8" height="8" viewBox="0 0 8 8"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="4" cy="4" r="4"
                                                                    fill="#22C55E" />
                                                            </svg>
                                                            {{ ucfirst($u->driver_status) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Payment</h2>
                                                </div>
                                                <div class="right">
                                                    <div class="pills">
                                                        <div class="pill blue_pill">
                                                            <svg width="8" height="8" viewBox="0 0 8 8"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="4" cy="4" r="4"
                                                                    fill="#22C55E" />
                                                            </svg>
                                                            {{ ucfirst($u->driver_payment_status) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Actions</h2>
                                                </div>
                                                @if ($u->suspend_status == 'yes')
                                                    <div class="right"><button type="submit" class="btn_close"
                                                            data-toggle="modal" data-target="#activeModal"
                                                            onclick="getUserId({{ $u->id }})">Active</button></div>
                                                @else
                                                    <div class="right actions_column">

                                                        <a href="{{ route('admin.chats', $u->id) }}" class="chat">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                                    fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                            </svg>
                                                        </a>

                                                        <a href="javascript:void(0)" class="view"
                                                            data-bs-toggle="offcanvas"
                                                            data-bs-target="#offcanvasRight_{{ $u->id }}"
                                                            aria-controls="offcanvasRight">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_791_6396)">
                                                                    <path
                                                                        d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path
                                                                        d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_791_6396">
                                                                        <rect width="20" height="20"
                                                                            fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </a>

                                                        <a href="{{ route('admin.edit.user', $u->id) }}" class="edit">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_791_6392)">
                                                                    <path
                                                                        d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                        stroke="#667085" stroke-width="1.66667"
                                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_791_6392">
                                                                        <rect width="20" height="20"
                                                                            fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </a>

                                                        <a href="javascript:void(0)" class="delete" data-toggle="modal"
                                                            data-target="#suspendModal"
                                                            onclick="getUserId({{ $u->id }})">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_1146_14440)">
                                                                    <path
                                                                        d="M10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.125 5.51269 14.4873 1.875 10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125Z"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-miterlimit="10" />
                                                                    <path d="M4.25468 4.25391L15.7453 15.7445"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-miterlimit="10" />
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_1146_14440">
                                                                        <rect width="20" height="20"
                                                                            fill="white" />
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </a>

                                                        @if (Auth::user()->role == 'admin')
                                                            <a href="{{ route('admin.chat.see', $u->id) }}"
                                                                class="chat">
                                                                <svg width="20" height="20" viewBox="0 0 20 20"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path
                                                                        d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                                        fill="#667085" stroke="#667085"
                                                                        stroke-width="0.5" />
                                                                </svg>
                                                            </a>
                                                        @endif

                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                            <thead class="table_head">
                                <tr class="thead-tr">
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Listings</th>
                                    <th>Status</th>
                                    {{-- <th>Payment</th> --}}
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                    @php
                                        $c = $u->owner_status;
                                    @endphp
                                    <tr class="{{ $u->status == 'completed' ? 'completed' : 'active' }}">
                                        <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1"
                                            id="offcanvasRight_{{ $u->id }}"
                                            aria-labelledby="offcanvasRightLabel">
                                            <!-- CANVAS CUSTOM HEADER -->
                                            <div class="canvas-rental-title">
                                                <h5 class="offcanvas-title offcanvasRightLabel" id="offcanvasRightLabel">
                                                    Document Request Verification</h5>
                                                <button type="button" class="btn-close border-0"
                                                    data-bs-dismiss="offcanvas" aria-label="Close">
                                                    <svg width="37" height="36" viewBox="0 0 37 36"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M0.5 18C0.5 13.2261 2.39642 8.64773 5.77208 5.27208C9.14773 1.89642 13.7261 0 18.5 0C23.2739 0 27.8523 1.89642 31.2279 5.27208C34.6036 8.64773 36.5 13.2261 36.5 18C36.5 22.7739 34.6036 27.3523 31.2279 30.7279C27.8523 34.1036 23.2739 36 18.5 36C13.7261 36 9.14773 34.1036 5.77208 30.7279C2.39642 27.3523 0.5 22.7739 0.5 18ZM18.5 2.58191C14.4109 2.58191 10.4892 4.20631 7.59776 7.09776C4.70631 9.98922 3.08191 13.9109 3.08191 18C3.08191 22.0891 4.70631 26.0108 7.59776 28.9022C10.4892 31.7937 14.4109 33.4181 18.5 33.4181C22.5891 33.4181 26.5108 31.7937 29.4022 28.9022C32.2937 26.0108 33.9181 22.0891 33.9181 18C33.9181 13.9109 32.2937 9.98922 29.4022 7.09776C26.5108 4.20631 22.5891 2.58191 18.5 2.58191ZM24.8977 11.605C25.1525 11.8598 25.2956 12.2054 25.2956 12.5658C25.2956 12.9261 25.1525 13.2717 24.8977 13.5265L20.4215 18L24.8977 22.4735C25.1529 22.7287 25.2962 23.0747 25.2962 23.4356C25.2962 23.7965 25.1529 24.1425 24.8977 24.3977C24.6425 24.6529 24.2965 24.7962 23.9356 24.7962C23.5747 24.7962 23.2287 24.6529 22.9735 24.3977L18.5 19.9215L14.0265 24.3977C13.9002 24.524 13.7502 24.6243 13.5851 24.6926C13.42 24.761 13.2431 24.7962 13.0644 24.7962C12.8857 24.7962 12.7088 24.761 12.5437 24.6926C12.3786 24.6243 12.2286 24.524 12.1023 24.3977C11.976 24.2714 11.8757 24.1214 11.8074 23.9563C11.739 23.7912 11.7038 23.6143 11.7038 23.4356C11.7038 23.2569 11.739 23.08 11.8074 22.9149C11.8757 22.7498 11.976 22.5998 12.1023 22.4735L16.5785 18L12.1023 13.5265C11.8471 13.2713 11.7038 12.9253 11.7038 12.5644C11.7038 12.2035 11.8471 11.8575 12.1023 11.6023C12.3575 11.3471 12.7035 11.2038 13.0644 11.2038C13.4253 11.2038 13.7713 11.3471 14.0265 11.6023L18.5 16.0785L22.9735 11.6023C23.0997 11.4757 23.2497 11.3753 23.4148 11.3068C23.5799 11.2383 23.7569 11.2031 23.9356 11.2031C24.1143 11.2031 24.2913 11.2383 24.4564 11.3068C24.6215 11.3753 24.7715 11.4785 24.8977 11.605Z"
                                                            fill="#141F2B" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <!-- CANVASS CUSTOM HEADER -->
                                            <!-- CANVAS BODY  -->
                                            <div class="offcanvas-body">
                                                <div class="canvas-content">
                                                    @php
                                                        $bank_receipt = $u->getMeta('o_bank_receipt');
                                                    @endphp
                                                    @if ($bank_receipt)
                                                        <div class="form_section">
                                                            <div class="section_title">
                                                                Bank Receipt
                                                            </div>
                                                            <div class="inner">

                                                                <img src="{{ $u->getMetaValue('o_bank_receipt') }}"
                                                                    alt="" class="driver_liscence">

                                                                <div class="accepted">
                                                                    @if ($bank_receipt->status == 'pending')
                                                                        <div class="driver_liscence_form approval_form">
                                                                            <div class="title">
                                                                                Add a comment
                                                                            </div>
                                                                            <div class="input">
                                                                                <input type="text" name="comment"
                                                                                    placeholder="write comment here"
                                                                                    id="o_bank_receipt_comment_{{ $u->id }}">
                                                                            </div>
                                                                            <div class="buttons">
                                                                                <div class="button reject_button verification_btn"
                                                                                    data-type="o_bank_receipt"
                                                                                    data-status="rejected"
                                                                                    data-id="{{ $u->id }}">Reject
                                                                                </div>
                                                                                <div class="button accept_button verification_btn"
                                                                                    data-type="o_bank_receipt"
                                                                                    data-status="accepted"
                                                                                    data-id="{{ $u->id }}">Accept
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        {{ $bank_receipt->status }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="form_section" data-name="driver_liscence">
                                                        <div class="section_title">
                                                            Proof of Identity
                                                        </div>
                                                        @php
                                                            $identity = $u->getMeta('o_identity');
                                                        @endphp
                                                        @if ($identity)
                                                            <div class="inner">

                                                                <img src="{{ $u->getMetaValue('o_identity') }}"
                                                                    alt="" class="driver_liscence">

                                                                <!-- Add download button -->
                                                                <div class="buttons">
                                                                    <div class="button">
                                                                        <a href="{{ $u->getMetaValue('o_identity') }}"
                                                                            download class="btn_download">Download</a>
                                                                    </div>
                                                                </div>

                                                                <div class="accepted">
                                                                    @if ($identity->status == 'pending')
                                                                        <div class="driver_liscence_form approval_form">
                                                                            <div class="title">
                                                                                Add a comment
                                                                            </div>
                                                                            <div class="input">
                                                                                <input type="text" name="comment"
                                                                                    placeholder="write comment here"
                                                                                    id="o_identity_comment_{{ $u->id }}">
                                                                            </div>
                                                                            <div class="buttons">
                                                                                <div class="button reject_button verification_btn"
                                                                                    data-type="o_identity"
                                                                                    data-status="rejected"
                                                                                    data-id="{{ $u->id }}">Reject
                                                                                </div>
                                                                                <div class="button accept_button verification_btn"
                                                                                    data-type="o_identity"
                                                                                    data-status="accepted"
                                                                                    data-id="{{ $u->id }}">Accept
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        {{ ucfirst($identity->status) }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- end of form section --}}

                                                    <div class="form_section double_image">
                                                        <div class="section_title" data-name="nin">
                                                            Proof of Identity ID
                                                        </div>
                                                        @php
                                                            $nin = $u->getMeta('o_nin');
                                                        @endphp
                                                        @if ($nin)
                                                            <div class="inner">
                                                                <div class="text">
                                                                    <span>Proof of Identity ID:</span>
                                                                    {{ $u->getMetaValue('o_nin') }}
                                                                </div>
                                                                <div class="accepted">
                                                                    @if ($nin->status == 'pending')
                                                                        <div class="driver_liscence_form approval_form">
                                                                            <div class="title">
                                                                                Add a comment
                                                                            </div>
                                                                            <div class="input">
                                                                                <input type="text" name="comment"
                                                                                    placeholder="write comment here"
                                                                                    id="o_nin_comment_{{ $u->id }}">
                                                                            </div>
                                                                            <div class="buttons">
                                                                                <div class="button reject_button verification_btn"
                                                                                    data-type="o_nin"
                                                                                    data-status="rejected"
                                                                                    data-id="{{ $u->id }}">Reject
                                                                                </div>
                                                                                <div class="button accept_button verification_btn"
                                                                                    data-type="o_nin"
                                                                                    data-status="accepted"
                                                                                    data-id="{{ $u->id }}">Accept
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        {{ ucfirst($nin->status) }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>



                                                    <div class="form_section double_image">
                                                        <div class="section_title" data-name="photos">
                                                            Photos
                                                        </div>
                                                        @php
                                                            $front_photo = $u->getMeta('o_front_photo');
                                                            $side_photo = $u->getMeta('o_side_photo');
                                                        @endphp
                                                        @if ($front_photo && $side_photo)
                                                            <div class="inner">
                                                                <div class="images">

                                                                    <div class="first-img">
                                                                        <img src="{{ $u->getMetaValue('o_front_photo') }}"
                                                                            alt="" class="front_photo">

                                                                        <!-- Add download button -->
                                                                        <div class="buttons">
                                                                            <div class="button">
                                                                                <a href="{{ $u->getMetaValue('o_front_photo') }}"
                                                                                    download
                                                                                    class="btn_download">Download</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="second-img">
                                                                        <img src="{{ $u->getMetaValue('o_side_photo') }}"
                                                                            alt="" class="side_photo">

                                                                        <!-- Add download button -->
                                                                        <div class="buttons">
                                                                            <div class="button">
                                                                                <a href="{{ $u->getMetaValue('o_side_photo') }}"
                                                                                    download
                                                                                    class="btn_download">Download</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                <div class="accepted">
                                                                    @if ($front_photo->status == 'pending' && $side_photo->status == 'pending')
                                                                        <div class="driver_liscence_form approval_form">
                                                                            <div class="title">
                                                                                Add a comment
                                                                            </div>
                                                                            <div class="input">
                                                                                <input type="text" name="comment"
                                                                                    placeholder="write comment here"
                                                                                    id="o_photos_{{ $u->id }}">
                                                                            </div>
                                                                            <div class="buttons">
                                                                                <div class="button reject_button verification_btn"
                                                                                    data-type="o_photos"
                                                                                    data-status="rejected"
                                                                                    data-id="{{ $u->id }}">Reject
                                                                                </div>
                                                                                <div class="button accept_button verification_btn"
                                                                                    data-type="o_photos"
                                                                                    data-status="accepted"
                                                                                    data-id="{{ $u->id }}">Accept
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        {{ ucfirst($front_photo->status) }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- end of form section --}}




                                                    {{-- end of form section --}}
                                                    <div class="form_section double_image">
                                                        <div class="section_title" data-name="bvn">
                                                            NIN Number
                                                        </div>
                                                        @php
                                                            $bvn = $u->getMeta('o_bvn');
                                                        @endphp
                                                        @if ($bvn)
                                                            <div class="inner">
                                                                <div class="text">
                                                                    <span>NIN Number:</span>
                                                                    {{ $u->getMetaValue('o_bvn') }}
                                                                </div>
                                                                <div class="accepted">
                                                                    @if ($bvn->status == 'pending')
                                                                        <div class="driver_liscence_form approval_form">
                                                                            <div class="title">
                                                                                Add a comment
                                                                            </div>
                                                                            <div class="input">
                                                                                <input type="text" name="comment"
                                                                                    placeholder="write comment here"
                                                                                    id="o_bvn_comment_{{ $u->id }}">
                                                                            </div>
                                                                            <div class="buttons">
                                                                                <div class="button reject_button verification_btn"
                                                                                    data-type="o_bvn"
                                                                                    data-status="rejected"
                                                                                    data-id="{{ $u->id }}">Reject
                                                                                </div>
                                                                                <div class="button accept_button verification_btn"
                                                                                    data-type="o_bvn"
                                                                                    data-status="accepted"
                                                                                    data-id="{{ $u->id }}">Accept
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        {{ ucfirst($bvn->status) }}
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- end of form section --}}



                                                </div>


                                            </div>
                                        </div>
                                        <td class="face_row">
                                            @if ($u->role == 'owner')
                                                <a
                                                    href="{{ route('admin.owner.profile', $u->id) }}">{{ $u->getFullName() }}</a>
                                            @elseif($u->role == 'driver')
                                                <a
                                                    href="{{ route('admin.driver.get', $u->id) }}">{{ $u->getFullName() }}</a>
                                            @endif
                                        </td>
                                        <td>{{ $u->role ?? '' }}</td>
                                        <td>{{ $u->email ?? '' }}</td>
                                        <td>{{ $u->phone ?? 'Not Added' }}</td>
                                        <td>{{ $u->listings()->count() }}</td>
                                        <td class="status_column d-table-cell {{ $c }}"
                                            data-col_val="{{ $c }}">
                                            <div
                                                class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                {{ ucfirst($c) }}
                                            </div>
                                        </td>
                                        {{-- <td class="status_column d-table-cell {{ $u->owner_payment_status }}"
                                            data-col_val="{{ $u->owner_payment_status }}">
                                            <div
                                                class="pill blue_pill">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                {{ ucfirst($u->owner_payment_status) }}
                                            </div>
                                        </td> --}}

                                        @if ($u->suspend_status == 'yes')
                                            <td><button type="submit" class="btn_close" data-toggle="modal"
                                                    data-target="#activeModal"
                                                    onclick="getUserId({{ $u->id }})">Active</button></td>
                                        @else
                                            <td class="actions_column d-flex justify-center">
                                                <a href="{{ route('admin.chats', $u->id) }}" class="chat">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                            fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                    </svg>
                                                </a>

                                                <a href="{{ route('admin.edit.user', $u->id) }}" class="edit">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_791_6392)">
                                                            <path
                                                                d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                stroke="#667085" stroke-width="1.66667"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_791_6392">
                                                                <rect width="20" height="20" fill="white" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                                <a href="javascript:void(0)" class="view" data-bs-toggle="offcanvas"
                                                    data-bs-target="#offcanvasRight_{{ $u->id }}"
                                                    aria-controls="offcanvasRight">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_791_6396)">
                                                            <path
                                                                d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                                stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                            <path
                                                                d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                                stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_791_6396">
                                                                <rect width="20" height="20" fill="white" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                                <a href="javascript:void(0)" class="delete" data-toggle="modal"
                                                    data-target="#suspendModal" onclick="getUserId({{ $u->id }})">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1146_14440)">
                                                            <path
                                                                d="M10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.125 5.51269 14.4873 1.875 10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125Z"
                                                                stroke="#667085" stroke-width="2"
                                                                stroke-miterlimit="10" />
                                                            <path d="M4.25468 4.25391L15.7453 15.7445" stroke="#667085"
                                                                stroke-width="2" stroke-miterlimit="10" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1146_14440">
                                                                <rect width="20" height="20" fill="white" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                                @if (Auth::user()->role == 'admin')
                                                    <a href="{{ route('admin.chat.see', $u->id) }}" class="chat">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                                fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                        </svg>
                                                    </a>
                                                @endif

                                            </td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- Suspend Modal -->
        <div class="modal" id="suspendModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 style="font-weight: 600;" class="modal-title" id="exampleModalLabel">Suspend</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                    </div>
                    <form action="{{ route('admin.change.status') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" id="user_id">
                        <input type="hidden" name="suspend_status" value="yes">
                        <div class="modal-body text-center">
                            <h2 style="font-size: 17px; font-weight: bold;">Are you sure you want to Suspend the User?</h2>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn_refund">Suspend</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Active Modal -->
        <div class="modal" id="activeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 style="font-weight: 600;" class="modal-title" id="exampleModalLabel">Active</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.change.status') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" id="user_id_active">
                        <input type="hidden" name="suspend_status" value="no">
                        <div class="modal-body text-center">
                            <h2 style="font-size: 17px; font-weight: bold;">Are you sure you want to Active the User?</h2>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn_refund">Active</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <script>
            function switch_tab(tab) {
                for (let i of document.querySelectorAll('.tm_tab, .tm_tab_switchers .tm_tab_switcher')) {
                    i.classList.remove('active');
                }
                document.querySelector('.tm_tab.tab_' + tab).classList.add('active');
                document.querySelector(`.tm_tab_switchers .tm_tab_switcher[data-tab="${tab}"]`).classList.add('active');
            }
            window.addEventListener('DOMContentLoaded', () => {
                for (let i of document.querySelectorAll('.tm_tab_switchers .tm_tab_switcher')) {
                    i.onclick = () => {
                        switch_tab(i.dataset.tab);
                    }
                }
                // document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
            });

            $(document).ready(function() {
                $('.verification_btn').click(function() {
                    // Prevent default form submission
                    event.preventDefault();

                    var $button = $(this);
                    $button.text('Waiting...');

                    // Gather form data
                    var formData = {
                        status: $(this).attr('data-status'),
                        type: $(this).attr('data-type'),
                        comment: $(`#${$(this).attr('data-type')}_comment_${$(this).attr('data-id')}`)
                            .val(),
                        user_id: $(this).attr('data-id'),
                        user: 'owner'
                    };

                    // AJAX request to submit form data
                    $.ajax({
                        type: 'POST',
                        url: '{{ route('admin.user.document.verification') }}',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            // Handle success response here
                            console.log('Form submitted successfully');
                            console.log('REDIRECT ' + response.redirect);

                            if (response.redirect == true) {
                                sendMailToUser(response.data.id, 'owner');
                            }

                            if (response.msg) {
                                notifier.success(response.msg);
                                $button.hide();
                                if (formData.status === 'accepted') {
                                    $button.closest('.accepted').html('Accepted');
                                } else if (formData.status === 'rejected') {
                                    $button.closest('.accepted').html('Rejected');
                                }
                            } else {
                                $button.show();
                            }
                        },
                        error: function(xhr, status, error) {
                            $button.show();
                            // Handle error response here
                            console.error('Error submitting form:', error);
                        }
                    });
                });
            });

            function sendMailToUser(user_id, role) {
                $.ajax({
                    type: 'POST',
                    url: '{{ route('admin.users.verify.mail') }}',
                    data: {
                        user_id: user_id,
                        role: role,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if (response.msg) {
                            console.log('Eamil Send');
                            window.location.reload();
                        }

                    },
                    error: function(xhr, status, error) {
                        console.error('Error submitting form:', error);
                    }
                });
            }



            const ActiveBar = document.querySelector('#aside .admin_primary_nav .dropdownNav.link:nth-child(1) .accordion');
            ActiveBar.classList.add('active');
            const OpenDetailsMb = (id, bool) => {
                const container = document.querySelector(`.${id}`)
                const row = document.querySelectorAll(`tr.row`)
                if (bool) {
                    container.classList.add("active")
                    document.querySelector(".mobiletable").style.height = "calc(100% - 102px)"
                    row.forEach(element => {
                        if (container.parentElement != element) {
                            element.style.display = "none"
                        }
                    });
                } else {
                    container.classList.remove("active")
                    document.querySelector(".mobiletable").style.height = "calc(100% - 180px)"
                    row.forEach(element => {
                        element.style.display = "flex"
                    });
                }
            }
            @php
            $users = json_encode($users, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            @endphp
            const SearchInput = (e) => {
    let usersJson;
    try {
        usersJson = JSON.parse(@json($users));
    } catch (error) {
        console.error('Error parsing JSON:', error);
        return;
    }

    console.log(usersJson);
    const template = document.createElement("template");
    const searchedResults = document.querySelector("table#tm_datatable tbody");

    const searchedValue = usersJson.filter(item => 
        item.firstname.toLowerCase().startsWith(e.target.value.toLowerCase()) || 
        item.email.toLowerCase().startsWith(e.target.value.toLowerCase())
    );

    if (window.innerWidth <= 500) {
        document.querySelector("table.mobiletable tbody").innerHTML = "";
        searchedValue.forEach(element => {
            template.innerHTML = `
                <tr class="row active odd">
                    <td class="sorting_1">${element.firstname}</td>
                    <td class="numbers" onclick="OpenDetailsMb('DetailsMb${element.id}', true)">
                        <div class="pills">
                            <div class="pill yellow_pill">
                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="4" cy="4" r="4" fill="#22C55E"></circle>
                                </svg>
                                ${element.driver_status}
                            </div>
                        </div>
                        <img src="https://clutch.sn66.me/img/tdRightArrowMb.png" class="tdRightArrowMb" alt="">
                    </td>
                </tr>`;
            document.querySelector("table.mobiletable tbody").append(template.content.firstElementChild);
        });
    } else {
        document.querySelector("table#tm_datatable tbody").innerHTML = "";
        searchedValue.forEach(element => {
            const listingCount = element.listings.length;
            template.innerHTML = `
                <tr class="active odd">
                    <td class="face_row sorting_1">${element.firstname} ${element.lastname}</td>
                    <td>${element.role}</td>
                    <td>${element.email}</td>
                    <td>${element.phone}</td>
                    <td>${listingCount}</td>
                    <td class="status_column d-table-cell pending" data-col_val="pending">
                        <div class="pill yellow_pill">
                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="4" cy="4" r="4" fill="#22C55E"></circle>
                            </svg>
                            ${element.owner_status}
                        </div>
                    </td>
                    <td class="actions_column d-flex justify-center">
                        <a href="https://clutch.sn66.me/admin/chats/${element.id}" class="chat">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z" fill="#000"/>
                            </svg>
                        </a>
                    </td>
                </tr>`;
            document.querySelector("table#tm_datatable tbody").append(template.content.firstElementChild);
        });
    }
};
        </script>
    </article>
@endsection

<script>
    function getUserId(user_id) {
        document.getElementById('user_id').value = user_id;
        document.getElementById('user_id_active').value = user_id;
    }
</script>
