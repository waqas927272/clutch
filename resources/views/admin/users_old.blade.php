@extends('layouts.admin')

@section('content')
    <article>

        <style>
            .top_row {
                display: flex;
            }

            .top_row .title {
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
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
                font-family: 'Rubik', sans-serif;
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



            .form_section {
                padding: 0 42px;
            }

            .form_section .section_title {
                position: relative;
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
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
                padding: 36px 67px;
            }

            .form_section.double_image .inner .images {
                display: flex;
                justify-content: space-between;
                margin-left: -26px;
                margin-right: -26px;
            }

            .form_section.double_image .inner .images img {
                width: calc(50% - 12px);
            }

            .form_section .inner .text {
                color: #336AEA;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .text span {
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 18px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .approval_form .title {
                display: flex;
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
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
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 26.709px;
                border-radius: 10px;
                padding: 11px 30px;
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

            .form_section .imgs {
                display: flex;
                gap: 16px;
            }

            .form_section .imgs img {
                width: 49%;
                height: auto;
            }
        </style>
        <div class="page reservations dashboard article-container mr-4">
            <div class="left left-top dashboard-left-full">

                <div class="orders">
                    <div class="request-box">
                        <div class="top_row top-row-order">
                            <div class="title">
                                Users
                            </div>
                            <div class="tm_tab_switchers" id="tm_tab_switchers">
                                <div class="tm_tab_switcher" data-tab="drivers">Drivers</div>
                                <div class="tm_tab_switcher" data-tab="owners">Owners</div>
                            </div>
                        </div>
                        <div class="tabs">
                            <div class="tm_tab tab_drivers">


                                <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                                    <thead class="table_head">
                                        <tr class="thead-tr">
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email Address</th>
                                            <th>Role</th>
                                            <th>Liscence Number</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $u)
                                            @php
                                                $c = 'verified';
                                            @endphp
                                            <tr>
                                                <td class="face_row">{{ $u->firstname }}</td>
                                                <td>{{ $u->lastname }}</td>
                                                <td>{{ $u->email }}</td>
                                                <td>{{ $u->getMetaValue('d_liscence_number') }}</td>
                                                <td class="status_column d-table-cell {{ $c }}"
                                                    data-col_val="{{ $c }}">
                                                    <div
                                                        class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        {{ ucfirst($c) }}
                                                    </div>
                                                </td>
                                                <td class="actions_column d-flex justify-center">
                                                    <a href="{{ route('admin.chats', $u->id) }}" class="chat">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                                fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                        </svg>
                                                    </a>
                                                    <a href="#" class="edit">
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
                                                                    <rect width="20" height="20" fill="white" />
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </a>
                                                    <a href="#" class="delete">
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
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <div class="tm_tab tab_owners">

                                <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                                    <thead class="table_head">
                                        <tr class="thead-tr">
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email Address</th>
                                            <th>No. of Listings</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($users as $u)
                                            @php
                                                $c = 'verified';
                                            @endphp
                                            <tr class="{{ $u->status == 'completed' ? 'completed' : 'active' }}">
                                                <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1"
                                                    id="offcanvasowner_{{ $u->id }}"
                                                    aria-labelledby="offcanvasRightLabel">
                                                    <!-- CANVAS CUSTOM HEADER -->
                                                    <div class="canvas-rental-title">
                                                        <h5 class="offcanvas-title offcanvasRightLabel"
                                                            id="offcanvasRightLabel">Document Request Verification</h5>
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
                                                            <div class="form_section" data-name="driver_liscence">
                                                                <div class="section_title">
                                                                    Proof Of Identity
                                                                </div>
                                                                <div class="inner">

                                                                    <img src="{{ $u->getMetaValue('d_driver_liscence') }}"
                                                                        alt="" class="driver_liscence">
                                                                    <div class="text" style="margin-top: 16px;">
                                                                        <span>NIN Number</span>
                                                                        {{ $u->getMetaValue('d_bvn') }}
                                                                    </div>
                                                                    <div class="driver_liscence_form approval_form">
                                                                        <div class="title">
                                                                            Add a comment
                                                                        </div>
                                                                        <div class="input">
                                                                            <input type="text" name="comment"
                                                                                placeholder="write comment here">
                                                                        </div>
                                                                        <div class="buttons">
                                                                            <div class="button reject_button">Reject</div>
                                                                            <div class="button accept_button">Accept</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>




                                                            <div class="form_section" data-name="driver_liscence">
                                                                <div class="section_title">
                                                                    Owner's Photo
                                                                </div>
                                                                <div class="inner">

                                                                    <div class="imgs">

                                                                        <img src="{{ $u->getMetaValue('d_front_photo') }}"
                                                                            alt="" class="front_photo">
                                                                        <img src="{{ $u->getMetaValue('d_side_photo') }}"
                                                                            alt="" class="side_photo">
                                                                    </div>
                                                                    <div class="driver_liscence_form approval_form">
                                                                        <div class="title">
                                                                            Add a comment
                                                                        </div>
                                                                        <div class="input">
                                                                            <input type="text" name="comment"
                                                                                placeholder="write comment here">
                                                                        </div>
                                                                        <div class="buttons">
                                                                            <div class="button reject_button">Reject</div>
                                                                            <div class="button accept_button">Accept</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="form_section double_image">
                                                                <div class="section_title" data-name="bvn">
                                                                    BVN
                                                                </div>
                                                                <div class="inner">
                                                                    <div class="text">
                                                                        <span>BVN Number:</span>
                                                                        {{ $u->getMetaValue('d_bvn') }}
                                                                    </div>
                                                                    <div class="driver_liscence_form approval_form">
                                                                        <div class="title">
                                                                            Add a comment
                                                                        </div>
                                                                        <div class="input">
                                                                            <input type="text" name="comment"
                                                                                placeholder="write comment here">
                                                                        </div>
                                                                        <div class="buttons">
                                                                            <div class="button reject_button">Reject</div>
                                                                            <div class="button accept_button">Accept</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- end of form section --}}



                                                        </div>


                                                    </div>
                                                </div>
                                                <td class="face_row">{{ $u->firstname }}</td>
                                                <td>{{ $u->lastname }}</td>
                                                <td>{{ $u->email }}</td>
                                                <td>{{ $u->listings()->count() }}</td>
                                                <td class="status_column d-table-cell {{ $c }}"
                                                    data-col_val="{{ $c }}">
                                                    <div
                                                        class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        {{ ucfirst($c) }}
                                                    </div>
                                                </td>
                                                <td class="actions_column d-flex justify-center">
                                                    <a href="#" class="edit">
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

                                                    <a href="javascript:void(0)" class="view"
                                                        data-bs-toggle="offcanvas"
                                                        data-bs-target="#offcanvasowner_{{ $u->id }}"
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
                                                                    <rect width="20" height="20" fill="white" />
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </a>
                                                    <a href="#" class="delete">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M2.5 4.99935H4.16667M4.16667 4.99935H17.5M4.16667 4.99935V16.666C4.16667 17.108 4.34226 17.532 4.65482 17.8445C4.96738 18.1571 5.39131 18.3327 5.83333 18.3327H14.1667C14.6087 18.3327 15.0326 18.1571 15.3452 17.8445C15.6577 17.532 15.8333 17.108 15.8333 16.666V4.99935H4.16667ZM6.66667 4.99935V3.33268C6.66667 2.89065 6.84226 2.46673 7.15482 2.15417C7.46738 1.84161 7.89131 1.66602 8.33333 1.66602H11.6667C12.1087 1.66602 12.5326 1.84161 12.8452 2.15417C13.1577 2.46673 13.3333 2.89065 13.3333 3.33268V4.99935M8.33333 9.16602V14.166M11.6667 9.16602V14.166"
                                                                stroke="#667085" stroke-width="1.66667"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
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
                document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
            })
        </script>
    </article>
@endsection
