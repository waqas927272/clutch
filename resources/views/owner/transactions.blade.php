@extends('layouts.owner')
@section('content')
    <style>
        .mobiletable {
            display: none
        }

        .DetailsMb {
            display: none;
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

        #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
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

        .search_button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            margin-left: 10px;
        }

        .top_row {
            padding: 24px 31px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #E0E0E0;
        }

        .form {
            display: flex !important;
            align-items: center !important;
            gap: 10px;
        }

        .form input {
            padding: 5px 10px;
            height: 45px;
            width: 166px;
        }

        .form button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            height: 45px;
            padding: 10px 20px;
            margin-right: 0px;
        }

        @media screen and (max-width:768px) {

            .form {
                flex-wrap: wrap;
            }

            .tm_switchers .tm_switch.active {
                border-radius: 0;
                height: 35px;
                padding: 0px 10px;
                color: #fff;
                background: #336AEA !important;
                border: 1px solid #336AEA;
            }

            .tm_switchers .tm_switch {
                border-radius: 0;
                height: 35px;
                padding: 0px 10px;
                color: #336AEA;
                background: #fff;
                border: 1px solid #336AEA;
                min-width: 79px;
                text-align: center;
                align-items: center;
                display: flex;
                justify-content: center;
                margin-right: 7px;
            }

            .form button,
            .form input {
                padding: 8px;
                border-radius: 0;
            }

            .form button {
                border-radius: 0px;
                padding: 5px 15px;
                height: 40px;
                margin: 0 0 0 0px;
            }

            .from,
            .to {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .rental-container .rental-title-listing.rental-box-title ul,
            .rental-container .rental-title-listing.rental-box-title {
                padding: 0 !important
            }

            .rental-container .rental-title-listing.rental-box-title ul h1 {
                width: 100%;
                background: #336AEA;
                display: flex;
                color: white !important;
                align-items: center;
                justify-content: center;
                text-align: center;
                height: 48px
            }

            .rental-container .rental-title-listing.rental-box-title .tm_switchers {
                padding: 0 20px;
            }

            .rental-container .rental-title-listing.rental-box-title ul li:nth-child(1) {
                display: flex !important;
                width: 100%
            }

            .rental-container .rental-title-listing.rental-box-title ul li:nth-child(1) h1 {
                display: flex;
                color: black
            }

            .rental-box-content {
                display: none !important;
            }
        }

        @media screen and (max-width: 670px) {

            .from,
            .to {
                display: flex;
                flex-direction: column !important;
                align-items: flex-start !important;
                width: max-content !important;
                margin-left: 0 !important;
            }

            .form {
                flex-direction: row !important;
            }

            .top_row button {
                border-radius: 0px;
                padding: 5px 15px;
                height: 40px;
                margin: 0 0 0 0px;
                width: 210px;
                float: right;
                position: relative;
                right: 0;
            }
        }

        @media screen and (max-width: 500px) {

            .from,
            .to {
                width: 45% !important;
            }

            .form input {
                width: 100%;
            }

            .rental-container .rental-title-listing.rental-box-title ul h1 {
                height: 36px;
            }

            .rental-container .rental-title-listing.rental-box-title .tm_switchers {
                padding: 0 10px 10px
            }

            .form {
                margin-top: 0 !important;
                padding: 0 !important;
                width: 100%;
            }

            .form button {
                width: 100%;
                font-size: 13px !important;
            }

            .top_row {
                padding: 10px 15px !important;
            }

            .mobiletable {
                margin-top: 15px !important;
            }

            .mobiletable .tableHead {
                margin: 0 10px;
            }

            .mobiletable .tableHead tr {
                background: #336AEA1A;
            }

            #tm_datatable_wrapper,
            #tm_datatable {
                display: none !important
            }

            #DataTables_Table_0_wrapper {
                display: block
            }

            table.dataTable.no-footer {
                width: auto !important;
            }

            .mobiletable .tableBody td:nth-child(2) {
                justify-content: flex-start;
            }

            .row.rental-container .dataTable thead>tr>th.sorting {
                min-width: auto !important;
                width: 36% !important;
            }

            @media screen and (max-height : 768px) {
                .DetailsMb {
                    max-height: 65vh;
                    overflow: scroll;
                }
            }
        }
    </style>
    <article>
        <div class="container-fluid">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li>
                                <h1>Transactions</h1>
                            </li>
                            <div class="tm_switchers" id="tm_switchers">
                                {{-- <div class="tm_switch" data-tab="payouts">Payouts</div> --}}
                                <div class="tm_switch" data-tab="transactions">Transactions</div>
                                <div class="tm_switch" data-tab="listing">Listing Transactions</div>
                                <div class="tm_switch" data-tab="bonus">Referral Transactions</div>
                            </div>

                        </ul>
                    </div>

                    <div class="tm_tabs">

                        {{-- <div class="tm_tab tm_tab_payouts">
                            <div class="rental-box-content">
                                <div
                                    class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                    <div class="title-box d-flex align-items-center border-0">
                                        <h1>Payouts</h1>
                                    </div>
                                </div>
                            </div>

                            <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>Reference ID</th>
                                        <th>Transfer ID</th>
                                        <th>Amount</th>
                                        <th>Reason</th>
                                        <th>Processed on</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payouts as $t)
                                        <tr class="{{ $t->status }}">
                                            <td>{{ $t->id }}</td>
                                            <td>{{ $t->transfer_id }}</td>
                                            <td>{{ $t->amount }}</td>
                                            <td>{{ $t->description }}</td>
                                            <td>{{ $t->getDate() }}</td>
                                            @php
                                                $c = $t->status;
                                            @endphp
                                            <td class="status_column {{ $c }}"
                                                data-col_val="{{ $c }}">
                                                <div
                                                    class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ ucfirst($c) }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div> --}}

                        <div class="tm_tab tm_tab_transactions">

                            <div class="top_row mt-3">

                                <form class="form" action="{{ route('owner.transaction.index') }}" method="POST">
                                    @csrf
                                    <div class="from">
                                        <label for="">From Date</label>
                                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                                    </div>

                                    <div class="to">
                                        <label for="">To Date</label>
                                        <input type="date" name="to_date" value="{{ request('to_date') }}" required>
                                    </div>

                                    <button type="submit" class="search_button">Search</button>
                                </form>

                            </div>

                            <div class="rental-box-content">
                                <div
                                    class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                    <div class="title-box d-flex align-items-center border-0">
                                        <h1>Transactions</h1>
                                    </div>
                                </div>
                            </div>
                            <table class="mobiletable main_table orders_table  tm_datatable">
                                <?php
                                $index = 0;
                                ?>
                                <thead class="tableHead">
                                    <th>Driver Name</th>
                                    <th>AMount</th>
                                </thead>
                                <tbody class="tableBody">
                                    @foreach ($transactions as $t)
                                        @php
                                            $admin_amount = ($t->amount / 100) * $t->admin_per;
                                            $amount = $t->amount - $admin_amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $c = $p ? 'green' : 'red';
                                            $car_name = $t->order->listing ?? '';
                                            $bank_name = $t->bank_detail ?? '';
                                            $index += 1;

                                        @endphp
                                        <tr class="row ">
                                            <td>{{ $t->user->getFullName() }}</td>
                                            <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}
                                                <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                    alt="">
                                            </td>
                                            <div class="DetailsMb DetailsMb{{ $index }}">
                                                <div class="top">
                                                    <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                        alt=""
                                                        onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                    <h2>Orders</h2>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Date</h2>
                                                    </div>
                                                    <div class=" right">
                                                        <p>{{ $t->getDate('F d, Y') }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Driver Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p> {{ $t->user->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Car Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p> {{ $car_name->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Bank Name</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p> {{ $bank_name->bank_name ?? '' }}</p>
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
                                                        <p>{{ $t->transactionStatus() }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <table class="table-responsive table tm_table tm_datatable " id="tm_datatable" cellspacing="0"
                                cellpadding="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Driver Name</th>
                                        <th>Car Name</th>
                                        <th>Bank Name</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($transactions as $t)
                                        @php
                                            $admin_amount = ($t->amount / 100) * $t->admin_per;
                                            $amount = $t->amount - $admin_amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $c = $p ? 'green' : 'red';
                                            $car_name = $t->order->listing ?? '';
                                            $bank_name = $t->bank_detail ?? '';
                                        @endphp
                                        <tr>
                                            <td>{{ $t->getDate('F d, Y') }}</td>
                                            <td>{{ $t->user->getFullName() }}</td>
                                            <td>{{ $car_name->getFullName() }}</td>
                                            <td>{{ $bank_name->bank_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_number ?? '' }}</td>
                                            <td data-col_val="{{ $amount }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            <td>{{ $t->transactionStatus() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="tm_tab tm_tab_listing">

                            <div class="rental-box-content">
                                <div
                                    class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                    <div class="title-box d-flex align-items-center border-0">
                                        <h1>Listing Transactions</h1>
                                    </div>
                                </div>
                            </div>

                            <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Bank Name</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($list_trans as $list_tran)
                                        @php
                                            // $admin_amount = ($list_tran->amount / 100) * $list_tran->admin_per;
                                            // $amount = $list_tran->amount - $admin_amount;
                                            $amount = $list_tran->amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $c = $p ? 'green' : 'red';
                                            $bank_name = $list_tran->bank_detail ?? '';
                                        @endphp
                                        <tr>
                                            <td>{{ $list_tran->getDate('F d, Y') }}</td>
                                            <td>{{ Auth::user()->getFullName() }}</td>
                                            <td>{{ $bank_name->bank_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_name ?? '' }}</td>
                                            <td>{{ $bank_name->account_number ?? '' }}</td>
                                            <td data-col_val="{{ $amount }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            <td>{{ $list_tran->transactionStatus() }}</td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <div class="tm_tab tm_tab_bonus">

                            <div class="rental-box-content">
                                <div
                                    class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                    <div class="title-box d-flex align-items-center border-0">
                                        <h1>Referral Transactions</h1>
                                    </div>
                                </div>
                            </div>

                            <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0"
                                width="100%">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($referral_bonus as $bonus)
                                        @php
                                            $amount = $bonus->amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
                                            $c = $p ? 'green' : 'red';
                                        @endphp
                                        <tr>
                                            <td>{{ $bonus->getDate('F d, Y') }}</td>
                                            <td>{{ $bonus->type ?? '' }}</td>
                                            <td data-col_val="{{ $amount }}" class="{{ $c }} face_row">
                                                ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                            <td>Transferred to Wallet</td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </article>
    <script>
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
        var OpenDetailsMb = (id, bool) => {
            console.log("first")
            var container = document.querySelector(`.${id}`)
            var row = document.querySelectorAll(`tr.row`)
            if (bool) {
                container.style.display = "flex"
                document.querySelector(".mobiletable").style.height = "calc(100% - 102px)"
                row.forEach(element => {
                    if (container.parentElement != element) {
                        element.style.display = "none"
                    }
                });
            } else {
                container.style.display = "none"
                document.querySelector(".mobiletable").style.height = "calc(100% - 180px)"
                row.forEach(element => {
                    element.style.display = "flex"
                });
            }
        }
    </script>
@endsection
