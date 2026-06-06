@extends('layouts.admin')

@section('content')

    <style>
        .rental-container{
            --bs-gutter-x: 0px !important;
            padding: 0 0 0 0rem !important;
        }
        .search {
            display: flex !important;
        }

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
            border-radius: 5px;
            margin-right: 20px;
        }

        .offcanvas-end {
            width: 34vw;
        }

        .tm_status_section {
            cursor: pointer;
        }

        table.tm_table tbody td:nth-child(2) {
            font-weight: 700;
            color: #141F2B;
        }

        table.tm_table tbody td.actions_column div {
            justify-content: center;
        }

        table.tm_table tbody td span {
            margin: auto;
        }

        .paginate_button {
            padding: 0.5em 1em;
        }

        .filter-list {
            align-items: center;
            display: flex;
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

        .span.review {}

        #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
        }

        .DetailsMb {
            display: none;
        }
        .filter-list{
            gap: 10px;
        }

        @media screen and (max-width: 1550px){
            .listing-heading-filter h1:nth-child(1),
            .filter.d-flex.align-items-center img:nth-child(1), 
            .filter.d-flex.align-items-center span {
                display: none;
            }
            .rental-box-content {
                padding: 12px 0px 12px 2px;
            }
            .filter-list ul{
                margin: 0px !important;
            }
        }
        @media screen and (max-width: 1250px){
            .filter-list{
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        @media screen and (max-width : 768px) {
            .filter-list {
                flex-direction: column;
                padding-bottom: 0 !important;
            }
            .rental-title-listing.rental-box-title {
                display: none;
            }
            .filter-list ul li, .filter-list ul{
                height: auto !important;
            }
            .listing-heading-filter h1:nth-child(1){
                display: flex !important;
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

            article {
                padding-bottom: 60px !important;
            }
            .rental-title-listing,
            .rental-title-listing.rental-box-title ul{
                padding: 0px !important;
            }
            
            .request-box ul li,
            .request-box ul li a.active{
                width: 100%;
            }
            .rental-box-content {
                padding: 0px !important;
            }
            .row .request-box,
            .left .orders .request-box {
                border: 1px solid #336aea !important;
            }

            .rental-box-content {
                padding: 10px 0px 10px 10px;
            }

            .filter img,
            .filter span,
            .listing-heading-filter h2 {
                display: none;
            }

            .filter-list ul li,
            .filter-list ul {
                margin: 0px !important;
            }

            .filter-list ul li.active a {
                color: white;
                background: #336AEA;
            }

            .filter-list ul li {
                border: none !important;
                border-radius: 0px !important;
            }

            .filter-list ul li.active {
                background: #fff !important;
            }

            .title-box h1 {
                justify-content: center;
            }
        }
        
        @media screen and (max-width : 550px){
            .request-box ul li a{
                margin-right: 0px !important;
            }
            .filter-list ul li{
                width: auto;
            }
            .filter-list ul li, .filter-list ul{
                flex-wrap: wrap;
            }
        }

        @media screen and (max-width : 500px) {

            .rental-title-listing form input {
                height: 36px;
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
                row-gap: 5px;
            }

            .rental-title-listing form input {
                width: 200px !important;
            }

        }

        @media screen and (max-height : 768px) {
            .DetailsMb {
                max-height: 77vh !important;
                overflow: scroll !important;
            }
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
    </style>

    <article>
        <div class="container-fluid listing-container listings">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li><a href="{{ route('admin.listings.index') }}" class="active">Listing</a></li>
                        </ul>
                    </div>

                    <div class="rental-box-content">
                        <div
                            class="rental-title-listing box-title listing-filter-title-box  d-flex justify-content-between align-items-center">
                            <div class="title-box d-flex align-items-center border-0">
                                <div class="listing-heading-filter">
                                    <h1>Listing</h1>
                                    <div class="filter d-flex align-items-center">
                                        <img src="https://clutch.sn66.me/img/clarity_filter-line.png" alt="filter">
                                        <span>
                                            Add Filter
                                        </span>
                                        <div class="filter-list">
                                            <ul>
                                                <li @if (request()->get('status') != 'snoozed' &&
                                                        request()->get('status') != 'rented' &&
                                                        request()->get('status') != 'suspend' &&
                                                        request()->get('status') != 'pending') class="active" @endif>
                                                    <a href="{{ route('admin.listings.index') }}">
                                                        Active
                                                    </a>

                                                </li>
                                                <li @if (request()->get('status') == 'pending') class="active" @endif>
                                                    <a href="{{ route('admin.listings.index', ['status' => 'pending']) }}">
                                                        Pending
                                                    </a>

                                                </li>
                                                <li @if (request()->get('status') == 'snoozed') class="active" @endif>
                                                    <a href="{{ route('admin.listings.index', ['status' => 'snoozed']) }}">
                                                        Snoozed
                                                    </a>

                                                </li>
                                                <li @if (request()->get('status') == 'rented') class="active" @endif>
                                                    <a href="{{ route('admin.listings.index', ['status' => 'rented']) }}">
                                                        Rented
                                                    </a>

                                                </li>
                                                <li @if (request()->get('status') == 'suspend') class="active" @endif>
                                                    <a href="{{ route('admin.listings.index', ['status' => 'suspend']) }}">
                                                        Suspend
                                                    </a>

                                                </li>
                                            </ul>
                                            <div class="top_row">
                                                <form action="{{ route('driver.referrals') }}" method="POST">
                                                    @csrf
                                                    <input type="text" name="name" onkeyup="SearchInput(event)"
                                                        placeholder="Search by name or email..."
                                                        value="{{ request('name') }}">
                                                    {{-- <button type="submit" class="search_button">Search</button> --}}
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-div">
                        <table class="mobiletable main_table orders_table  tm_datatable">
                            <?php
                            $index = 0;
                            ?>
                            <thead class="tableHead">
                                <th>Car NAME</th>
                                <th>Amount</th>
                            </thead>
                            <tbody class="tableBody">
                                <script>
                                    const searchInput = document.querySelector('.header-search-field');
                                    const filteredListings = $listings2 ? $listings2.filter(listing => listing.email.toLowerCase().includes(searchInput
                                        .value.toLowerCase())) : '';


                                    const tableBody = document.querySelector('.tableBody'); // Assuming your table body has class="tableBody"

                                    // Clear existing rows
                                    tableBody.innerHTML = '';

                                    filteredListings.forEach(listing => {
                                        // Create a new table row element
                                        const row = document.createElement('tr');
                                        row.classList.add('row');

                                        // Add cells for car name, amount, etc. (you'll need to adapt this based on your table structure)
                                        const carNameCell = document.createElement('td');
                                        carNameCell.textContent = `${listing.car_brand} ${listing.car_model}`;
                                        row.appendChild(carNameCell);

                                        // ... Add cells for other properties

                                        // Append the row to the table body
                                        tableBody.appendChild(row);
                                    });
                                </script>
                                @foreach ($listings as $key => $list)
                                    @php
                                        $index += 1;
                                        $c = 'verified';
                                    @endphp
                                    <tr class="row ">
                                        <td>{{ $list->car_brand }} {{ $list->car_model }}</td>
                                        <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                            ₦{{ $list->daily_price }}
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
                                            <img src="{{ $list->getImage() }}" alt="" class="table-img">

                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2> S.No</h2>
                                                </div>
                                                <div class=" face_row right">
                                                    <p>{{ $key + 1 }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Car Name</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $list->car_brand }} {{ $list->car_model }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Reg No</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $list->vin }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Price/Day</h2>
                                                </div>
                                                <div class="right">
                                                    <p>₦{{ $list->daily_price }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>UPDATED</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $list->updated_at }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>STATUS</h2>
                                                </div>
                                                <div class="right">
                                                    <p>{{ $list->getStatusText() }}</p>
                                                </div>
                                            </div>
                                            <div class="InnerRow">
                                                <div class="left">
                                                    <h2>Actions</h2>
                                                </div>
                                                <div class="right">
                                                    <div style="display: flex; gap: 24px; ">

                                                        <a href="{{ route('admin.listings.edit', $list->id) }}"
                                                            class="edit">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_791_6392)">
                                                                    <path
                                                                        d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                        stroke="#667085" stroke-width="1.66667"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                    </path>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_791_6392">
                                                                        <rect width="20" height="20" fill="white">
                                                                        </rect>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </a>

                                                        <a href="{{ route('admin.listings.view', $list->id) }}"
                                                            class="view">
                                                            <svg width="20" height="20" viewBox="0 0 20 20"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_791_6396)">
                                                                    <path
                                                                        d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                    </path>
                                                                    <path
                                                                        d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                    </path>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_791_6396">
                                                                        <rect width="20" height="20"
                                                                            fill="white">
                                                                        </rect>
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
                                                                        stroke-miterlimit="10">
                                                                    </path>
                                                                    <path d="M4.25468 4.25391L15.7453 15.7445"
                                                                        stroke="#667085" stroke-width="2"
                                                                        stroke-miterlimit="10"></path>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_1146_14440">
                                                                        <rect width="20" height="20"
                                                                            fill="white">
                                                                        </rect>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </a>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Car Information</th>
                                    <th>Owner Name</th>
                                    <th>Reg No</th>
                                    <th>Price/Day</th>
                                    <th>UPDATED</th>
                                    <th>STATUS</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>


                                @foreach ($listings as $key => $list)
                                    <tr data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_103"
                                        aria-controls="offcanvasRight_103" style="cursor: pointer;">
                                        <td>{{ $key + 1 }}</td>
                                        <td class="d-flex align-items-center border-0">
                                            <img src="{{ $list->getImage() }}" alt="" class="table-img">
                                            {{ $list->getFullName() }}
                                        </td>
                                        <td>{{ $list->user->getFullName() }}</td>
                                        <td>{{ $list->vin }}</td>
                                        <td>₦{{ $list->daily_price }}</td>
                                        <td>{{ $list->updated_at }}</td>
                                        <td style="display : table-cell">
                                            <span class="">{{ $list->getStatusText() }}</span>
                                        </td>
                                        @if ($list->status == 'suspend' && $list->user->suspend_status == 'no')
                                            <td><button type="submit" class="btn_close" data-toggle="modal"
                                                    data-target="#activeModal"
                                                    onclick="getListingId({{ $list->id }})">Active</button></td>
                                        @else
                                            <td class="actions_column d-table-cell">
                                                <div style="display: flex; gap: 24px; ">

                                                    <a href="{{ route('admin.listings.edit', $list->id) }}"
                                                        class="edit">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_791_6392)">
                                                                <path
                                                                    d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                    stroke="#667085" stroke-width="1.66667"
                                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_791_6392">
                                                                    <rect width="20" height="20" fill="white">
                                                                    </rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </a>

                                                    <a href="{{ route('admin.listings.view', $list->id) }}"
                                                        class="view">
                                                        <svg width="20" height="20" viewBox="0 0 20 20"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <g clip-path="url(#clip0_791_6396)">
                                                                <path
                                                                    d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                                    stroke="#667085" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path
                                                                    d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                                    stroke="#667085" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_791_6396">
                                                                    <rect width="20" height="20" fill="white">
                                                                    </rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </a>


                                                    @if ($list->status == 'approved')
                                                        <a href="javascript:void(0)" class="delete" data-toggle="modal"
                                                            data-target="#suspendModal"
                                                            onclick="getListingId({{ $list->id }})">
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
                                                    @endif
                                                </div>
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


        <!-- Suspend Modal -->
        <div class="modal" id="suspendModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 style="font-weight: 600;" class="modal-title" id="exampleModalLabel">Suspend List</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                    </div>
                    <form action="{{ route('admin.suspend.listing') }}" method="POST">
                        @csrf
                        <input type="hidden" name="listing_id" id="listing_id">
                        <input type="hidden" name="status" value="suspend">
                        <div class="modal-body text-center">
                            <h2 style="font-size: 17px; font-weight: bold;">Are you sure you want to Suspend this List ?
                            </h2>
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
                    <form action="{{ route('admin.suspend.listing') }}" method="POST">
                        @csrf
                        <input type="hidden" name="listing_id" id="listing_id_active">
                        <input type="hidden" name="status" value="approved">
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

    </article>
    <script>
        function getListingId(listing_id) {
            document.getElementById('listing_id').value = listing_id;
            document.getElementById('listing_id_active').value = listing_id;
        }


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
            // $users = json_encode($listings);
        @endphp
        const SearchInput = (e) => {
            var listingJson = @php echo $listings; @endphp;


            const template = document.createElement("template")
            const searchedResults = document.querySelector("table#tm_datatable tbody")

            const searchedValue = listingJson.filter(item => item.car_brand.toLowerCase().startsWith(e.target.value
                .toLowerCase()) || item.car_model.toLowerCase().startsWith(e.target.value
                .toLowerCase()));
            // console.log(searchedValue)

            if (window.innerWidth <= 500) {
                document.querySelector("table.mobiletable tbody").innerHTML = ""
                searchedValue.forEach((element, index) => {

                    template.innerHTML = `
                    <tr class="row  odd">
                                        <td class="sorting_1">${element.car_brand} ${element.car_model}</td>
                                        <td class="numbers" onclick="OpenDetailsMb('DetailsMb${index + 1}', true)">${element.daily_price}
                                            <img src="https://clutch.sn66.me/img/tdRightArrowMb.png" class="tdRightArrowMb" alt=""></td>
                                        
                                    </tr>
                    `

                    document.querySelector("table.mobiletable tbody").append(template.content.firstElementChild)
                });
            } else {
                document.querySelector("table#tm_datatable tbody").innerHTML = ""
                searchedValue.forEach((element, index) => {
                    let img = element.images
                    let imgsrc = 'img/car2.png'
                    if (img.length != 0) {
                        imgsrc = img[0].file
                    }
                    template.innerHTML = `
                    <tr data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_103" aria-controls="offcanvasRight_103" style="cursor: pointer;" class="odd">
                                        <td class="sorting_1">${index + 1}</td>
                                        <td class="d-flex align-items-center border-0">
                                            <img src="../${imgsrc}" alt="" class="table-img">
                                            ${element.car_brand} ${element.car_model}</td>
                                        <td>${element.vin}</td>
                                        <td>${element.daily_price}</td>
                                        <td>${element.updated_at} </td>
                                        <td style="display : table-cell"><span class="">${element.status}</span></td>
                                        <td class="actions_column d-table-cell">
                                        <div style="display: flex; gap: 24px; ">

<a href="https://clutch.sn66.me/admin/listing-edit/${element.id}" class="edit">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g clip-path="url(#clip0_791_6392)">
            <path d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z" stroke="#667085" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"></path>
        </g>
        <defs>
            <clipPath id="clip0_791_6392">
                <rect width="20" height="20" fill="white">
                </rect>
            </clipPath>
        </defs>
    </svg>
</a>

<a href="https://clutch.sn66.me/admin/listing-view/${element.id}" class="view">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
        <g clip-path="url(#clip0_791_6396)">
            <path d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
        </g>
        <defs>
            <clipPath id="clip0_791_6396">
                <rect width="20" height="20" fill="white">
                </rect>
            </clipPath>
        </defs>
    </svg>
</a>


                                                        <a href="javascript:void(0)" class="delete" data-toggle="modal" data-target="#suspendModal" onclick="getListingId(237)">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_1146_14440)">
                <path d="M10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.125 5.51269 14.4873 1.875 10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125Z" stroke="#667085" stroke-width="2" stroke-miterlimit="10"></path>
                <path d="M4.25468 4.25391L15.7453 15.7445" stroke="#667085" stroke-width="2" stroke-miterlimit="10"></path>
            </g>
            <defs>
                <clipPath id="clip0_1146_14440">
                    <rect width="20" height="20" fill="white"></rect>
                </clipPath>
            </defs>
        </svg>
    </a>
                                                </div>
                                                </td>
                                        </tr>
                                        `
                                    //     <div class="pill yellow_pill">
                                    //         <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    //             <circle cx="4" cy="4" r="4" fill="#22C55E"></circle>
                                    //         </svg>
                                    //         ${element.driver_status}
                                    //     </div>
                                    // </div>
                                    // <img src="https://clutch.sn66.me/img/tdRightArrowMb.png" class="tdRightArrowMb" alt=""></td>
                                

                    document.querySelector("table#tm_datatable tbody").append(template.content
                        .firstElementChild)
                });
            }

            if (e.target.value == "") {
                // searchedResults.innerHTML = ""
            }
        }
    </script>
@endsection
