@extends('layouts.admin')
@section('content')

    <style>
        td.actions_column.d-flex.justify-center {
            border-bottom: none;
        }
        .mobile_table{
            display: none !important;
        }
        .refunds {
            padding: 0px !important;
        }
        table#tm_datatable tbody tr td:nth-child(5) img{
            margin: auto !important;
        }

        #tm_datatable_filter {
            display: none !important;
        }

        td.status_column .pill,
        .pill.tm_pill {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2px 19px;
            font-size: 12px;
            line-height: 20px;
            border-radius: 40px;
            width: max-content;
            margin: auto;
        }

        td.status_column .pill svg {
            margin-right: 7px;
        }

        td.status_column .pill.green_pill,
        .pill.tm_pill.green_pill {
            color: var(--green-900, #14532D);
            background: var(--green-100, #DCFCE7);
        }

        td.status_column .pill.green_pill svg circle,
        .pill.tm_pill.green_pill svg circle {
            fill: var(--green-500, #22C55E) !important;
        }

        td.status_column .pill.blue_pill,
        .pill.tm_pill.blue_pill {
            color: #336AEA;
            background: rgba(51, 106, 234, 0.10);
        }

        td.status_column .pill.blue_pill svg circle,
        .pill.tm_pill.blue_pill svg circle {
            fill: #336AEA !important;
        }

        td.status_column .pill.yellow_pill,
        .pill.tm_pill.yellow_pill {
            color: var(--green-900, #14532D);
            background: var(--yellow-100, #FEF9C3);
        }

        td.status_column .pill.yellow_pill svg circle,
        .pill.tm_pill.yellow_pill svg circle {
            fill: var(--yellow-400, #FACC15) !important;
        }

        td.status_column .pill.red_pill,
        .pill.tm_pill.red_pill {
            color: var(--red-900, #CA4949);
            background: var(--red-100, #F7CDCD);
        }

        td.status_column .pill.red_pill svg circle,
        .pill.tm_pill.red_pill svg circle {
            fill: var(--red-500, #FF3636) !important;
        }

        .tm_switchers {
            display: flex;
            align-items: center;
        }

        .tm_switchers .tm_switch {
            cursor: pointer;
            color: #8F92A1;
            font-size: 14px;
            letter-spacing: -0.2px;
            padding: 2px 33px;
            margin-right: 8px;
        }

        .tm_switchers .tm_switch.active {
            color: #FFF;
            font-weight: 500;
            border-radius: 10px;
            background: #336AEA;
        }

        .tm_tabs .tm_tab:not(.active) {
            display: none;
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

        .form_section .inner .approval_form .buttons {
            display: flex;
            justify-content: center;
            margin-top: 24px;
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

        .form_section .inner .approval_form .buttons .button.accept_button {
            background: #336AEA;
            color: white;
            cursor: pointer;
        }

        .form_section .inner .approval_form .buttons .button.reject_button {
            border: 1px solid #336AEA;
            color: #336AEA;
            cursor: pointer;
            margin-left: 10px;
        }

        .cancel_button {
            border: 1px solid #336AEA;
            color: #336AEA;
            cursor: pointer;
            margin-left: 10px;
        }

        .select-box::after {
            background-image: none;
        }

        .pickup-box h3 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 32.051px;
        }

        .receipt {
            width: 100%;
            gap: 30px;
        }

        .receipt .left {
            white-space: nowrap;
        }

        .receipt .right {
            width: 50% !important;
            white-space: nowrap;
        }

        .receipt .primary_button {
            color: #FFF !important;
            text-align: center;
            font-size: 16px;
            font-weight: 500;
            line-height: 26.709px;
            border-radius: 10px;
            background: #336AEA;
            padding: 10px 30px;
        }

        .option {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .option .block {
            width: 48%;
            margin: 1rem 0;
            display: flex;
            flex-wrap: wrap;
        }

        .option .block>* {
            width: 100%;
            height: max-content;
        }

        body input,
        body select,
        body textarea {
            padding: 16px;
            border-radius: 10px;
            border: 1px solid var(--gray-200, #E4E4E7);
            background: var(--base-white, #FFF);
        }

        input[type="file"] {
            display: block;
        }

        @media screen and (max-width: 1169px) {
            article {
                padding-top: 120px !important;
            }
        }

        @media screen and (max-width: 768px) {
            
            .tm_tab.tm_tab_payouts.active {
                overflow: scroll;
            }
            .rental-title-listing.rental-box-title {
                display: none;
            }

            .rental-container {
                --bs-gutter-x: 0px !important;
                margin-right: 0px !important;
                margin-left: 0px !important;
                padding: 0 !important;
            }

            article {
                padding-top: 70px !important;
                padding-bottom: 60px !important;
            }

            .container-fluid.refunds {
                margin: 0px !important;
                padding: 0px !important;
                margin-right: calc(var(--bs-gutter-x)* 0) !important;
                margin-left: calc(var(--bs-gutter-x)* 0) !important;
            }

            .rental-container {
                padding: 0px !important
            }
            .title-box h1{
                justify-content: center !important;
            }
        }
        @media screen and (max-width: 600px){
            .rental-box-content{
                position: sticky;
                left: 0;
            }
            table.tm_table {
                width: 600px;
            }
        }
        @media screen and (max-width: 500px) {
            .mobile_table{
                display: block !important;
            }
            .request-box{
                display: flex;
                flex-direction: column-reverse;
            }
            table.dataTable{
                overflow: hidden;
            }
            .DetailsMb.active {
                display: flex;
            }
            .DetailsMb img.table-img {
                width: -webkit-fill-available;
                height: 248px;
                max-height: max-content;
                margin: 0 10px;
            }
            .DetailsMb .InnerRow {
                display: flex;
                padding: 15px 0;
                text-align: left;
                align-items: center;
                border-bottom: 1px solid #E4E4E7;
            }
        }
    </style>

    <article>
        <div class="container-fluid refunds">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li>
                                <h1>Refunds</h1>
                            </li>
                            <div class="tm_switchers" id="tm_switchers">
                                <div class="tm_switch" data-tab="payouts">Refunds</div>
                                {{-- <div class="tm_switch" data-tab="transactions">Transactions</div> --}}
                            </div>

                        </ul>
                    </div>
                    <div class="mobile_table">
                        <table class="mobiletable main_table orders_table  tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>#ID</th>
                                <th>ORDER NO</th>
                            </thead>
                            <tbody class="tableBody">
                                @if (count($refunds) > 0)
                                    @foreach ($refunds as $key => $refund)
                                    
                                    <tr class="row ">
                                        <td>{{ $key + 1 }}</td>
                                        <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                            {{ $refund->order_id }}
                                            <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                alt="">
                                        </td>
                                        <div class="DetailsMb DetailsMb{{ $index }}">
                                            <div class="top">
                                                <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                    alt=""
                                                    onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                <h2>Refund Details</h2>
                                            </div>
                                            <img src="{{ $refund->refundImage() }}" alt="" width="100%;">

                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>#ID</h2>
                                                </div>
                                                <div class=" face_row right">
                                                    <p>{{ $refund->order_id ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>AMOUNT</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $refund->transprice->amount ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>USER</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $refund->user->firstname ?? '' }} {{ $refund->user->lastname ?? '' }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>STATUS</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $refund->refundStatus() }}</p>
                                                </div>
                                            </div>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="tm_tabs ">
                        <div class="tm_tab tm_tab_payouts">
                            <div class="rental-box-content">
                                <div
                                    class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                    <div class="title-box d-flex align-items-center border-0">
                                        <h1>Refunds</h1>
                                    </div>
                                </div>
                            </div>

                            <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>#ID</th>
                                        <th>Order NO</th>
                                        <th>Amount</th>
                                        <th>User</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if (count($refunds) > 0)
                                        @foreach ($refunds as $key => $refund)
                                            <tr>
                                                <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1"
                                                    id="offcanvasRight_{{ $refund->id }}"
                                                    aria-labelledby="offcanvasRightLabel">
                                                    <!-- CANVAS CUSTOM HEADER -->
                                                    <div class="canvas-rental-title">
                                                        <h5 class="offcanvas-title offcanvasRightLabel"
                                                            id="offcanvasRightLabel">
                                                            Refund</h5>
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
                                                            <div class="form_section">
                                                                <div class="section_title">
                                                                </div>
                                                                <div class="inner">
                                                                    <img src="{{ $refund->refundImage() }}" width="100%"
                                                                        alt="" class="driver_liscence">
                                                                    <div class="text">
                                                                        <span>Status: </span>
                                                                        {{ $refund->refundStatus() }}
                                                                    </div>
                                                                    @if ($refund->status != 'refunded')
                                                                        <form action="{{ route('admin.refund.approve') }}"
                                                                            method="POST" enctype="multipart/form-data">
                                                                            @csrf
                                                                            <input type="hidden" name="order_id"
                                                                                value="{{ $refund->order_id }}">
                                                                            <div class="show-bank-receipt mt-4">
                                                                                <div class="pickup-box mb-0 ml-4">
                                                                                    <div class="d-flex mt-3">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input"
                                                                                                type="radio"
                                                                                                name="payment"
                                                                                                onchange="changePaymentMethod('bank')">
                                                                                            <h3>Bank Tranfer</h3>
                                                                                        </div>
                                                                                        <div class="form-check ml-4">
                                                                                            <input class="form-check-input"
                                                                                                type="radio"
                                                                                                name="payment"
                                                                                                onchange="changePaymentMethod('card')">
                                                                                            <h3>Card</h3>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div
                                                                                        class="block receipt d-flex mt-3 d-none receipt_upload">
                                                                                        <div class="left mb-3">
                                                                                            <label for="bank_receipt">Upload
                                                                                                Receipt</label>
                                                                                            <input type="file"
                                                                                                class="form-control"
                                                                                                name="bank_receipt">
                                                                                        </div>
                                                                                        {{-- <div class="right">
                                                                                            <a href="javascript:void(0)"
                                                                                                onclick="document.querySelector('#bank_receipt').click()"
                                                                                                class="button primary_button radio_status">Choose
                                                                                                File</a>
                                                                                        </div> --}}
                                                                                        <span id="bank_receipt_file_name"
                                                                                            class="w-100"></span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="driver_liscence_form approval_form d-none approve_btns">
                                                                                        <div class="buttons">
                                                                                            <button type="submit"
                                                                                                class="button accept_button verification_btn">
                                                                                                Approve
                                                                                            </button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="show-card-detail d-none card_detail">
                                                                                <div class="option">
                                                                                    <div class="block card_number">
                                                                                        <label for="card_number">Card
                                                                                            Number</label>
                                                                                        <div class="subtext">Enter the
                                                                                            16-digit card number on the card
                                                                                        </div>
                                                                                        <input type="text"
                                                                                            name="card_number"
                                                                                            value="" id="card_number"
                                                                                            placeholder="1234 - 1234 - 1234 - 1234">
                                                                                    </div>
                                                                                    <div class="block card_name">
                                                                                        <label for="card_name">Card Holder
                                                                                            Name</label>
                                                                                        <div class="subtext">Enter the name
                                                                                            on card </div>
                                                                                        <input type="text"
                                                                                            name="card_name" value=""
                                                                                            id="card_name"
                                                                                            placeholder="Olivia Rhye">
                                                                                    </div>
                                                                                    <div class="block cvv">
                                                                                        <div class="left">
                                                                                            <label for="cvv">CVV
                                                                                                Number</label>
                                                                                            <div class="subtext">Enter the
                                                                                                3-digit number on card
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="right">
                                                                                            <input type="text"
                                                                                                name="cvv"
                                                                                                value=""
                                                                                                id="cvv"
                                                                                                placeholder="327">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="block expiry">
                                                                                        <div class="left">
                                                                                            <label for="expiry">Expiry
                                                                                                Date</label>
                                                                                            <div class="subtext">Enter the
                                                                                                3-digit number on card
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="input_wrapper right">
                                                                                            <input type="text"
                                                                                                name="expiry_month"
                                                                                                value=""
                                                                                                id="expiry_month"
                                                                                                placeholder="02">
                                                                                            /
                                                                                            <input type="text"
                                                                                                name="expiry_year"
                                                                                                value=""
                                                                                                id="expiry_year"
                                                                                                placeholder="22">
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    @endif
                                                                    <div
                                                                        class="driver_liscence_form approval_form approve_btns">
                                                                        <div class="buttons">
                                                                            <div class="button reject_button verification_btn"
                                                                                onclick="update_status(this, {{ $refund->order_id }})">
                                                                                Reject
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $refund->order_id ?? '' }}</td>
                                                <td>{{ $refund->transprice->amount ?? '' }}</td>
                                                <td>{{ $refund->user->firstname ?? '' }}
                                                    {{ $refund->user->lastname ?? '' }}
                                                </td>
                                                <td><img src="{{ $refund->refundImage() }}" alt=""
                                                        width="50px;">
                                                </td>
                                                <td>{{ $refund->refundStatus() }}</td>
                                                <td class="actions_column d-flex justify-center">

                                                    <a href="javascript:void(0)" class="view"
                                                        data-bs-toggle="offcanvas"
                                                        data-bs-target="#offcanvasRight_{{ $refund->id }}"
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

                                                    <a href="{{ route('admin.chat.group', $refund->id) }}"
                                                        class="chat ml-3">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                                fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                        </svg>
                                                    </a>


                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif

                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </article>



    <script>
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


        var receipt_uploads = document.getElementsByClassName("receipt_upload");
        var approve_btns = document.getElementsByClassName("approve_btns");
        var card_details = document.getElementsByClassName("card_detail");

        function changePaymentMethod(type) {


            if (type === 'bank') {
                for (var i = 0; i < receipt_uploads.length; i++) {
                    receipt_uploads[i].classList.remove('d-none');
                }
                for (var j = 0; j < approve_btns.length; j++) {
                    approve_btns[j].classList.remove('d-none');
                }
                for (var k = 0; k < card_details.length; k++) {
                    card_details[k].classList.add('d-none');
                }
            } else {
                for (var i = 0; i < receipt_uploads.length; i++) {
                    receipt_uploads[i].classList.add('d-none');
                }
                for (var j = 0; j < approve_btns.length; j++) {
                    approve_btns[j].classList.add('d-none');
                }
                for (var k = 0; k < card_details.length; k++) {
                    card_details[k].classList.remove('d-none');
                }
            }
        }


        function update_status(button, order_id) {

            $(button).text('Waiting...');

            $.ajax({
                type: 'GET',
                url: '{{ route('admin.refund.reject') }}',
                data: {
                    order_id: order_id,
                },
                success: function(response) {
                    if (response.msg) {
                        notifier.success(response.msg);
                        window.location.reload();
                        $(button).text('Reject');
                    } else {
                        notifier.alert(response.emsg);
                        $(button).text('Reject');
                    }
                },
                error: function(xhr, status, error) {
                    notifier.alert("somting went worng");
                    $(button).text('Reject');
                }
            });

        }

        function update_search(s) {
            var s_in = document.querySelector('#tm_datatable_filter input');
            s_in.value = s;
            s_in.dispatchEvent(new Event('keyup'));
        }
        window.addEventListener('DOMContentLoaded', () => {
            for (let i of document.querySelectorAll('.tm_switchers .tm_switch')) {
                i.onclick = () => {
                    for (let j of document.querySelectorAll('.tm_switchers .tm_switch')) {
                        j.classList.remove('active');
                    }
                    i.classList.add('active');
                    for (let j of document.querySelectorAll('.tm_tabs .tm_tab')) {
                        if (j.classList.contains('tm_tab_' + i.dataset.tab)) {
                            j.classList.add('active');
                        } else {
                            j.classList.remove('active');
                        }
                    }

                }
            }

            document.querySelector('.tm_switchers .tm_switch').click();
        })
    </script>
@endsection
