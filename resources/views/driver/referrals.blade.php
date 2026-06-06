@extends('layouts.driver')

@section('content')
    <style>
        .search_button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            margin-left: 10px;
        }

        .page.referrals>.right>.top_row button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            height: 45px;
            padding: 10px 20px;
            margin-right: 20px;
        }

        .page.referrals>.right>.top_row input {
            padding: 5px 10px;
            height: 45px;
        }

        @media screen and (max-width: 768px) {
            .page.referrals>.right>.top_row:nth-child(2) {
                background: #fff !important;
                padding: 10px 30px;
                border: 1px solid #336AEA;
                border-bottom: 0;
            }

            .page.referrals>.right>.top_row input {
                padding: 5px 10px;
                height: 40px;
                width: 230px;
                border-radius: 0px;
            }

            .page.referrals>.right>.top_row button {
                border-radius: 0px;
                padding: 5px 15px;
                height: 40px;
                margin: 0 0 0 10px;
            }

            .referrals.dashboard .left .card {
                border-radius: 0;
                border: 1px solid #346BEA;
                margin: 30px 1rem;
                margin-top: 0px !important;
            }

            .card .card_head {
                background: #346BEA;
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 22px;
                color: #fff;
                letter-spacing: 0;
            }

            .card .card_head.no_border {
                padding-bottom: 20px !important;
            }

            .page.referrals .left .card .card_body .group .label {
                font-size: 22px;
            }

            .page.referrals .left .card .card_body .group .input-group input {
                border: 1px solid #B3B6DA;
                background: #EBF1FD;
            }

            body .page.referrals>.left {
                padding: 0 !important;
                display: block !important;
            }

            .page.referrals .left .card .card_body .group .input-group a {
                border-radius: 0 !important;
            }

            .page.referrals>.left .card.earning_card .card_body .input_row {
                display: flex;
                justify-content: center;
            }

            .page.referrals>.left .card.earning_card .card_body .input_row input {
                width: 40%;
                text-align: center;
                font-size: 40px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box {
                border-radius: 0;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label {
                font-size: 22px;
                text-align: center;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .value {
                font-size: 30px;
                text-align: center;
                padding: 10px 0px 10px 0px;
            }

            .page.referrals>.right>.top_row {
                padding: 20px 31px !important;
            }

            .page.referrals>.right {
                padding: 0 10px !important;
            }

            .page.referrals>.right>.orders {
                border-radius: 0px;
                padding: 0px;
                border: 1px solid #336AEA;
            }

            .page.referrals>.right>.top_row {
                background: #336AEA;
            }

            .page.referrals>.right>.top_row .title {
                text-align: center;
                width: 100%;
                font-size: 22px;
                color: #fff;
                letter-spacing: 0;
                margin-right: 0px !important;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label:before {
                content: "";
                width: 104%;
                height: 1px;
                background: #336AEA1A;
                top: 30px;
                left: 50%;
                transform: translateX(-50%);
                position: absolute;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label {
                position: relative;
            }

            div#tm_datatable_paginate {
                height: 58px !important;
                margin: 0 !important
            }

            body table.tm_table th {
                font-size: 16px !important;
            }

            body table.tm_table tbody td {
                font-size: 16px !important;
            }

            .dataTables_wrapper {
                margin: 3px;
            }

            .page.referrals>.right>.orders table {
                min-width: 768px;
            }

            .page.referrals>.right>.orders {
                overflow: scroll;

            }

            .DetailsMb {
                height: 100vh;
            }

            .page.referrals>.right>.orders table thead tr {
                background: transparent;
            }

            .page.referrals>.right>.orders table thead tr th {
                padding-left: 0;
            }
        }

        @media screen and (max-width: 500px) {
            .page.referrals>.right>.top_row:nth-child(2) {
                height: auto;
                align-items: flex-start;
                justify-content: flex-start;
                padding: 15px !important;
            }
        }

        @media screen and (max-width: 450px) {
            .page.referrals>.right>.top_row input {
                padding: 5px 5px;
                height: 40px;
                width: 210px;
                border-radius: 0px;
            }

            body table.tm_table th {
                font-size: 15px !important;
            }

            .card .card_head {
                height: 36px;
                font-size: 18px;
            }

            .page.referrals .left .card .card_body .group .label {
                font-size: 16px;
                line-height: 18px;
                margin-bottom: 10px
            }

            .page.referrals>.left .card .card_body .group.invite_link {
                margin-bottom: 30px
            }

            .referrals.dashboard .left .card {
                margin: 35px 10px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .value {
                font-size: 26px;
                color: #6A6A6C;
                font-weight: 500
            }

            .page.referrals>.left .card.earning_card .card_body .input_row input {
                width: 180px;
                text-align: center;
                font-size: 40px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label {
                font-size: 16px;
                text-align: center;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box {
                padding: 12px 5px;
            }

            .page.referrals>.right>.top_row {

                height: 36px;
            }

            .page.referrals>.right>.top_row .title {
                font-size: 18px;
            }

            .page.referrals>.left .card .card_body a.copy,
            .page.referrals>.left .card.referrals_card .card_body input {
                height: 45px;
                min-height: 45px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row {
                justify-content: center;
                gap: 10px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box {
                width: 143px;
                height: 94px;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label {
                font-weight: 400;
                font-size: 15px;
                line-height: 9px;
                margin-bottom: 9px;
                width: max-content;
            }

            .page.referrals>.left .card.earning_card .card_body .boxes_row .box .label:before {
                top: 19px;
            }
        }

        @media screen and (max-height : 768px) {
            .DetailsMb {
                max-height: 77vh !important;
                overflow: scroll !important;
            }
        }



        #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
        }

        .hidden {
            display: none !important;
        }

        @media screen and (max-width : 500px) {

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


        }
    </style>

    <div class="page referrals dashboard article-container">

        <div class="left static">

            <div class="card referrals_card">
                <div class="buttons_right">
                    @if ($point > 0)
                        <button type="button" class="search_button mt-2" onclick="showDialog('show')">Transferred to Wallet</button>
                    @endif
                </div>
                <div class="card_head">
                    Referrals
                </div>
                <div class="card_body">
                    <div class="group invite_link">
                        <div class="label">Your Invite Link</div>
                        <div class="input-group">
                            <input type="url" name="link" id="link"
                                value="{{ route('register', ['referral' => $referral]) }}" disabled>
                            <a href="javascript:void(0)" class="copy" onclick="tm_copy_code('link')">Copy</a>
                        </div>
                    </div>
                    <div class="group referral_code">
                        <div class="label">Your Referral Code</div>
                        <div class="input-group">
                            <input type="text" name="code" id="code" value="{{ $referral }}" disabled>
                            <a href="javascript:void(0)" class="copy" onclick="tm_copy_code('code')">Copy</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card earning_card">
                <div class="card_head no_border">
                    Amount You've earned
                </div>
                <div class="card_body">
                    <div class="input_row">
                        <input type="text" class="amount" name="amount" id="amount"
                            value="{{ tm_curr() }}{{ $point }}" disabled>
                    </div>
                    <div class="boxes_row">
                        <div class="box">
                            <div class="label">Approved Invites</div>
                            <div class="value">{{ count($all_referrals) }}</div>
                        </div>
                        <div class="box">
                            <div class="label">Total Registered</div>
                            <div class="value">{{ count($all_referrals) }}</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="right static">

            <div class="top_row">

                <div class="title">
                    Referred
                </div>
            </div>

            <div class="top_row">
                <form action="{{ route('driver.referrals') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Search by name or email..."
                        value="{{ request('name') }}">
                    <button type="submit" class="search_button">Search</button>
                </form>

            </div>

            <div class="orders">
                <table class="mobiletable main_table orders_table  tm_datatable">
                    <?php
                    $index = 0;
                    ?>
                    <thead class="tableHead">
                        <th>First Name</th>
                        <th>Status</th>
                    </thead>
                    <tbody class="tableBody">
                        @foreach ($all_referrals as $each)
                            @php
                                $index += 1;

                            @endphp
                            <tr class="row ">
                                <td> {{ $each->firstname }}</td>
                                <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                    <div class="pills">
                                        <div class="pill green_pill">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                            </svg>
                                            {{ 'Registered' }}
                                        </div>
                                    </div>
                                    <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb" alt="">
                                </td>
                                <div class="DetailsMb DetailsMb{{ $index }}">
                                    <div class="top">

                                        <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                            alt="" onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                        <h2>Referred</h2>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> First Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $each->firstname }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Last Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $each->lastname }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Email Address</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $each->email }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Date</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $each->created_at->format('F d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow ">
                                        <div class="left">
                                            <h2>Status </h2>
                                        </div>
                                        <div class="right">
                                            <div class="pill green_pill">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                {{ 'Registered' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <table class="orders_table main_table tm_table tm_datatable" id="tm_datatable">
                    <thead class="table_head">
                        <th>Name</th>
                        {{-- <th>Last Name</th> --}}
                        <th>Email Address</th>
                        <th>Date</th>
                        <th>Status</th>
                    </thead>
                    <tbody>
                        @foreach ($all_referrals as $each)
                            <tr class="registered">
                                <td class="face_row">{{ $each->getFullName() }}</td>
                                {{-- <td>{{ $each->lastname }}</td> --}}
                                <td>{{ $each->email }}</td>
                                <td>{{ $each->created_at->format('F d, Y') }}</td>
                                <td class="status_column " data-col_val="registered">
                                    <div class="pill green_pill" style="margin : auto">
                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                        </svg>
                                        {{ 'Registered' }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Refund Modal --}}
        <div class="modal" id="referalBonus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title" id="exampleModalLabel"><label for="">Bonus Withdraw</label></h3>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" onclick="showDialog('hide')">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Amount You've earned</label>
                            <input type="text" class="form-control" name="point_value" value="{{ $point ?? '0' }}"
                                id="point_value">
                            <input type="hidden" class="form-control" name="point_value_hidden"
                                value="{{ $point ?? '0' }}" id="point_value_hidden">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn_close" data-dismiss="modal"
                            onclick="showDialog('hide')">Close</button>
                        <button type="button" class="search_button" onclick="addToBalance(this)">Add</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- Refund Modal End --}}

    </div>
    <script>
        function showDialog(value) {
            if (value === 'show') {
                $('#referalBonus').show();
            } else {
                $('#referalBonus').hide();
            }
        }

        function addToBalance(button) {
            var bonus_point = parseInt(document.getElementById("point_value").value);
            var point_value_hidden = parseInt(document.getElementById("point_value_hidden").value);
            $(button).text('Waiting...');

            if (!isNaN(bonus_point) && !isNaN(point_value_hidden) && bonus_point > 0 && bonus_point <= point_value_hidden) {
                $.ajax({
                    type: 'GET',
                    url: '{{ route('driver.add.balance') }}',
                    data: {
                        bonus_point: bonus_point,
                    },
                    success: function(response) {
                        if (response.success == true) {
                            notifier.success("Successfully Added");
                            $(button).text('Add Balance');
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            notifier.alert("Failed");
                            $(button).text('Add Balance');
                        }
                    },
                    error: function(xhr, status, error) {
                        notifier.alert("Something went wrong");
                        $(button).text('Add Balance');
                    }
                });
            } else {
                // Handle the case where bonus_point is not a valid number or it is not within the range
                notifier.alert("Invalid bonus point value");
                $(button).text('Add Balance');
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
    </script>
@endsection
