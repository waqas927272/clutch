@extends('layouts.admin')

@section('content')
    <article>

        <style>
            .admin_primary_nav .dropdownNav.link .accordion .link.active .active{
                color: #336aea !important;
            }
            
            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .img{
                display: none !important
            }
            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .hover-img{
                display: flex !important;
            }

            .top_row {
                display: flex;
            }
            .DetailsMb {
                        display : none;
                    }
            #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
        }
            .top_row .title2 {
                color: #141F2B;
                font-family: "Rubik", sans-serif;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 26px;
                min-width: 100px;
                letter-spacing: -0.2px;
                margin-left: 13px;
            }

            .dataTables_paginate .paginate_button:not(.previous):not(.next) {
                font-family: "Inter", sans-serif;
            }
            .request-box form {
                gap: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .request-box form input{
                padding-left: 15px;
                border: 1px solid silver;
                border-radius: 10px;
            }
            .request-box form button{
                background: #336aea;
                color: white;
                padding: 5px 10px;
                border-radius: 10px;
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

            /* .tm_tab:not(.active){
           display: none;
          } */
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

            .top-mods-div {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: flex-end;
                margin-top: 2rem;
            }

            .top-mods-div .add-moderator {
                width: 215px;
                height: 48px;
                padding: 10px 30px;
                justify-content: center;
                align-items: center;
                gap: 10px;
                border-radius: 10px;
                border: 1px solid #FFF;
                background: #336AEA;
                color: #FFF;
                text-align: center;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 26.709px;
                /* 166.93% */
            }

            table.dataTable thead>tr>th.sorting,
            table.dataTable thead>tr>th.sorting_asc,
            table.dataTable thead>tr>th.sorting_desc,
            table.dataTable thead>tr>th.sorting_asc_disabled,
            table.dataTable thead>tr>th.sorting_desc_disabled,
            table.dataTable thead>tr>td.sorting,
            table.dataTable thead>tr>td.sorting_asc,
            table.dataTable thead>tr>td.sorting_desc,
            table.dataTable thead>tr>td.sorting_asc_disabled,
            table.dataTable thead>tr>td.sorting_desc_disabled {
                font-family: "Rubik", sans-serif;
            }

            table.dataTable thead>tr>th.sorting:nth-child(1) {
                width: 11% !important;
            }

            table.dataTable thead>tr>th.sorting:nth-child(2) {
                width: 33% !important
            }

            table.dataTable thead>tr>th.sorting:nth-child(4) {
                width: 13% !important;
            }

            .request-box {
                margin-top: 1rem;
            }

            table.tm_table tbody td {
                font-family: 'Rubik', sans-serif;
                gap: 15px;
            }
            @media screen and (max-width: 768px) {
                .top_row .title2{
                    display: none;
                }
                .top-mods-div .add-moderator{
                    border-radius: 0px !important;
                }
                .mods{
                    width: 90% !important;
                }
                .mods .bottom{
                    padding: 24px 40px 32px 40px !important;
                }
                .mods .bottom button,
                .mods .bottom .input input,
                .mods .bottom{
                    width: 100% !important;
                }
                .request-box form{
                    padding-left: 15px;
                }
                .request-box form button{
                    border-radius: 0
                }
                .request-box form input{
                    border-radius: 0
                }
            }
            @media screen and (max-width : 500px) {
                #tm_datatable_wrapper,
                .orders_table {
                    display: none
                }
                .mods .top{
                    padding: 24px 20px 16px 20px !important;
                }
                .mods .bottom{
                        padding: 0px 20px 32px 20px !important;
                    }
                #DataTables_Table_0_wrapper {
                    display: block
                }

                table.dataTable.mobiletable.no-footer {
                    width: auto !important;
                    overflow-x: hidden;
                }
                .DetailsMb.active {
                        display : flex;
                    }
                .request-box form input{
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

        <div class="page moderator-page">
            <div class="left left-top dashboard-left-full">
                <div class="orders">
                    <div class="top-mods-div">
                        <button class="add-moderator" id="add-new-mod">Add New Moderator</button>
                    </div>
                    <div class="request-box">
                        <div class="title">Moderators</div>
                        <div class="top_row top-row-order" style="gap: 30px; align-items: center">
                            <div class="title2">
                                Moderators
                            </div>
                            <div class="top_row">
                                <form action="{{ route('driver.referrals') }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" placeholder="Search by name or email..." value="{{ request('name') }}">
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                        </div>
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
                                    @endphp
                                    <tr class="row {{ $u->status == 'completed' ? 'completed' : 'active' }}">
                                        <td>{{ $u->firstname ?? '' }} {{ $u->lastname ?? '' }}</td>
                                        <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                            {{ $u->email }}
                                            <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb" alt="">
                                        </td>
                                        <div class="DetailsMb DetailsMb{{ $index }}">
                                            <div class="top">
                                                <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                    alt="" onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                <h2>Transaction Details</h2>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2> First Name</h2>
                                                </div>
                                                <div class=" face_row right">
                                                    <p>{{ $u->firstname }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2> Last Name</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $u->lastname }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Email Address</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $u->email }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Actions</h2>
                                                </div>
                                                <div class="right">
                                                    <a href="#" class="edit">
                                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_791_6392)">
                                                                <path
                                                                    d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                    stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                                    stroke-linejoin="round" />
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
                                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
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
                                                    <a href="#" class="delete" onclick="openDeletePopup(this)">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                            viewBox="0 0 20 20" fill="none">
                                                            <path
                                                                d="M2.5 4.99935H4.16667M4.16667 4.99935H17.5M4.16667 4.99935V16.666C4.16667 17.108 4.34226 17.532 4.65482 17.8445C4.96738 18.1571 5.39131 18.3327 5.83333 18.3327H14.1667C14.6087 18.3327 15.0326 18.1571 15.3452 17.8445C15.6577 17.532 15.8333 17.108 15.8333 16.666V4.99935H4.16667ZM6.66667 4.99935V3.33268C6.66667 2.89065 6.84226 2.46673 7.15482 2.15417C7.46738 1.84161 7.89131 1.66602 8.33333 1.66602H11.6667C12.1087 1.66602 12.5326 1.84161 12.8452 2.15417C13.1577 2.46673 13.3333 2.89065 13.3333 3.33268V4.99935M8.33333 9.16602V14.166M11.6667 9.16602V14.166"
                                                                stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                            <thead class="table_head">
                                <tr class="thead-tr">
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email Address</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $u)
                                    <tr class="completed">
                                        <td class="face_row">{{ $u->firstname }}</td>
                                        <td>{{ $u->lastname }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td class="actions_column d-flex justify-center">
                                            <a href="#" class="edit">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_791_6392)">
                                                        <path
                                                            d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                            stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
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
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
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
                                            <a href="#" class="delete" onclick="openDeletePopup(this)">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 20 20" fill="none">
                                                    <path
                                                        d="M2.5 4.99935H4.16667M4.16667 4.99935H17.5M4.16667 4.99935V16.666C4.16667 17.108 4.34226 17.532 4.65482 17.8445C4.96738 18.1571 5.39131 18.3327 5.83333 18.3327H14.1667C14.6087 18.3327 15.0326 18.1571 15.3452 17.8445C15.6577 17.532 15.8333 17.108 15.8333 16.666V4.99935H4.16667ZM6.66667 4.99935V3.33268C6.66667 2.89065 6.84226 2.46673 7.15482 2.15417C7.46738 1.84161 7.89131 1.66602 8.33333 1.66602H11.6667C12.1087 1.66602 12.5326 1.84161 12.8452 2.15417C13.1577 2.46673 13.3333 2.89065 13.3333 3.33268V4.99935M8.33333 9.16602V14.166M11.6667 9.16602V14.166"
                                                        stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                        stroke-linejoin="round" />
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

        <style>
            #overlay {
                display: none;
                position: fixed;
                width: 100%;
                height: 100%;
                z-index: 999;
                background: rgba(0, 0, 0, 0.25);
                backdrop-filter: blur(3px);
                top: 0;
                left: 0;
            }

            .mods {
                display: none;
                background: #fff;
                align-items: center;
                justify-content: center;
                flex-direction: column;
                width: auto;
                height: auto;
                border-radius: 18px;
                border: 1px solid #B3B6DA;
                background: #FFF;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 10000;
            }

            .mods .top {
                text-align: left;
                display: flex;
                width: calc(100% - 13px) !important;
                padding: 24px 30px 16px 30px;
                border-bottom: 1px solid #E0E0E0;
            }

            .mods .top h2 {
                color: #141F2B;
                text-align: center;
                font-family: "Rubik", sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 600;
                line-height: 27.2px;
                letter-spacing: -0.2px;
            }


            #delete-mod .top h2 {
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 40px;
                letter-spacing: 0.56px;
                white-space: nowrap;
                text-align: left;
                text-transform: capitalize;
            }

            #delete-mod .bottom {

                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            #delete-mod .bottom button {
                width: auto !important;
                padding: 10px 30px !important;
            }

            #delete-mod .bottom button:nth-child(1) {
                background: #fff !important;
                border-radius: 10px;
                border: 1px solid #336AEA !important;
                color: #336AEA !important;
                gap: 150px;
            }

            .mods .bottom {
                display: flex;
                flex-direction: column;
                width: auto;
                gap: 8px;
                padding: 24px 59px 32px 59px;
            }

            .mods .bottom .input {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }


            .mods .bottom .input label {
                color: #141F2B;
                font-family: "Rubik", sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 32.051px;
                /* 200.316% */
            }

            .mods .bottom .input label b {
                color: #336AEA;
            }

            #view-mod .bottom input {
                background: #E4E4E4;
                color: #8F92A1;
            }

            .mods .bottom .input input {
                width: 480px;
                height: 46px;
                border-radius: 10px;
                border: 1px solid #B3B6DA;
                background: #FFF;
                padding: 14px 24px;
            }

            .mods .bottom button {
                width: 480px;
                height: 46px;
                background: #336AEA;
                color: #FFF;
                text-align: center;
                font-family: "Rubik", sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 26.709px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-top: 16px;
                border-radius: 10px;
                /* 166.93% */
            }
        </style>

        <div id="overlay"></div>
        <div id="add-mod" class="mods">
            <div class="top">
                <h2>Add New Moderator</h2>
            </div>
            <form action="{{ route('admin.mods.create') }}" method="POST" class="bottom">
                @csrf
                <div class="input">
                    <label for="first_name">First Name <b>*</b></label>
                    <input type="text" name="first_name" placeholder="Enter first name" required>
                </div>
                <div class="input">
                    <label for="last_name">Last Name <b>*</b></label>
                    <input type="text" name="last_name" placeholder="Enter last name" required>
                </div>
                <div class="input">
                    <label for="email">Email Address</label>
                    <input type="text" name="email" placeholder="Enter email address" required>
                </div>
                <div class="input">
                    <label for="password">New Password</label>
                    <input type="password" name="password" placeholder="**********************" required>
                </div>
                <div class="input">
                    <label for="password">Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="**********************" required>
                </div>
                <button type="submit">Add Moderator</button>
            </form>
        </div>

        <div id="edit-mod" class="mods">
            <div class="top">
                <h2>Edit Information</h2>
            </div>
            <div class="bottom">
                <div class="input">
                    <label for="first_name">First Name <b>*</b></label>
                    <input type="text" name="first_name" placeholder="Enter first name">
                </div>
                <div class="input">
                    <label for="last_name">Last Name <b>*</b></label>
                    <input type="text" name="last_name" placeholder="Enter last name">
                </div>
                <div class="input">
                    <label for="email">Email Address</label>
                    <input type="text" name="email" placeholder="Enter email address">
                </div>
                <div class="input">
                    <label for="password">New Password</label>
                    <input type="password" name="password" placeholder="**********************">
                </div>
                <div class="input">
                    <label for="password">Confirm Password</label>
                    <input type="password" name="password" placeholder="**********************">
                </div>
                <button>Add Moderator</button>
            </div>
        </div>


        <div id="view-mod" class="mods">
            <div class="top">
                <h2>View Information</h2>
            </div>
            <div class="bottom">
                <div class="input">
                    <label for="first_name">First Name <b>*</b></label>
                    <input type="text" name="first_name" placeholder="Enter first name" disabled>
                </div>
                <div class="input">
                    <label for="last_name">Last Name <b>*</b></label>
                    <input type="text" name="last_name" placeholder="Enter last name" disabled>
                </div>
                <div class="input">
                    <label for="email">Email Address</label>
                    <input type="text" name="email" placeholder="Enter email address" disabled>
                </div>
                <div class="input">
                    <label for="password">New Password</label>
                    <input type="password" name="password" placeholder="**********************" disabled>
                </div>
                <div class="input">
                    <label for="password">Confirm Password</label>
                    <input type="password" name="password" placeholder="**********************" disabled>
                </div>
                <button>Add Moderator</button>
            </div>
        </div>


        <div id="delete-mod" class="mods">
            <div class="top">
                <h2>Are you sure you want to Delete the Moderator?</h2>
            </div>
            <div class="bottom">
                <button class="back-btn" onclick="closePopup()">Back</button>
                <button onclick="deleteRow()">Delete</button>
            </div>
        </div>

        <script>
            let currentRow;

            function openDeletePopup(button) {
                // Store the reference to the current row
                currentRow = button.closest('tr');
                overlay.style.display = "block";
                // Show the delete popup
                document.getElementById('delete-mod').style.display = 'block';
            }

            function closePopup() {
                // Hide the delete popup
                overlay.style.display = "none";
                document.getElementById('delete-mod').style.display = 'none';
            }

            function deleteRow() {
                // Remove the current row from the table
                currentRow.parentNode.removeChild(currentRow);

                // Hide the delete popup
                closePopup();
            }

            // --------------------------------------------
            // ADD NEW MODERATOR CODE ------------------->>
            document.addEventListener("DOMContentLoaded", function() {
                const addModerator = document.getElementById("add-new-mod");
                const overlay = document.getElementById("overlay");
                const addMod = document.getElementById("add-mod");

                addModerator.addEventListener("click", () => {
                    overlay.style.display = "block";
                    addMod.style.display = "flex";
                });

                overlay.addEventListener("click", () => {
                    overlay.style.display = "none";
                    addMod.style.display = "none";
                    editMod.style.display = "none";
                    viewMod.style.display = "none";
                    document.getElementById('delete-mod').style.display = 'none';
                });


                // --------------------------------------------
                // EDIT MODERATOR CODE ---------------------->>
                // OVERLAY ALREADY IMPORTED 
                const editModerator = document.querySelectorAll('.actions_column .edit')
                const editMod = document.getElementById("edit-mod");

                editModerator.forEach(editButton => {
                    editButton.addEventListener("click", () => {
                        overlay.style.display = "block";
                        editMod.style.display = "flex";
                    });
                });
                // --------------------------------------------
                // VIEW MODERATOR CODE ---------------------->>
                // OVERLAY ALREADY IMPORTED 
                const viewModerator = document.querySelectorAll('.actions_column .view')
                const viewMod = document.getElementById("view-mod");

                viewModerator.forEach(viewButton => {
                    viewButton.addEventListener("click", () => {
                        overlay.style.display = "block";
                        viewMod.style.display = "flex";
                    });
                });

                // --------------------------------------------


            });



            // function switch_tab(tab) {
            // 	for (let i of document.querySelectorAll('.tm_tab, .tm_tab_switchers .tm_tab_switcher')) {
            // 		i.classList.remove('active');
            // 	}
            // 	document.querySelector('.tm_tab.tab_' + tab).classList.add('active');
            // 	document.querySelector(`.tm_tab_switchers .tm_tab_switcher[data-tab="${tab}"]`).classList.add('active');
            // }
            // window.addEventListener('DOMContentLoaded', () => {
            // 	for (let i of document.querySelectorAll('.tm_tab_switchers .tm_tab_switcher')) {
            // 		i.onclick = () => {
            // 			switch_tab(i.dataset.tab);
            // 		}
            // 	}
            // 	document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
            // })
            const ActiveBar = document.querySelector('#aside .admin_primary_nav .dropdownNav.link:nth-child(1) .accordion');
            ActiveBar.classList.add('active');
        </script>
    </article>
@endsection
