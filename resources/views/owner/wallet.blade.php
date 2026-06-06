@extends('layouts.owner')

@section('content')
    <style>
        #DataTables_Table_0_wrapper {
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

        .hidden {
            display: none !important;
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

        @media screen and (max-width : 768px) {
            .page.wallet>.left>.orders {
                border-radius: 0;

            }

            .page.wallet>.left>.orders .top_row.card_top_row {
                position: sticky;
                left: 0px;
                width: 100%;
                color: white;
                font-style: normal;
                font-weight: 600;
                line-height: normal;
                font-size: 18px;
                padding: 14px 0;
                justify-content: center;
                align-items: center;
                background: #336AEA;
                font-family: 'Rubik', sans-serif;
                margin-bottom: 10px;
                text-align: center;
            }

            .page.wallet>.left>.orders .top_row.card_top_row .title {
                color: white;
            }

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

        @media screen and (max-width : 500px) {

            .from,
            .to {
                width: 45% !important;
            }

            .form input {
                width: 100%;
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
                padding-left: 0 !important;
                padding: 10px 15px !important;
            }

            #tm_datatable_wrapper {
                display: none
            }

            #DataTables_Table_0_wrapper {
                display: block;
            }

            .row.rental-container .dataTable thead>tr>th.sorting:nth-child(1) {
                width: 40% !important;
            }

            .row.rental-container .dataTable thead>tr>th.sorting {
                width: 45% !important;
            }

            .page.dashboard>.left>.top_row {
                padding: 0 !important;
                padding-right: 20px !important;
            }

            body .wallet.dashboard .dataTable.no-footer tr th:nth-child(1) {
                width: 40% !important;
                min-width: 40% !important;
            }

            body .wallet.dashboard .dataTable.no-footer tr th:nth-child(2) {
                width: 45% !important;
                min-width: 45% !important;
            }

            .mobiletable .tableBody td:nth-child(2) {
                justify-content: space-around !important;
            }

            table.dataTable.mobiletable.no-footer {
                width: auto !important;
                overflow-x: hidden;
            }

            #DataTables_Table_0_paginate {
                padding-top: 12px;
            }

            .page.transactions>.left>.orders {
                border-radius: 0;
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

            .page.reservations>.left>.orders {
                overflow-x: hidden;
            }

            .page.reservations>.left>.orders .top_row .title {
                line-height: 13px;
            }

            .page.reservations>.left>.orders .top_row .tm_tabs {
                flex-wrap: wrap;
                gap: 7px;
                max-width: 100%;
            }

            .page.reservations>.left>.orders .top_row .tm_tabs .filter {
                margin: 0;
            }

            .page.referrals>.right>.orders table {
                min-width: inherit;
            }

            table.dataTable.no-footer {
                width: 100% !important
            }

            .mobiletable .tableBody td {
                width: 42% !important;
            }

            .mobiletable .tableBody td:nth-child(1) {
                width: 40% !important;
            }

            .DetailsMb {
                max-height: calc(86vh - 54px);
                overflow: scroll;
            }

            .wallet.dashboard .dataTable.no-footer {
                width: 100% !important
            }

            .DetailsMb {
                height: 100vh !important;
            }
        }

        @media screen and (max-width : 450px) {

            .DetailsMb .right,
            .DetailsMb .left {
                padding-left: 25px;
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
                    <a href="javascript:void(0)" class="button blue" onclick="toggle_withdraw()">Withdraw Paystack</a>
                    <a href="javascript:void(0)" class="button blue ml-2" data-toggle="modal"
                        data-target="#withdrawModal">Withdraw Bank</a>
                </div>
            </div>
            <div class="top_row mt-3">

                <form class="form" action="{{ route('owner.wallet') }}" method="POST">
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
            <div class="balance_row wallet-card-row">
                <div class="card wallet-card avail">
                    <div class="card_title">Available Balance</div>
                    <div class="value">{{ $user->getBalance() }}</div>
                </div>
                <div class="card wallet-card total_trans">
                    <div class="card_title">Wallet Amount</div>
                    <div class="value">{{ tm_curr() }}
                        {{ ownerBalance($user->id, request('from_date'), request('to_date')) }}</div>
                    {{-- <div class="value">{{ tm_curr() . number_format($ownerAmountTotal) ?? '0' }}</div> --}}
                    {{-- <div class="value">{{ number_format(count($transactions)) }}</div> --}}
                </div>
                <div class="card wallet-card referral">
                    <div class="card_title">Total Referral Bonus</div>
                    <div class="value">{{ tm_curr() }}298</div>
                </div>
                <div class="card wallet-card tot_orders">
                    <div class="card_title">Total Orders</div>
                    <div class="value">{{ number_format(count($orders)) }}</div>
                </div>
            </div>

            <div class="orders">
                <div class="top_row card_top_row">
                    <div class="title">
                        Withdraws
                    </div>
                </div>

                <table class="orders_table main_table tm_table tm_datatable" id="tm_datatable">
                    <thead class="table_head">
                        <th>ID</th>
                        <th>User Name</th>
                        <th class="face_row">Amount</th>
                        <th>Image</th>
                        <th>Date</th>
                        <th>Status</th>
                    </thead>
                    <tbody>
                        @foreach ($withdraw_request as $key => $withdraw)
                            @php
                                $amount = $withdraw->amount;
                                $p = $amount >= 0;
                                $c = $p ? 'green' : 'red';
                            @endphp
                            <tr class="{{ $c }}">
                                <td> {{ $key + 1 }}</td>
                                <td>{{ $withdraw->user->getFullName() }}</td>
                                <td class="{{ $c }} face_row">
                                    {{ tm_curr() . number_format(abs($amount)) }}</td>
                                <td>
                                    @if ($withdraw->image)
                                        <img src="{{ $withdraw->withdrawImage() }}" width="50" alt="">
                                    @else
                                        Not Uploaded
                                    @endif
                                </td>
                                <td>{{ $withdraw->getDate() ?? '' }}</td>
                                <td>{{ $withdraw->withdrawStatus() }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>




        </div>
        <script>
            var transfer_code = false;

            function toggle_withdraw() {
                document.querySelector('.popup.withdraw_popup').classList.toggle('active');
            }

            function toggle_otp() {
                document.querySelector('.popup.otp_popup').classList.toggle('active');
            }

            function validate_withdraw(el) {
                if (el.classList.contains('disabled')) {
                    return;
                }
                var amount = document.querySelector('#withdraw_form #amount').value;
                if (amount > {{ $user->balance }}) {
                    notifier.alert('You do not have sufficient funds.');
                    return;
                }
                if (!amount || amount == 0) {
                    notifier.alert('Please enter an amount.');
                    return;
                }
                // document.querySelector('#withdraw_form').submit();
                el.classList.add('disabled');
                notifier.info('Please wait....');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });
                $.ajax({
                    type: "POST",
                    url: '{{ route('paystack.withdraw') }}',
                    data: {
                        'amount': amount,
                    },
                    success: function(response) {
                        json = JSON.parse(response);
                        console.log(json);
                        toggle_withdraw();
                        el.classList.remove('disabled');
                        if (json.status) {
                            notifier.info(json.message);
                            toggle_otp();
                            transfer_code = json.data.transfer_code;
                        } else {
                            notifier.alert(json.message);
                        }
                        if (json.redirect) {
                            setTimeout(() => {
                                window.location = json.redirect;
                            }, 5000);
                        }
                    },
                    error: function(error) {
                        console.error(error);
                    },
                });
            }

            function finalize_withdraw(el) {
                if (el.classList.contains('disabled')) {
                    return;
                }
                var otp = document.querySelector('#otp_form #otp').value;
                if (!otp) {
                    notifier.alert('Please enter the OTP.');
                    return;
                }

                el.classList.add('disabled');
                notifier.info('Please wait....');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                });
                $.ajax({
                    type: "POST",
                    url: '{{ route('paystack.withdraw.otp') }}',
                    data: {
                        otp: otp,
                        transfer_code: transfer_code
                    },
                    success: function(response) {
                        json = JSON.parse(response);
                        console.log(json);
                        toggle_otp();
                        el.classList.remove('disabled');
                        if (json.status) {
                            notifier.info(json.message);
                            // do whatever else necessary
                        } else {
                            notifier.alert(json.message);
                        }
                    },
                    error: function(error) {
                        console.error(error);
                    },
                });
            }
        </script>
    </article>
    <style>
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

        .btn_close {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            margin-left: 10px;
        }
    </style>

    {{-- Withdraw Modal --}}
    <div class="modal" id="withdrawModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" style="font-weight: 800" id="exampleModalLabel">Withdraw Request</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        @csrf
                        <div class="form-group">
                            <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
                            <input type="hidden" name="balance" id="balance" value="{{ Auth::user()->balance }}">
                            <label for="amount">Enter Amount</label>
                            <input type="number" id="withdraw_amount" name="withdraw_amount" min=0
                                placeholder="Enter amount in {{ tm_curr() }}">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                        <button type="button" class="btn_close" onclick="withdrawRequest(this)">Withdraw</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- Withdraw Modal End --}}

    {{-- Withdraw Popup --}}
    <div class="popup withdraw_popup">
        <div class="overlay" onclick="toggle_withdraw()"></div>
        <div class="content">

            <h3 class="title">Withdraw</h3>
            <form action="javascript:void(0)" method="post" id="withdraw_form">
                @csrf
                <div class="form-group">
                    <label for="amount">Enter amount</label>
                    <input type="number" id="amount" name="amount" onkeypress="return isNumberKey(event)" min=0
                        max="{{ $user->balance }}" placeholder="Enter amount in {{ tm_curr() }}">
                </div>
                <button type="button" class="submit" onclick="validate_withdraw(this)">Withdraw</button>

            </form>
        </div>
    </div>
    {{-- OTP Popup --}}
    <div class="popup otp_popup">
        <div class="overlay" onclick=""></div>
        <div class="content">

            <h3 class="title">Withdraw OTP</h3>
            <form action="javascript:void(0)" method="post" id="otp_form">
                @csrf
                <div class="form-group">
                    <label for="otp">Enter OTP</label>
                    <input type="text" id="otp" name="otp"
                        placeholder="Enter the OTP received on your phone.">
                </div>
                <button type="button" class="submit" onclick="finalize_withdraw(this)">Submit</button>
            </form>
        </div>
    </div>
    <script>
        
        function withdrawRequest(button) {
            var user_id = document.getElementById('user_id').value;
            var withdraw_amount = parseFloat(document.getElementById('withdraw_amount').value);
            var balance = parseFloat(document.getElementById('balance').value);

            $(button).text('Waiting...');

            if (withdraw_amount > 0) {
                if (withdraw_amount <= balance) {
                    // Both conditions are met, proceed with withdrawal request
                    var formData = {
                        user_id: user_id,
                        withdraw_amount: withdraw_amount,
                    };

                    $.ajax({
                        url: '{{ route('owner.withdraw.request') }}',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        success: function(response) {

                            if (response.msg) {
                                notifier.success(response.msg);
                                setTimeout(() => {
                                    $(button).text('Withdraw');
                                    window.location.reload();
                                }, 2000);
                            } else {
                                notifier.alert(response.emsg);
                                $(button).text('Withdraw');
                            }

                        },
                        error: function(xhr, status, error) {
                            // Handle error response
                            notifier.alert(xhr.responseText);
                            $(button).text('Withdraw');
                        }
                    });
                } else {
                    // Withdrawal amount exceeds balance
                    notifier.alert("You do not have sufficient funds.");
                    $(button).text('Withdraw');
                }
            } else {
                // Withdrawal amount is not greater than 0
                notifier.alert("Please enter an amount");
                $(button).text('Withdraw');
            }
        }





        const OpenDetailsMb = (id, bool) => {
            const container = document.querySelector(`.${id}`)
            const row = document.querySelectorAll(`tr.row`)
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

        let transColorElements = document.querySelectorAll('.numbers');

        function textColorChange() {
            transColorElements.forEach(function(element) {
                const text = element.textContent; // Get the text content

                if (text.includes("+")) {
                    element.style.color = "#09AF47";
                } else if (text.includes("-")) {
                    element.style.color = "#E21616";
                } // Handle cases where neither + nor - exists (optional)
                else {
                    element.style.color = "defaultColor"; // Set a default color if needed
                }
            });
            console.log("repeating")
        }

        setInterval(textColorChange, 300);
    </script>
@endsection
