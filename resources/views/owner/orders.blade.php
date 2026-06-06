@extends('layouts.owner')
@section('content')

    <style>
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

        .canvas-content:nth-child(2) .expires span {
            margin-left: 35px !important;
            width: 50%;
        }

        @media screen and (max-width: 1600px) {
            .offcanvas-end {
                width: 560px !important;
            }

            button.btn.btn-primary.car-btn {
                width: 480px !important;
            }

            .car-info {
                width: 90%;
                box-sizing: border-box;
                height: 189px;
                margin: 50px auto;
            }

            .car-heading {
                width: 100%;
                border-bottom: 1px solid rgba(179, 182, 218, 0.5);
            }

            .car-model-info {
                padding: 13px 6px 6px 6px;
                width: 100%;
            }

            .canvas-content {
                padding: 20px 6px 20px 6px;
                border-bottom: 1px solid rgba(179, 182, 218, 0.5);
            }
        }

        @media screen and (max-width: 1440px) {
            .offcanvas-end {
                width: 500px !important;
            }

            .car-model img {
                margin: 6px 10px 5px 6px;
                max-width: 160px;
                max-height: 95%;
                border-radius: 18px;
            }

            .car-info {
                width: 90%;
                box-sizing: border-box;
                height: auto;
                margin: 50px auto;
            }

            .car-info h1 {
                padding-top: 20px;
            }

            button.btn.btn-primary.car-btn {
                width: 100% !important;
            }

            .driver-info {
                padding-left: 20px;
            }

            .expires {
                display: flex;
                vertical-align: middle;
                align-items: center;
                margin-left: 29px;
                margin-bottom: 20px;
                width: 80%;
            }

            .car-model-info strong {
                font-size: 17px !important;
            }

            .car-heading h2 {
                color: #8f92a1;
                font-family: 'Rubik', sans-serif;
                font-size: 15px;
                padding-bottom: 5px;
                padding-top: 2px;
            }

            .expires h4 {
                font-size: 17px;
            }

            .expires span {
                font-size: 14px;
                line-height: 22px;
            }
        }

        .mobiletable {
            display: none
        }

        .DetailsMb {
            display: none;
        }

        #DataTables_Table_0_wrapper {
            display: none;
        }

        @media screen and (max-width: 768px) {
            .rental-container .heading {
                margin-bottom: 0px !important;
            }

            .rental-container .rental-box-title ul li {
                width: auto !important;
            }

            .rental-title-listing.rental-box-title ul {
                padding: 0 !important;
            }
        }

        .DetailsMb .right .dropdown {
            display: none
        }

        @media screen and (max-width : 500px) {
            .StatusDropdown {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                display: none;
                justify-content: flex-end;
                align-items: flex-end;
                z-index: 11111;
            }

            .StatusDropdownBg {
                position: absolute;
                width: 100vw;
                height: 100vh;
                background-color: #141F2BBF;
            }

            .DetailsMb .right .dropdown {
                background: white;
                width: 223px;
                height: max-content;
                margin-bottom: 54px;
                margin-right: 14px;
                flex-direction: column;
                gap: 15px;
                padding-bottom: 17px;
                position: absolute;
                z-index: 11111;
                box-shadow: 5px 5px 10px #80808078;
                bottom: 9px;
                right: 0;
            }

            .DetailsMb .right:has(input:checked) .dropdown {
                display: flex;
            }

            .DetailsMb .right .option {
                display: flex;
                height: 23px;
                align-items: center;
                padding-left: 14px;
            }

            .DetailsMb .right .option input {
                width: 14px;
                height: 14px;
            }

            .DetailsMb .right .option p {
                display: flex;
                flex-direction: row;
                justify-content: flex-start;
                font-size: 13px;
                line-height: 15px;
                color: black;
                margin-left: 10px;
                line-height: 9px;
                height: 23px;
                justify-content: space-between;
                width: 100%;
                padding-right: 20px;
                align-content: center
            }

            .DetailsMb .right .option p span {
                font-size: 11px;
                line-height: 15px;
                color: #8F92A1;
            }

            .DetailsMb .right h2 {
                font-size: 14px;
                line-height: 16px;
                background: #336AEA;
                color: white;
                height: 35px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .DetailsMb .right .option.btns {
                display: flex;
                justify-content: space-between;
                padding: 0 14px;
                align-items: center;
            }

            .DetailsMb .right .option.btns a {
                font-size: 10px;
                padding: 9px 12px;
                line-height: 11px;
                font-weight: 500;
                text-decoration: none;
                color: #336AEA;
                border: 1px solid #336AEA;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .DetailsMb .right .option.btns a:nth-child(2) {
                background: #336AEA;
                border: 0;
                color: white;
            }

            .DetailsMb .right .edit {
                background: #336AEA;
                border: 0;
                color: white !important;
                padding: 9px 12px !important;
                height: auto !important;
            }

            .filter {
                padding: 10px 5px;
            }

            .DetailsMb {
                height: 100% !important;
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

            .mobiletable .tableBody td:nth-child(2) {
                justify-content: flex-start !important;
            }

            #tm_datatable_wrapper {
                display: none;
            }

            .row.rental-container .table-responsive#tm_datatable {
                display: none !important;
            }

            .mobiletable .tableHead h2 {
                width: max-content !important;
            }

            .mobiletable {
                height: calc(100% - 80px) !important;
            }

            .mobiletable .tableBody p {
                font-weight: 600;
                color: #141F2B;
                text-transform: uppercase;
                width: max-content;
            }

            .mobiletable .tableBody p img {
                margin: 0 auto
            }

            .mobiletable .tableBody p:nth-child(1) {
                width: 72%;
            }

            .table-responsive {
                height: 55vh
            }


            .DetailsMb {
                font-family: 'Rubik';
                height: 100vh;
            }

            .DetailsMb .right {
                max-width: 50%;
            }

            .DetailsMb .left {
                padding-left: 10px;
                padding-right: 0;
            }

            table.dataTable.no-footer {
                width: 100% !important
            }

            .mobiletable .tableBody td {
                width: 43% !important;
            }

            .mobiletable .tableBody td:nth-child(1) {
                width: 40% !important;
            }

            .rental-container .rental-box-title ul li {
                padding: 0 !important
            }

            .rental-container .rental-box-title ul li a {
                padding: 0 5px
            }
        }

        @media screen and (max-width : 450px) {
            .rental-title-listing {
                height: auto !important
            }

            .DetailsMb {
                height: 78vh !important;
                overflow: scroll;
            }
        }
    </style>

    <article>

        {{-- <div class="StatusDropdown"> --}}
        {{-- <div class="StatusDropdownBg" onclick="openStatusDropdown(null, null, false)"></div> --}}


        {{-- </div> --}}
        <div class="container-fluid">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <h2 class="heading">Rentals</h2>
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li>
                                <h1>Orders</h1>
                            </li>
                            <li><a href="{{ route('owner.order.index') }}"
                                    @if (!request()->get('status')) class="active" @endif>Requests</a></li>
                            <li><a href="{{ route('owner.order.index', ['status' => 'approved']) }}"
                                    @if (request()->get('status') == 'approved') class="active" @endif>Approved</a></li>
                            <li><a href="{{ route('owner.order.index', ['status' => 'current']) }}"
                                    @if (request()->get('status') == 'current') class="active" @endif>Current</a></li>
                            <li><a href="{{ route('owner.order.index', ['status' => 'past']) }}"
                                    @if (request()->get('status') == 'past') class="active" @endif>Past</a></li>
                            <li><a href="{{ route('owner.order.index', ['status' => 'late']) }}"
                                    @if (request()->get('status') == 'late') class="active" @endif>Late</a></li>
                            <li><a href="{{ route('owner.order.index', ['status' => 'cancel']) }}"
                                    @if (request()->get('status') == 'cancel') class="active" @endif>Cancel</a></li>
                        </ul>
                    </div>

                    <div class="rental-box-content">
                        <div class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                            <div class="title-box d-flex align-items-center">
                                <h1>Rental Requests</h1>
                            </div>
                        </div>
                    </div>
                    <table class="mobiletable orders_table tm_datatable">
                        <?php
                        $index = 0;
                        ?>
                        <thead class="tableHead">
                            <th>Make, Model</th>
                            <th>Status</th>
                        </thead>
                        <tbody class="tableBody">

                            @foreach ($orders as $o)
                                @php
                                    $me = auth()->user();
                                    $listing = $o->listing;
                                    $owner = $listing->user;
                                    $driver = $o->user;
                                    $index += 1;
                                    $c = $o->status;
                                    $p = $o->payment_status == 'submitted' ? 'pending' : ($o->payment_status == 'completed' ? 'completed' : 'pending');
                                    $days = $o->get_days();
                                    $listing = $o->listing;
                                @endphp
                                <tr class="row">
                                    <td>{{ $listing->getFullName() }}</td>
                                    <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                        <div class="pills">
                                            <div
                                                class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                {{ ucfirst($c) }}<br>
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
                                            <h2>Orders</h2>
                                        </div>

                                        {{-- <div class="InnerRow">
                                            <div class="left">
                                                <h2>Expires</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $o->getRemainingTime() }}</p>
                                            </div>
                                        </div> --}}

                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Make, Model</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $listing->getFullName() }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Pickup</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $o->getStartDate() }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Rental</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $o->getStartDate() }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Driver</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $driver->getFullName() }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Net earning</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $o->getEarning() }}</p>
                                            </div>
                                        </div>

                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Status</h2>
                                            </div>
                                            <div class="right">
                                                <div
                                                    class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ ucfirst($c) }}<br>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Payment</h2>
                                            </div>
                                            <div class="right">
                                                <div
                                                    class="pill @if ($p == 'completed') green_pill @else red_pill @endif">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ ucfirst($p) }}<br>
                                                </div>
                                            </div>
                                        </div>

                                       @if (
                                            \Carbon\Carbon::now()->gte(\Carbon\Carbon::parse($o->start_date)) &&
                                                $o->payment_status == 'completed' &&
                                                $o->handover != 'checkedin')
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Car Status</h2>
                                            </div>
                                            <div class="right">
                                                <span>
                                                    @if ($o->handover == 'pending' || $o->handover == 'reserve')
                                                        <a href="{{ route('owner.order.handover', ['id' => $o->id, 'status' => 'checkedout']) }}"
                                                            style="color: white; text-decoration: none;"><button
                                                                type="button" class="start" style="font-size: 11px !important;">Checked out</button></a>
                                                    @endif
                                                    @if ($o->handover == 'checkedout')
                                                        <a href="{{ route('owner.order.handover', ['id' => $o->id, 'status' => 'checkedin']) }}"
                                                            style="color: white; text-decoration: none;"><button
                                                                type="button" class="start mt-2" style="font-size: 11px !important;">Checked In</button></a>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="InnerRow" style="position : relative">
                                            <div class="left">
                                                <h2>action</h2>
                                            </div>
                                            <div class="right">
                                                @if ($o->status != 'cancel')
                                                    <span class="review"
                                                        onclick="openStatusDropdown(event, <?php echo $index; ?>)">Review</span>
                                                @else
                                                    <span class="review">Cancel</span>
                                                @endif
                                                <div class="dropdown">
                                                    <h2>Update Listing Status</h2>
                                                    <div class="option">
                                                        <p>Earn <span>{{ $o->getEarning() }}</span></p>
                                                    </div>
                                                    <div class="option">
                                                        <p>Pickup <span>{{ $o->getStartDate() }} <br>
                                                                {{ $o->getStartDate('h:i A') }}</span></p>
                                                    </div>
                                                    <div class="option">
                                                        <p>Payment cycle <span>{{ $o->get_days() }}</span></p>
                                                    </div>
                                                    <div class="option">
                                                        <button style="font-size: 14px;"
                                                            onclick="window.location.href= `{{ route('owner.chats', $driver->id) }}`"
                                                            class="message" style="text-decoration : underline">Message
                                                            Driver</button>
                                                    </div>
                                                    @if ($o->status == 'pending')
                                                        <div class="option btns">
                                                            <a href="{{ route('owner.order.reject', $o->id) }}">Reject</a>
                                                            <a
                                                                href="{{ route('owner.order.approve', ['id' => $o->id, 'listing_id' => $o->listing->id]) }}">Accept</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <table class="table-responsive table tm_table tm_datatable" id="tm_datatable" cellspacing="0"
                        cellpadding="0" width="100%">
                        <thead>
                            <tr>
                </div>
                {{-- <th>Expires</th> --}}
                <th class="face_row">Make , Model</th>
                <th>Pickup</th>
                <th>Payment cycle</th>
                <th>Driver</th>
                <th>Type</th>
                <th>Status</th>
                <th>Payment</th>
                <th>action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $o)
                        @php
                            $me = auth()->user();
                            $listing = $o->listing;
                            $owner = $listing->user;
                            $driver = $o->user;
                        @endphp
                        <tr class="{{ $o->status }}">
                            <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1"
                                id="offcanvasRight_{{ $o->id }}" aria-labelledby="offcanvasRightLabel">
                                <!-- CANVAS CUSTOM HEADER -->
                                <div class="canvas-rental-title">
                                    <h5 class="offcanvas-title offcanvasRightLabel" id="offcanvasRightLabel">Rental
                                        Request
                                    </h5>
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
                                        {{-- <div class="expires">
                                            <img src="{{ asset('img/CLOCK.png') }}" alt="expires">
                                            <h4>
                                                Expires In
                                            </h4>
                                            <span class="remaining_seconds"
                                                data-seconds="{{ $o->getRemainingSeconds() }}">
                                                {{ $o->getRemainingTime() }}
                                            </span>
                                        </div> --}}
                                        <div class="expires">
                                            <img src="{{ asset('img/dollar.png') }}" alt="expires">
                                            <h4>
                                                Earn
                                            </h4>
                                            <span>
                                                {{ $o->getEarning() }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="canvas-content">
                                        <div class="expires">
                                            <h4>
                                                Pickup
                                            </h4>
                                            <span>
                                                {{ $o->getStartDate() }}
                                                <strong>
                                                    {{ $o->getStartDate('h:i A') }}
                                                </strong>
                                            </span>
                                        </div>
                                        <div class="expires">
                                            <h4>
                                                Payment cycle
                                            </h4>
                                            <span>
                                                {{ $o->get_days() }} Days
                                            </span>
                                        </div>

                                        @if (
                                            \Carbon\Carbon::now()->gte(\Carbon\Carbon::parse($o->start_date)) &&
                                                $o->payment_status == 'completed' &&
                                                $o->handover != 'checkedin')
                                            <div class="expires">
                                                <h4>
                                                    Car status
                                                </h4>
                                                <span>
                                                    @if ($o->handover == 'pending' || $o->handover == 'reserve')
                                                        <a href="{{ route('owner.order.handover', ['id' => $o->id, 'status' => 'checkedout']) }}"
                                                            style="color: white; text-decoration: none;"><button
                                                                type="button" class="start">Checked out</button></a>
                                                    @endif
                                                    @if ($o->handover == 'checkedout')
                                                        <a href="{{ route('owner.order.handover', ['id' => $o->id, 'status' => 'checkedin']) }}"
                                                            style="color: white; text-decoration: none;"><button
                                                                type="button" class="start mt-2">Checked In</button></a>
                                                    @endif
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="rank-section mb-4">
                                        <div class="driver-profile">
                                            <h4>
                                                Driver
                                            </h4>
                                            <a href="{{ route('owner.driver.get', $driver->id) }}" class="driver-info">
                                                <img src="{{ $driver->getProfilePic() }}" alt="profile"
                                                    style="width:44px;height:44px;border-radius:100%;object-fit: cover;">
                                                <h3>
                                                    {{ $driver->getFullName() }}
                                                </h3>

                                                <div class="d-flex">
                                                    {!! getStarsHtml($driver->id, 'driver') !!}
                                                </div>

                                            </a>
                                        </div>

                                        <div class="car-info d-flex">
                                            <div class="car-model">
                                                <img src="{{ $listing->getImage() }}" alt="car">
                                            </div>
                                            <div class="car-model-info">
                                                <strong>
                                                    {{ $listing->getFullName() }}
                                                </strong>
                                                <div class="car-heading">
                                                    <h2>
                                                        {{ $listing->vin }}
                                                    </h2>
                                                </div>
                                                <h1>
                                                    Price:
                                                    <span>{{ $o->getPriceRental() }}</span>
                                                </h1>
                                            </div>
                                        </div>
                                        @if ($o->status == 'pending')
                                            <div class="d-flex align-items-center justify-content-between mb-4"
                                                style="padding-left: 28px; padding-right: 29px;">
                                                <button class="exit"><a
                                                        href="{{ route('owner.order.reject', $o->id) }}"
                                                        style="text-decoration: none;">Reject</a></button>
                                                <a href="{{ route('owner.order.approve', ['id' => $o->id, 'listing_id' => $o->listing->id]) }}"
                                                    style="color: white; text-decoration: none;"><button type="submit"
                                                        class="start">Accept</button></a>
                                            </div>
                                        @endif
                                        <button class="btn btn-primary car-btn" type="button"
                                            onclick="window.location = '{{ route('owner.chats', $driver->id) }}'">
                                            Message Driver
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- CANVAS BODY END -->
                            {{-- <td>{{ $o->getRemainingTime() }}</td> --}}
                            <td class="face_row">{{ $listing->getFullName() }}</td>
                            <td>{{ $o->getStartDate() }}</td>
                            {{-- <td>{{$listing->vin}}</td> --}}
                            <td>{{ $o->get_days() }} Days</td>
                            <td>{{ $driver->getFullName() }}</td>
                            <td>{{ $o->getType() }}</td>
                            @php
                                $c = $o->status;
                                $p = $o->payment_status == 'submitted' ? 'pending' : ($o->payment_status == 'completed' ? 'completed' : 'pending');
                                $days = $o->get_days();
                                $listing = $o->listing;
                            @endphp
                            <td class="status_column {{ $c }}" data-col_val="{{ $c }}">
                                <div
                                    class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                    </svg>
                                    {{ ucfirst($c) }}<br>
                                </div>
                            </td>
                            <td class="status_column {{ $p }}" data-col_val="{{ $p }}">
                                <div class="pill @if ($p == 'completed') green_pill @else red_pill @endif">
                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                    </svg>
                                    {{ ucfirst($p) }}<br>
                                </div>
                            </td>

                            @if ($o->status != 'cancel')
                                <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_{{ $o->id }}"
                                    aria-controls="offcanvasRight" style="cursor: pointer;"
                                    data-id="{{ $o->id }}" class="review_button"><span
                                        class="review">Review</span>

                                </td>
                            @else
                                <td>Cancel</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                </table>

            </div>
        </div>
        </div>
    </article>
    <script>
        var intervals = [];

        function update_search(s) {
            var s_in = document.querySelector('#tm_datatable_filter input');
            s_in.value = s;
            s_in.dispatchEvent(new Event('keyup'));
        }

        function start_countdown(span) {
            for (let i of intervals) {
                clearInterval(i);
            }
            intervals = [];
            console.log('intial secs: ' + span.dataset.seconds);
            intervals.push(setInterval(() => {
                var total_seconds = parseInt(span.dataset.seconds);
                span.dataset.seconds = total_seconds - 1;

                var days = Math.floor(total_seconds / (24 * 3600));
                var hours = Math.floor((total_seconds % (24 * 3600)) / 3600);
                var minutes = Math.floor((total_seconds % 3600) / 60);
                var seconds = Math.floor(total_seconds % 60);

                console.log([days, hours, minutes, seconds]);
                span.innerHTML = `${days}:${hours}:${minutes}:${seconds}`;
            }, 1000));
        }
        window.addEventListener('DOMContentLoaded', () => {
            for (let i of document.querySelectorAll('.review_button')) {
                i.addEventListener('click', () => {
                    var canvas = document.querySelector('#offcanvasRight_' + i.dataset.id);
                    var countdown_span = canvas.querySelector('.remaining_seconds');
                    if (countdown_span.dataset.seconds != "NA") {
                        start_countdown(countdown_span);
                    }
                });
            }
        })
        const OpenDetailsMb = (id, bool) => {
            const container = document.querySelector(`.${id}`)
            const row = document.querySelectorAll(`.tableBody .row`)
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
        let openStatustoggle = false
        const openStatusDropdown = (e, id) => {
            openStatustoggle = !openStatustoggle
            if (openStatustoggle) {
                // document.querySelector(".StatusDropdown").style.display = "flex"
                document.querySelector(`.DetailsMb${id} .right .dropdown`).style.display = "flex"

            } else {
                // document.querySelector(".StatusDropdown").style.display = "none"
                document.querySelector(`.DetailsMb${id} .right .dropdown`).style.display = "none"
            }
        }
    </script>
@endsection
