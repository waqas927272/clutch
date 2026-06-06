@extends('layouts.owner')

@section('content')
    <style>
        .driver_dp {
            width: 137px;
            height: 137px;
            border-radius: 100%;
            object-fit: cover;
        }

        .review_dp {
            width: 84px;
            height: 84px;
            border-radius: 100%;
            margin-right: 10px;
            object-fit: cover;
        }

        .btn-primary {
            background-color: #0d6efd;
        }

        .btn-primary:hover {
            color: #fff;
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }

        .table-img {
            width: 78px;
            max-height: 50px;
            object-fit: cover;
            f border-radius: 5px;
            margin-right: 20px;
        }

        .offcanvas-end {
            width: 34vw;
        }

        .tm_status_section {
            cursor: pointer;
        }

        span.review {
            margin: 0 auto !important;
        }

        table.tm_table tbody td:has(span) {
            display: table-cell !important;
        }

        .request-box .table-div table.tm_table {
            border-collapse: collapse;
            width: 100% !important;
        }

        .StatusDropdown {
            display: none
        }

        @media screen and (max-width: 1280px) {
            .request-box .table-div table.tm_table {
                border-collapse: collapse;
                width: 100% !important;
            }
        }

        #DataTables_Table_0_wrapper {
            display: none;
        }

        .hidden {
            display: none !important;
        }

        .DetailsMb .right .dropdown {
            display: none
        }

        @media screen and (max-width : 500px) {

            #DataTables_Table_1_wrapper {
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

            .mobiletable .tableBody td:nth-child(2) {
                justify-content: flex-start !important;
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
                width: 50% !important;
            }

            .mobiletable .tableBody td:nth-child(1) {
                width: 48% !important;
            }

            .DetailsMb {
                max-height: calc(86vh - 54px);
                overflow: scroll;
            }

            .DetailsMb .right:has(.dropdown) {
                position: relative;
            }

            .DetailsMb .right span.review {
                position: relative;
            }

            .DetailsMb .right span.review input {
                position: absolute;
                width: 100%;
                height: 100%;
                left: 0;
                top: 0;
                opacity: 0;
            }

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
                height: max-content;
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
                line-height: 15px;
                height: max-content;
                justify-content: space-between;
                width: 100%;
                padding-right: 20px;
                align-content: center
            }

            .DetailsMb .right .option p span {
                font-size: 11px;
                line-height: 15px;
                color: #8F92A1;
                text-align: right;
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
                padding: 6px 12px !important;
                width: max-content !important;
                height: auto !important;
            }

            .filter {
                padding: 10px 5px;
            }
        }

        @media screen and (max-width : 450px) {

            .rental-container .heading,
            .rental-container .rental-box-content {
                height: 36px;
                padding: 0;
                align-items: center;
                display: grid;
                padding-left: 20px;
            }

            .rental-box-content,
            .rental-title-listing {
                padding: 0 !important;
            }
        }
    </style>
    <article>
        <!-- <div class="StatusDropdown">
                            <div class="StatusDropdownBg" onclick="openStatusDropdown(null, null, false)"></div>

                            <div class="dropdown">
                                <h2>Update Listing Status</h2>
                                <div class="option">
                                    <input type="radio" name="status">
                                    <p>Active <span>Make this car active</span></p>
                                </div>
                                <div class="option">
                                    <input type="radio" name="status">
                                    <p>Snooze <span>This car is temporarily deactivated</span></p>
                                </div>
                                <div class="option">
                                    <input type="radio" name="status">
                                    <p>Delete Listing <span>Remove your car permanently</span></p>
                                </div>
                                <div class="option">
                                    <input type="radio" name="status" style="visibility : hidden">
                                    <p class="edit">Edit</p>
                                </div>
                                <div class="option btns">
                                    <button onclick="openStatusDropdown(null, null, false)">Close</button>
                                    <button>Update</button>
                                </div>
                            </div>
                        </div> -->
        <div class="container-fluid listing-container">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <h2 class="heading">Listing</h2>
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li><a href="{{ route('owner.listing.index', ['status' => 'approved']) }}"
                                    @if (request()->get('status') != 'draft') class="active" @endif>Listing</a></li>
                            {{-- <li><a href="{{ route('owner.listing.index', ['status' => 'draft']) }}"
                                    @if (request()->get('status') == 'draft') class="active" @endif>In Progress</a></li> --}}
                        </ul>
                    </div>
                    <div class="rental-box-content">
                        <div
                            class="rental-title-listing box-title listing-filter-title-box  d-flex justify-content-between align-items-center">
                            <div class="title-box d-flex align-items-center border-0">
                                <div class="listing-heading-filter">
                                    <h1>Listing</h1>
                                    @if (request()->get('status') != 'draft')
                                        <div class="filter d-flex align-items-center">
                                            {{-- <img src="{{ asset('img/clarity_filter-line.png') }}" alt="filter">
                                            <span>
                                                Add Filter
                                            </span> --}}
                                            <div class="filter-list">
                                                <ul>
                                                    <li @if (request()->get('status') != 'snoozed' &&
                                                            request()->get('status') != 'rented' &&
                                                            request()->get('status') != 'suspend' &&
                                                            request()->get('status') != 'approved' &&
                                                            request()->get('status') != 'pending') class="active" @endif>
                                                        <a href="{{ route('owner.listing.index') }}">
                                                            All
                                                        </a>
                                                    </li>
                                                    <li @if (request()->get('status') == 'approved') class="active" @endif>
                                                        <a
                                                            href="{{ route('owner.listing.index', ['status' => 'approved']) }}">
                                                            Active
                                                        </a>
                                                    </li>
                                                    <li @if (request()->get('status') == 'pending') class="active" @endif>
                                                        <a
                                                            href="{{ route('owner.listing.index', ['status' => 'pending']) }}">
                                                            Pending
                                                        </a>
                                                    </li>
                                                    <li @if (request()->get('status') == 'snoozed') class="active" @endif>
                                                        <a
                                                            href="{{ route('owner.listing.index', ['status' => 'snoozed']) }}">
                                                            Snoozed
                                                            {{-- <img class="close-icon"
														src="{{ asset('img/Vector-cross.png') }}" alt="cross-img"> --}}
                                                        </a>
                                                    </li>
                                                    <li @if (request()->get('status') == 'rented') class="active" @endif>
                                                        <a
                                                            href="{{ route('owner.listing.index', ['status' => 'rented']) }}">
                                                            Rented
                                                        </a>
                                                    </li>
                                                    <li @if (request()->get('status') == 'suspend') class="active" @endif>
                                                        <a
                                                            href="{{ route('owner.listing.index', ['status' => 'suspend']) }}">
                                                            Suspend
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-div">

                        <table class="mobiletable orders_table tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>Make, Model</th>
                                <th>Action</th>
                            </thead>
                            <tbody class="tableBody">

                                @foreach ($listings as $l)
                                    @php
                                        $index += 1;
                                    @endphp
                                    <tr class="row">
                                        <td>{{ $l->getFullName() }}</td>
                                        <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                            <span class="review">Review</span>
                                            <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                                alt="">
                                        </td>
                                        <div class="DetailsMb DetailsMb{{ $index }}">
                                            <div class="top">
                                                <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                    alt=""
                                                    onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                                <h2>Listings</h2>
                                            </div>
                                            <img src="{{ $l->getImage() }}" alt="" class="table-img">
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>S.No</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $l->id }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Make, Model</h2>
                                                </div>
                                                <div class="right">
                                                    <p>
                                                        {{ $l->getFullName() }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Reg No</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $l->vin }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>DAILY</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $l->getPrice() }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>UPDATED</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $l->getStartDate() }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>STATUS</h2>
                                                </div>
                                                <div class="right">
                                                    <span class="review"
                                                        onclick="openStatusDropdown(event, <?php echo $index; ?>, true)">Review</span>
                                                    <div class="dropdown">
                                                        <h2>Update Listing Status</h2>
                                                        <div class="option">
                                                            <input type="radio" name="status">
                                                            <p>Active <span>Make this car active</span></p>
                                                        </div>
                                                        <div class="option">
                                                            <input type="radio" name="status">
                                                            <p>Snooze <span>This car is temporarily deactivated</span></p>
                                                        </div>
                                                        <div class="option">
                                                            <input type="radio" name="status">
                                                            <p>Delete Listing <span>Remove your car permanently</span></p>
                                                        </div>
                                                        <div class="option">
                                                            <input type="radio" name="status"
                                                                style="visibility : hidden">
                                                            <p class="edit"
                                                                onclick="window.location.href=`{{ route('owner.listing.edit', $l->id) }}`">
                                                                Edit</p>
                                                        </div>
                                                        <div class="option btns">
                                                            <a
                                                                onclick="openStatusDropdown(event, <?php echo $index; ?>)">Close</a>
                                                            <a>Update</a>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>



                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>

                        <table class="tm_datatable table-responsive table pc-listing-table tm_datatable tm_table"
                            cellspacing="0" cellpadding="0" width="100%">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Make, Model</th>
                                    <th>Reg No</th>
                                    <th>DAILY</th>
                                    <th>UPDATED</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($listings as $key => $l)
                                    <tr data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_{{ $l->id }}"
                                        aria-controls="offcanvasRight_{{ $l->id }}" style="cursor: pointer;">
                                        <div class="offcanvas offcanvas-end" tabindex="-1"
                                            id="offcanvasRight_{{ $l->id }}"
                                            aria-labelledby="offcanvasRightLabel_{{ $l->id }}">
                                            <!-- CANVAS CUSTOM HEADER -->

                                            <div class="canvas-rental-title listing-canvas">
                                                <img class="offcanvas-title"
                                                    id="offcanvasRightLabel_{{ $l->id }} canvas-img"
                                                    src="{{ $l->getImage() }}">
                                                <button type="button" class="btn-close close-btn"
                                                    data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                            </div>
                                            <!-- CANVASS CUSTOM HEADER -->
                                            <!-- CANVAS BODY  -->
                                            <div class="offcanvas-body offbody" id="offbody">
                                                <div class="canvas-content detail-listing">
                                                    <div class="listing-canvas-detail">
                                                        <h1>
                                                            {{ $l->getFullName() }}
                                                        </h1>
                                                        <h2>
                                                            {{ $l->vin }}
                                                        </h2>
                                                    </div>
                                                    <div class="canvas-icon d-flex align-items-center">
                                                        <img src="{{ asset('img/share-icon.png') }}" alt="icons"
                                                            onclick="copy_element('{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}')">
                                                        <span
                                                            onclick="copy_element('{{ route('driver.book.get', ['slug' => $l->getSlug(), 'id' => $l->id]) }}')">
                                                            Share
                                                        </span>
                                                        <a href="{{ route('owner.listing.edit', $l->id) }}"
                                                            class="d-flex">
                                                            <img src="{{ asset('img/edit-icon.png') }}" alt="icons">
                                                            <span>Edit</span>
                                                        </a>
                                                        <img src="{{ asset('img/help-icon.png') }}" alt="icons">
                                                        <span>
                                                            Help
                                                        </span>
                                                    </div>

                                                </div>
                                                <div class="canvas-content details">
                                                    <h1>
                                                        Listing Details
                                                    </h1>
                                                </div>
                                                <div class="canvas-content listing-values">
                                                    <div class="values">
                                                        <div class="daily-details d-flex">
                                                            <h1>
                                                                Daily Price:
                                                            </h1>
                                                            <div class="values-details d-flex">
                                                                <h2>
                                                                    {{ $l->getPrice() }}
                                                                </h2>
                                                            </div>

                                                        </div>
                                                        <div class="daily-details d-flex">
                                                            <h1>
                                                                Weekly Discount:
                                                            </h1>
                                                            <div class="values-details d-flex">
                                                                <h2>
                                                                    {{ $l->weekly_discount }}%
                                                                </h2>
                                                            </div>

                                                        </div>
                                                        <div class="daily-details d-flex">
                                                            <h1>
                                                                Monthly Discount:
                                                            </h1>
                                                            <div class="values-details d-flex">
                                                                <h2>
                                                                    {{ $l->monthly_discount }}%
                                                                </h2>
                                                            </div>

                                                        </div>
                                                        <div class="daily-details d-flex">
                                                            <h1>
                                                                Allowed Miles:
                                                            </h1>
                                                            <div class="values-details d-flex">
                                                                <h2>
                                                                    {{ $l->allowed_mileage }}
                                                                </h2>
                                                            </div>

                                                        </div>
                                                        <div class="daily-details d-flex">
                                                            <h1>
                                                                Pickup Address:
                                                            </h1>
                                                            <div class="values-details d-flex">
                                                                <h2>
                                                                    {{ $l->address }}
                                                                </h2>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <h5>
                                                        Manage Listings
                                                    </h5>
                                                </div>
                                                <div class="canvas-content canvas-footer tm_status_section toggle-offbody"
                                                    id="toggleON" onclick="toggle_offbody(this)">
                                                    <div
                                                        class="listing-status d-flex align-items-center justify-content-between">
                                                        <div class="main-parent">
                                                            <div class="status-heading d-flex">
                                                                <h1>
                                                                    Listing Status:
                                                                </h1>
                                                                <span>
                                                                    {{ ucfirst($l->status) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @if ($l->status != 'draft')
                                                            <img src="{{ asset('img/less-then.png') }}" alt="#">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="offcanvas-body offbody2 d-none" id="offbody2">

                                                <div class="canvas-content detail-listing">
                                                    <div class="listing-canvas-detail">
                                                        <h1>
                                                            {{ $l->getFullName() }}
                                                        </h1>
                                                        <h2>
                                                            {{ $l->vin }}
                                                        </h2>
                                                    </div>
                                                    <div class="canvas-icon d-flex align-items-center">
                                                        <img src="{{ asset('img/share-icon.png') }}" alt="icons">
                                                        <span>
                                                            Share
                                                        </span>
                                                        <img src="{{ asset('img/edit-icon.png') }}" alt="icons">
                                                        <a href="{{ route('owner.listing.edit', $l->id) }}">
                                                            <span>Edit</span>
                                                        </a>
                                                        <img src="{{ asset('img/help-icon.png') }}" alt="icons">
                                                        <span>
                                                            Help
                                                        </span>
                                                    </div>

                                                </div>
                                                <div class="canvas-content details">
                                                    <h1>
                                                        Update Listing Status
                                                    </h1>
                                                </div>
                                                <div class="canvas-content listing-values">
                                                    <div class="values">
                                                        <!-- <div class="daily-details d-flex">
                                 <h1>
                                  Daily Price:
                                 </h1>
                                 <div class="values-details d-flex">
                                  <h2>
                                   {{ $l->getPrice() }}
                                  </h2>
                                 </div>

                                </div>
                                <div class="daily-details d-flex">
                                 <h1>
                                  Weekly Discount:
                                 </h1>
                                 <div class="values-details d-flex">
                                  <h2>
                                   {{ $l->weekly_discount }}%
                                  </h2>
                                 </div>

                                </div>
                                <div class="daily-details d-flex">
                                 <h1>
                                  Monthly Discount:
                                 </h1>
                                 <div class="values-details d-flex">
                                  <h2>
                                   {{ $l->monthly_discount }}%
                                  </h2>
                                 </div>

                                </div>
                                <div class="daily-details d-flex">
                                 <h1>
                                  Allowed Miles:
                                 </h1>
                                 <div class="values-details d-flex">
                                  <h2>
                                   {{ $l->allowed_mileage }}
                                  </h2>
                                 </div>

                                </div>
                                <div class="daily-details d-flex">
                                 <h1>
                                  Pickup Address:
                                 </h1>
                                 <div class="values-details d-flex">
                                  <h2>
                                   {{ $l->address }}
                                  </h2>
                                 </div>
                                </div> -->
                                                    </div>
                                                    <form
                                                        action="{{ route('owner.listing.update-status', ['id' => $l->id]) }}"
                                                        method="GET" class="canvas-content listing-values"
                                                        style="border: none;">
                                                        <div class="radio-btn-parent">
                                                            <div class="radio-btn-box">
                                                                <input type="radio" name="status" value="approved"
                                                                    @if ($l->status == 'approved') checked @endif>
                                                                <div class="right">
                                                                    <h2>Active</h2>
                                                                    <p>Make this car active</p>
                                                                </div>
                                                            </div>
                                                            <div class="radio-btn-box">
                                                                <input type="radio" name="status" value="snoozed"
                                                                    @if ($l->status == 'snoozed') checked @endif>
                                                                <div class="right">
                                                                    <h2>Snooze</h2>
                                                                    <p>This car is temporarily deactivated</p>
                                                                </div>
                                                            </div>
                                                            <div class="radio-btn-box">
                                                                <input type="radio" name="status" value="deleted">
                                                                <div class="right">
                                                                    <h2>Delete Listing</h2>
                                                                    <p>Remove your car permanently</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="canvas-btns">
                                                            <button type="button" class="back-btn toggle-offbody"
                                                                id="toggleOFF" onclick="backpressed(this)">Back</button>
                                                            <button type="submit" class="continue-btn">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <td>{{ $key + 1 }}</td>
                                            <td class="d-flex align-items-center border-0">
                                                <img src="{{ $l->getImage() }}" alt="" class="table-img">
                                                {{ $l->getFullName() }}
                                            </td>
                                            <td>{{ $l->vin }}</td>
                                            <td>{{ $l->getPrice() }}</td>
                                            <td>{{ $l->getStartDate() }}</td>
                                            <td><span class="review">Review</span></td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <!-- <div class="accordion" id="accordionExample">
                          <div class="accordion-item">
                           <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                             <img src="{{ asset('img/arrow-right.png') }}" alt="#" class="arrow-right">
                             2013 PRIUS TOYOTA
                            </button>
                           </h2>
                           <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                             <strong>YEAR, MAKE, MODEL: </strong>2013 PRIUS Toyota<br>
                             <strong>VIN: </strong> 3FAHP0CG0BR379887<br>
                             <strong>DAILY: </strong> $49.00<br>
                             <strong>UPDATED: </strong> March 14, 2023<br>
                             <strong>STATUS: </strong> COMPLETED<br>
                             <div class="accordion-link-btn">
                              <a href="#.">Read More</a>
                             </div>
                            </div>
                           </div>
                          </div>
                          <div class="accordion-item">
                           <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                             <img src="{{ asset('img/arrow-right.png') }}" alt="#" class="arrow-right">
                             2013 PRIUS TOYOTA
                            </button>
                           </h2>
                           <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                             <strong>YEAR, MAKE, MODEL: </strong>2013 PRIUS Toyota<br>
                             <strong>VIN: </strong> 3FAHP0CG0BR379887<br>
                             <strong>DAILY: </strong> $49.00<br>
                             <strong>UPDATED: </strong> March 14, 2023<br>
                             <strong>STATUS: </strong> COMPLETED<br>
                             <div class="accordion-link-btn">
                              <a href="#.">Read More</a>
                             </div>
                            </div>
                           </div>
                          </div>
                          <div class="accordion-item">
                           <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                             <img src="{{ asset('img/arrow-right.png') }}" alt="#" class="arrow-right">
                             2013 PRIUS TOYOTA
                            </button>
                           </h2>
                           <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                             <strong>YEAR, MAKE, MODEL: </strong>2013 PRIUS Toyota<br>
                             <strong>VIN: </strong> 3FAHP0CG0BR379887<br>
                             <strong>DAILY: </strong> $49.00<br>
                             <strong>UPDATED: </strong> March 14, 2023<br>
                             <strong>STATUS: </strong> COMPLETED<br>
                             <div class="accordion-link-btn">
                              <a href="#.">Read More</a>
                             </div>
                            </div>
                           </div>
                          </div>
                         </div> -->


                    </div>
                </div>
            </div>
        </div>
    </article>
    <script>
        // function toggle_offbody(el) {
        // 	var parent = el.parentElement.parentElement;
        // 	for(let i of parent.querySelectorAll('.offcanvas-body')){
        // 		i.classList.toggle('d-none');
        // 	}
        // }


        function toggle_offbody() {}

        function backpressed() {}

        function copy_element(text) {
            navigator.clipboard.writeText(text).then(function() {
                alert('Copied to clipboard');
            }).catch(function(err) {
                console.error('Unable to copy URL to clipboard', err);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Use a common class for the toggle and back buttons
            var toggleButtons = document.querySelectorAll('.toggle-offbody');

            toggleButtons.forEach(function(toggleButton) {
                toggleButton.addEventListener('click', function() {
                    toggleOffcanvasBody(this);
                });
            });

            function toggleOffcanvasBody(el) {
                var parentOffcanvas = el.closest('.offcanvas');
                if (parentOffcanvas) {
                    // Find all offcanvas-body elements within the parent offcanvas
                    var offcanvasBodies = parentOffcanvas.querySelectorAll('.offcanvas-body');
                    offcanvasBodies.forEach(function(offcanvasBody) {
                        offcanvasBody.classList.toggle('d-none');
                    });
                }
            }
        });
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
