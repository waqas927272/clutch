@extends('layouts.admin')

@section('content')
    <style>
        .top_row,
        .tm_tab .top_row {
            position: sticky;
            left: 0;
            padding: 24px 31px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #E0E0E0;
        }

        .top_row.mt-3 {
            padding-left: 0px;
            padding-right: 0px;
            border: none !important;
        }

        .form-container,
        .top_row.mt-3 .form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .tm_tab .top_row .form {
            display: flex !important;
            align-items: center !important;
            gap: 10px;
        }

        .top_row input,
        .top_row select {
            padding: 5px 10px;
            height: 45px;
        }

        .top_row button,
        .tm_tab .top_row button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            height: 45px;
            padding: 10px 20px;
            margin-right: 0px;
            margin-left: 0 !important;
        }

        body input,
        body select,
        body textarea {
            padding: 16px;
            border-radius: 10px;
            border: 1px solid var(--gray-200, #E4E4E7);
            background: var(--base-white, #FFF);
        }


        .popup:not(.active) {
            display: none;
        }

        .popup .overlay {
            position: fixed;
            z-index: 14;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: #0000005e;
        }

        .popup .content {
            position: fixed;
            z-index: 15;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
        }

        .popup .content .title {
            color: #141F2B;
            font-size: 20px;
            font-weight: 600;
            padding-bottom: 12px;
            border-bottom: 1px solid #E0E0E0;
            margin-bottom: 14px;
        }

        .popup .content .submit {
            padding: 10px 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            text-align: center;
            font-size: 16px;
            line-height: 26.709px;
            font-weight: 500;
            background: #336AEA;
            color: white;
        }

        .popup .content .submit.disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .page.wallet>.left>.balance_row .card {
            width: 653px;
            height: 225px;
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: rgba(51, 106, 234, 0.10);
            justify-content: space-between;
        }

        .page.wallet>.left>.balance_row .card .bottom {
            display: flex;
            justify-content: space-between;
            padding-bottom: 17px;
            padding: 24px 18px 32px 18px;
            align-items: center;
        }

        table.tm_table tbody td span {
            margin: auto;
        }

        .page.wallet>.left>.balance_row {
            margin-bottom: 24px;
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

        .rental-box-title {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .tm_tab {
            display: none;
        }

        .tm_tab.active {
            display: block;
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
            justify-content: space-between;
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

        .form_section .inner .approval_form .transactiondetails {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 22px;
        }

        .form_section .inner .approval_form .text {
            display: flex;
            width: 326px;
            justify-content: space-between;
        }

        .form_section .inner .approval_form .text p {
            color: #336AEA;

            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-weight: 600;
            line-height: 27.2px;
            /* 170% */
            letter-spacing: -0.2px;
            text-transform: uppercase;
        }

        .form_section .inner .approval_form .text p:nth-child(2) {
            color: #727272;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 27.2px;
            /* 170% */
            letter-spacing: -0.2px;
        }

        .search_button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            margin-left: 10px;
        }

        .DetailsMb {
            display: none;
        }

        #DataTables_Table_0_wrapper {
            display: none
        }

        @media screen and (max-width: 1440px) {
            .top_row.card_top_row {

                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .rental-box-title {
                padding: 0px !important;
            }
        }

        @media screen and (max-width: 1169px) {
            article {
                padding-top: 120px !important;
            }
        }

        @media screen and (max-width: 1024px) {

            .top_row,
            .tm_tab .top_row {
                position: sticky;
                left: 0;
                padding: 15px 10px;
                display: flex;
                align-items: center;
                border-bottom: 1px solid #E0E0E0;
            }

            .rental-box-title ul {
                gap: 0px;
            }
        }

        @media screen and (max-width: 768px) {

            .top_row,
            .tm_tab .top_row {

                flex-direction: column;
                align-items: flex-start;
            }

            .page.wallet>.left>.orders,
            .page.wallet>.left>.balance_row .card {
                border-radius: 0px;
                width: 100%;
            }

            .top_row button,
            .tm_tab .top_row button {
                border-radius: 0px;
                height: 40px;
                width: 48%;
                padding: 10px 20px;
                margin-right: 0px;
            }

            .top_row input,
            .top_row select {
                padding: 5px 10px;
                height: 40px;
                width: 140px;
                border-radius: 0px;
            }

            .top_row.card_top_row {
                gap: 0px !important;
                padding: 0px !important;
            }

            .top_row.card_top_row .title {
                padding: 12px;
                width: 100%;
                text-align: center;
                background: #336AEA;
                color: white;
            }

            .top_row.card_top_row .tm_tab_switchers {
                padding-top: 9px;
                padding-bottom: 9px;
                padding-left: 10px;
                padding-right: 10px;
                width: 100%;
                flex-wrap: wrap;
            }

            .tm_tab_switchers .tm_tab_switcher {
                margin: 0px !important;
                width: auto !important;
                border-radius: 0px !important;
                min-width: 79px;
                height: 35px;
                padding: 0px 10px;
                border: 1px solid #336AEA;
            }

            .rental-box-title ul {
                gap: 10px;
            }

            .page.wallet>.left>.balance_row .card {
                padding: 0px !important;
                height: 180px !important;
            }

            .page.wallet>.left>.balance_row .card .bottom {
                padding: 16px 10px 10px 10px !important;
            }

            .page.wallet>.left>.balance_row .card .card_title {
                font-size: 20px !important;
                font-weight: 600;
                padding: 12px;
                width: 100%;
                text-align: center;
                background: #336AEA;
                color: #fff;
                line-height: 26px;
                letter-spacing: -0.2px;
                margin-right: 32px;
            }

            .form-container div,
            form.form div {
                width: 48%;
                flex-direction: column !important;
                display: flex;
            }

            .orders_table button {
                margin-top: 10px;
            }

            .page.wallet>.left>.balance_row .card .bottom {
                height: 100%;
            }

            .page.wallet>.left>.balance_row .card .bottom .value {
                font-size: 50px !important;
                font-family: Rubik, sans-serif !important;
            }

            .card_top_row {
                background: #fff !important;
            }

            .tm_tab button {
                margin-top: 10px;
            }

            .top_row input,
            .top_row select {
                padding: 5px 10px;
                height: 40px;
                width: 100%;
                border-radius: 0px;
            }

            .page.wallet>.left>.balance_row .card {
                background: #fff !important;
            }
        }

        @media screen and (max-width: 500px) {
            .page.wallet>.left>.balance_row .card .bottom .value {
                font-size: 40px !important;
                font-family: Rubik, sans-serif !important;
            }

            article .static.dashboard-left-full {
                padding-top: 0px;
            }

            .wallet.dashboard table.dataTable.no-footer,
            .driver-owner-table table.dataTable.no-footer {
                width: 100% !important;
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

            .DetailsMb .right a {
                width: 22px;
            }

            .filter-list ul {
                flex-wrap: wrap;
                row-gap: 23px;
            }
        }

        @media screen and (max-height : 768px) {
            .DetailsMb {
                max-height: 77vh !important;
                overflow: scroll !important;
            }
        }
    </style>
    <article class="page wallet dashboard">
        <div class="left left-top dashboard-left-full static">
            <div class="main_title_row wallet-main-title">
                <div class="title_left wallet-title-left">
                    My Wallet
                </div>

                <div class="buttons_right">
                    {{-- <a href="javascript:void(0)" class="button blue" onclick="toggle_withdraw()">Withdraw</a> --}}
                </div>
            </div>
            <div class="top_row mt-3">

                <form class="form" action="{{ route('admin.payment.index') }}" method="POST" id="filterForm">
                    @csrf
                    <div class="from">
                        <label for="">From Date</label>
                        <input type="date" name="from_date_revnue" value="{{ request('from_date_revnue') }}"
                            id="from_date_revnue" required>
                    </div>

                    <div class="to">
                        <label for="">To Date</label>
                        <input type="date" name="to_date_revnue" value="{{ request('to_date_revnue') }}"
                            id="to_date_revnue" required>
                    </div>

                    <!-- <div class="type">
                                                                    <label for="search_type">Search Type:</label>
                                                                    <select name="search_type" id="search_type">
                                                                        <option value="">Select</option>
                                                                        <option value="daily">Daily</option>
                                                                        <option value="weekly">Weekly</option>
                                                                        <option value="monthly">Monthly</option>
                                                                    </select>
                                                                </div>

                                                                <div class="search-date">
                                                                    <label for="search_date">Search Date:</label>
                                                                    <input type="date" name="search_date" id="search_date">
                                                                </div> -->

                    <button type="submit" class="search_button">Search</button>
                    <button type="button" class="reset_button" onclick="resetFilter()">Reset</button>
                </form>

            </div>
            <div class="balance_row wallet-card-row">
                <div class="card wallet-card avail">
                    <div class="card_title">Total Revenue</div>
                    <div class="bottom">
                        <svg xmlns="http://www.w3.org/2000/svg" width="78" height="78" viewBox="0 0 78 78"
                            fill="none">
                            <rect x="0.5" y="0.5" width="77" height="77" rx="17.5" fill="#336AEA"
                                stroke="#B3B6DA" />
                            <path
                                d="M21.7676 32.9531H26.0757V19.9531H30.3839L37.7508 32.9531H47.6164V19.9531H51.9246V32.9531H56.2327V37.2865H51.9246V41.6198H56.2327V45.9531H51.9246V58.9531H47.6164L40.228 45.9531H30.3839V58.9531H26.0757V45.9531H21.7676V41.6198H26.0757V37.2865H21.7676V32.9531ZM30.3839 32.9531H32.818L30.3839 28.6848V32.9531ZM30.3839 37.2865V41.6198H37.7508L35.2951 37.2865H30.3839ZM47.6164 50.2865V45.9531H45.1392L47.6164 50.2865ZM40.2064 37.2865L42.6836 41.6198H47.6164V37.2865H40.2064Z"
                                fill="white" />
                        </svg>
                        <div class="value">{{ tm_curr() }}
                            <span>{{ adminTotalBalance(request('from_date_revnue'), request('to_date_revnue'), request('search_type'), request('search_date')) }}</span>
                        </div>

                        {{-- <div class="value">{{ tm_curr() }} <span>{{ adminTotalBalance() }}</span></div> --}}
                    </div>
                </div>
            </div>
            <div class="orders">
                <div class="top_row card_top_row">
                    <div class="title" style="white-space: nowrap; font-weight: 700;">
                        Transactions History
                    </div>
                    <div class="rental-title-listing rental-box-title">
                        <ul class="tm_tab_switchers">
                            <li><a class="tm_tab_switcher" data-tab="cards" class="active">Card</a></li>
                            <li><a class="tm_tab_switcher" data-tab="bank">Order Transaction</a></li>
                            <li><a class="tm_tab_switcher" data-tab="listing">Listing Transaction</a></li>
                            <li><a class="tm_tab_switcher" data-tab="profile">Profile Transaction</a></li>
                        </ul>
                    </div>
                </div>
                <div class="tabs">

                    <div id="tm_datatable_wrapper " class="tm_tab active tab_cards dataTables_wrapper no-footer">
                        <table class="mobiletable main_table orders_table  tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>Driver Name</th>
                                <th>Owner Name</th>
                            </thead>
                            <tbody class="tableBody">
                                @if (count($trans) > 0)
                                    @foreach ($trans as $key => $tran)
                                        @php
                                            $index += 1;
                                            $amount = $tran->amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $owner_name = $tran->order->listing->user;
                                            $car_name = $tran->order->listing;
                                            $bank_name = $tran->bank_detail;
                                        @endphp
                                        <tr class="row ">
                                            <td>{{ $tran->user->getFullName() }}</td>
                                            <td class="numbers"
                                                onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                                {{ $owner_name->getFullName() }}
                                                <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                    alt="">
                                            </td>
                                            <div class="DetailsMb DetailsMb{{ $index }}">
                                                <div class="top">
                                                    <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                        alt=""
                                                        onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                    <h2>Transaction Details</h2>
                                                </div>
                                                {{-- <img src="{{ $list->getImage() }}" alt="" class="table-img"> --}}

                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2> Date</h2>
                                                    </div>
                                                    <div class=" face_row right">
                                                        <p>{{ $tran->getDate('F d, Y') }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Driver Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $tran->user->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Owner Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $owner_name->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Car Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $car_name->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Bank Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->bank_name ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Account Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->account_name ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Account Number</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->account_number ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Amount</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>₦ &nbsp;{{ number_format(abs($amount)) }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>STATUS</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $tran->transactionStatus() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Action</h2>
                                                    </div>
                                                    <div class="right">
                                                        <a href="javascript:void(0)" class="view" data-toggle="modal"
                                                            data-target="#receiptModal_{{ $tran->id }}">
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
                                                    </div>
                                                </div>

                                            </div>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>
                        <table class="orders_table main_table tm_table dataTable no-footer tm_datatable"
                            aria-describedby="tm_datatable_info">
                            <thead class="table_head">
                                <tr>
                                    <th>
                                        Payment ID</th>
                                    <th>
                                        Payment Method</th>
                                    <th>
                                        Send by</th>
                                    <th>Send to</th>
                                    <th>Invoice Date</th>
                                    <th>Due Date
                                    </th>
                                    <th>Status
                                    </th>
                                    <th></th>
                                </tr>
                            </thead>
                            <div class="top_row">
                                <form class="form" action="{{ route('admin.payment.index') }}" method="POST">
                                    @csrf
                                    <div class="form-container">
                                        <div class="from">
                                            <label for="">From Date</label>
                                            <input type="date" name="from_date" value="{{ request('from_date') }}">
                                        </div>
                                        <div class="to">
                                            <label for="">To Date</label>
                                            <input type="date" name="to_date" value="{{ request('to_date') }}"
                                                required>
                                        </div>
                                    </div>
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                            <tbody>
                                <tr class="red odd">
                                    {{-- <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1" id="offcanvasRight_1"
                                        aria-labelledby="offcanvasRightLabel">
                                        <!-- CANVAS CUSTOM HEADER -->
                                        <div class="canvas-rental-title">
                                            <h5 class="offcanvas-title offcanvasRightLabel" id="offcanvasRightLabel">
                                                Transactions History</h5>
                                            <button type="button" class="btn-close border-0" data-bs-dismiss="offcanvas"
                                                aria-label="Close">
                                                <svg width="37" height="36" viewBox="0 0 37 36" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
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

                                                    <div class="inner" style="padding-left : 0">

                                                        <img src="" alt="" class="driver_liscence">
                                                        <div class="driver_liscence_form approval_form">
                                                            <div class="transactiondetails">

                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                                <div class="text">
                                                                    <p>Payment Id</p>
                                                                    <p>#00123521</p>
                                                                </div>
                                                            </div>
                                                            <div class="buttons">
                                                                <div class="button accept_button">Refund</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div> --}}
                                    <td>#00123521</td>
                                    <td>MasterCard 404</td>
                                    <td>Andrew Lee</td>
                                    <td>Peter Parkar</td>
                                    <td>March 16, 2023</td>
                                    <td>March 16, 2023</td>
                                    <td style="display : table-cell"><span class="review">Review</span></td>

                                    <td style="display : table-cell" class="view" data-bs-toggle="offcanvas"
                                        data-bs-target="#offcanvasRight_1" aria-controls="offcanvasRight"><span
                                            class="review">Active</span></td>

                                </tr>
                            </tbody>
                        </table>

                    </div>

                    <div id="tm_datatable_wrapper " class="tm_tab tab_bank dataTables_wrapper no-footer">
                        <table class="mobiletable main_table orders_table  tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>Driver NAME</th>
                                <th>Owner Name</th>
                            </thead>
                            <tbody class="tableBody">
                                @if (count($trans) > 0)
                                    @foreach ($trans as $key => $tran)
                                        @php
                                            $index += 1;
                                            $amount = $tran->amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $owner_name = $tran->order->listing->user;
                                            $car_name = $tran->order->listing;
                                            $bank_name = $tran->bank_detail;
                                        @endphp
                                        <tr class="row ">
                                            <td>{{ $tran->getDate('F d, Y') }}</td>
                                            <td class="numbers"
                                                onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                                {{ $owner_name->getFullName() }}
                                                <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                    alt="">
                                            </td>
                                            <div class="DetailsMb DetailsMbOrder{{ $index }}">
                                                <div class="top">
                                                    <img src="{{ asset('img/tdDetailsArrow.png') }}"
                                                        class="closeDetailsMb" alt=""
                                                        onclick="OpenDetailsMb('DetailsMbOrder{{ $index }}', false)">
                                                    <h2>Transaction Details</h2>
                                                </div>
                                                {{-- <img src="{{ $list->getImage() }}" alt="" class="table-img"> --}}

                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2> Date</h2>
                                                    </div>
                                                    <div class=" face_row right">
                                                        <p>{{ $tran->getDate('F d, Y') }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Driver Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $tran->user->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Owner Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $owner_name->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Car Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $car_name->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Bank Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->bank_name ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Account Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->account_name ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Account Number</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $bank_name->account_number ?? '' }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Amount</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>₦ &nbsp;{{ number_format(abs($amount)) }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Status</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $tran->transactionStatus() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Action</h2>
                                                    </div>
                                                    <div class="right">
                                                        <a href="javascript:void(0)" class="view" data-toggle="modal"
                                                            data-target="#receiptModal_{{ $tran->id }}">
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
                                                    </div>
                                                </div>

                                            </div>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>

                        <table class="orders_table main_table tm_table dataTable no-footer" id="tm_datatable"
                            aria-describedby="tm_datatable_info">
                            <thead class="table_head">
                                <tr>
                                    <th>Date</th>
                                    <th>Driver Name</th>
                                    <th>Owner Name</th>
                                    <th>Car Name</th>
                                    <th>Bank Name</th>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <div class="top_row">
                                <form class="form" action="{{ route('admin.payment.index') }}" method="POST">
                                    @csrf
                                    <div class="form-container">
                                        <div class="from">
                                            <label for="">From Date</label>
                                            <input type="date" name="from_date" class="from_date">
                                        </div>
                                        <div class="to">
                                            <label for="">To Date</label>
                                            <input type="date" name="to_date" class="to_date" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                            <tbody>

                                @if (count($trans) > 0)
                                    @foreach ($trans as $key => $tran)
                                        <tr class="red odd">

                                            {{-- Receipt Modal Start --}}
                                            <div class="modal fade" id="receiptModal_{{ $tran->id }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h3 class="modal-title" id="exampleModalLabel">
                                                                {{ $tran->transactionStatus() }}</h3>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <img src="{{ asset(getReceipt($tran->order_id)) }}"
                                                                width="100%" alt="" class="driver_liscence">
                                                            <div class="text" style="margin-top: 15px;">
                                                                <span>Status: </span>
                                                                {{ $tran->transactionStatus() }}
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn_close"
                                                                data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Receipt Modal End --}}

                                            @php
                                                $amount = $tran->amount;
                                                $p = $amount >= 0;
                                                $c = $p ? 'green' : 'red';
                                                $owner_name = $tran->order->listing->user;
                                                $car_name = $tran->order->listing;
                                                $bank_name = $tran->bank_detail;
                                            @endphp
                                            <td>{{ $tran->getDate('F d, Y') }}</td>
                                            <td>{{ $tran->user->getFullName() }}</td>
                                            <td>{{ $owner_name->getFullName() }}</td>
                                            <td>{{ $car_name->getFullName() }}</td>
                                            <td>{{ $bank_name->bank_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_number ?? '' }}</td>
                                            <td data-col_val="{{ $amount ?? '' }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            <td>{{ $tran->transactionStatus() }}</td>
                                            <td class="actions_column d-flex justify-center">

                                                <a href="javascript:void(0)" class="view" data-toggle="modal"
                                                    data-target="#receiptModal_{{ $tran->id }}">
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

                                            </td>
                                        </tr>
                                    @endforeach
                                @endif


                            </tbody>
                        </table>

                    </div>

                    <div id="tm_datatable_wrapper " class="tm_tab tab_listing dataTables_wrapper no-footer">
                        <table class="orders_table main_table tm_table dataTable no-footer" id="tm_datatable"
                            aria-describedby="tm_datatable_info">
                            <thead class="table_head">
                                <tr>
                                    <th>Date</th>
                                    <th>Owner Name</th>
                                    <th>Bank Name</th>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <div class="top_row">
                                <form class="form" action="{{ route('admin.payment.index') }}" method="POST">
                                    @csrf
                                    <div class="form-container">
                                        <div class="from">
                                            <label for="">From Date</label>
                                            <input type="date" name="from_date" value="{{ request('from_date') }}"
                                                class="from_date">
                                        </div>
                                        <div class="to">
                                            <label for="">To Date</label>
                                            <input type="date" name="to_date" value="{{ request('to_date') }}"
                                                class="to_date" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                            <tbody>

                                @if (count($list_trans) > 0)
                                    @foreach ($list_trans as $key => $list_trans)
                                        <tr class="red odd">

                                            {{-- Receipt Modal Start --}}
                                            <div class="modal fade" id="receiptListingModal_{{ $list_trans->id }}"
                                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h3 class="modal-title" id="exampleModalLabel">
                                                                Listing Transaction</h3>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <img src="{{ asset(getListingReceipt($list_trans->listing_id)) }}"
                                                                width="100%" alt="" class="driver_liscence">
                                                            <div class="text" style="margin-top: 15px;">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn_close"
                                                                data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- Receipt Modal End --}}

                                            @php
                                                $amount = $list_trans->amount;
                                                $p = $amount >= 0;
                                                $c = $p ? 'green' : 'red';
                                                $bank_name = $list_trans->bank_detail;
                                            @endphp
                                            <td>{{ $list_trans->getDate('F d, Y') }}</td>
                                            <td>{{ $list_trans->user->getFullName() }}</td>
                                            <td>{{ $bank_name->bank_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_number ?? '' }}</td>
                                            <td data-col_val="{{ $amount ?? '' }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            <td>{{ $list_trans->transactionStatus() }}</td>
                                            <td class="actions_column d-flex justify-center">

                                                <a href="javascript:void(0)" class="view" data-toggle="modal"
                                                    data-target="#receiptListingModal_{{ $list_trans->id }}">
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

                                            </td>
                                        </tr>
                                    @endforeach
                                @endif


                            </tbody>
                        </table>

                    </div>

                    <div id="tm_datatable_wrapper " class="tm_tab tab_profile dataTables_wrapper no-footer">
                        <table class="orders_table main_table tm_table dataTable no-footer" id="tm_datatable"
                            aria-describedby="tm_datatable_info">
                            <thead class="table_head">
                                <tr>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Bank Name</th>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>Amount</th>
                                    {{-- <th>Status</th> --}}
                                    {{-- <th>Action</th> --}}
                                </tr>
                            </thead>
                            <div class="top_row">
                                <form class="form" action="{{ route('admin.payment.index') }}" method="POST">
                                    @csrf
                                    <div class="form-container">
                                        <div class="from">
                                            <label for="">From Date</label>
                                            <input type="date" name="from_date" value="{{ request('from_date') }}"
                                                class="from_date">
                                        </div>
                                        <div class="to">
                                            <label for="">To Date</label>
                                            <input type="date" name="to_date" value="{{ request('to_date') }}"
                                                class="to_date" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                            <tbody>

                                @if (count($profile_trans) > 0)
                                    @foreach ($profile_trans as $key => $profiel_tran)
                                        <tr class="red odd">

                                            {{-- Receipt Modal Start --}}
                                            {{-- <div class="modal fade" id="receiptListingModal_{{ $profiel_tran->id }}"
                                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h3 class="modal-title" id="exampleModalLabel">
                                                                Listing Transaction</h3>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <img src="{{ asset(getListingReceipt($profiel_tran->listing_id)) }}"
                                                                width="100%" alt="" class="driver_liscence">
                                                            <div class="text" style="margin-top: 15px;">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn_close"
                                                                data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            {{-- Receipt Modal End --}}

                                            @php
                                                $amount = $profiel_tran->amount;
                                                $p = $amount >= 0;
                                                $c = $p ? 'green' : 'red';
                                                $bank_name = $profiel_tran->bank_detail ?? '';
                                            @endphp
                                            <td>{{ $profiel_tran->getDate('F d, Y') }}</td>
                                            <td>{{ $profiel_tran->user->getFullName() }}</td>
                                            <td>{{ $bank_name->bank_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_number ?? '' }}</td>
                                            <td data-col_val="{{ $amount ?? '' }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            {{-- <td>{{ $profiel_tran->transactionStatus() }}</td> --}}
                                            {{-- <td class="actions_column d-flex justify-center">

                                                <a href="javascript:void(0)" class="view" data-toggle="modal"
                                                    data-target="#receiptListingModal_{{ $list_trans->id }}">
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

                                            </td> --}}
                                        </tr>
                                    @endforeach
                                @endif


                            </tbody>
                        </table>

                    </div>

                </div>

            </div>

        </div>
        <script>
            function resetFilter() {
                document.getElementById("to_date_revnue").value = '';
                document.getElementById("from_date_revnue").value = '';
            }

            // Get all elements with class "to_date"
            var toDateElements = document.getElementsByClassName("to_date");

            // Get all elements with class "from_date"
            var fromDateElements = document.getElementsByClassName("from_date");

            // Function to switch tabs
            function switch_tab(tab) {
                // Remove 'active' class from all tab and tab switcher elements
                for (let i of document.querySelectorAll('.tm_tab, .tm_tab_switchers .tm_tab_switcher')) {
                    i.classList.remove('active');
                }

                // Add 'active' class to the selected tab and tab switcher
                document.querySelector('.tm_tab.tab_' + tab).classList.add('active');
                document.querySelector(`.tm_tab_switchers .tm_tab_switcher[data-tab="${tab}"]`).classList.add('active');

                // Store the selected tab in localStorage
                localStorage.setItem('selectedTab', tab);

                // Clear the value of each element with class "to_date"
                for (var i = 0; i < toDateElements.length; i++) {
                    toDateElements[i].value = '';
                }

                // Clear the value of each element with class "from_date"
                for (var j = 0; j < fromDateElements.length; j++) {
                    fromDateElements[j].value = '';
                }
            }

            // Event listener for DOMContentLoaded event
            window.addEventListener('DOMContentLoaded', () => {
                // Event listener for each tab switcher element
                for (let i of document.querySelectorAll('.tm_tab_switchers .tm_tab_switcher')) {
                    i.onclick = () => {
                        switch_tab(i.dataset.tab);
                    }
                }

                // Retrieve the selected tab from localStorage
                const selectedTab = localStorage.getItem('selectedTab');

                // If selectedTab exists, switch to it; otherwise, activate the first tab
                if (selectedTab) {
                    switch_tab(selectedTab);
                } else {
                    document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
                }

            })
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
        </script>
    </article>
@endsection
