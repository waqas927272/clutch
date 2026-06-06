@extends('layouts.admin')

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

        .span.review {}
    </style>
    <article>
        <div class="container-fluid listing-container">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li><a href="{{ route('admin.listings.index') }}" class="active">Listing</a></li>
                            <li><a href="{{ route('admin.listings.pending') }}">In Progress</a></li>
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
                                                <li class="active">
                                                    <a href="https://clutch.sn66.me/owner/listing/list?status=approved">
                                                        Active

                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://clutch.sn66.me/owner/listing/list?status=snoozed">
                                                        Snoozed

                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="https://clutch.sn66.me/owner/listing/list?status=rented">
                                                        Rented

                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-div">
                        <table class="table-responsive table pc-listing-table tm_table" cellspacing="0" cellpadding="0"
                            width="100%">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Year, Make, Model</th>
                                    <th>VIN</th>
                                    <th>DAILY</th>
                                    <th>UPDATED</th>
                                    <th>STATUS</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>


                                @foreach ($listing_pending as $key => $list)
                                    <tr data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_103"
                                        aria-controls="offcanvasRight_103" style="cursor: pointer;">
                                        <td>{{ $key + 1 }}</td>
                                        <td class="d-flex align-items-center border-0">
                                            <img src="{{ $list->getImage() }}" alt="" class="table-img">
                                            {{ $list->car_brand }} {{ $list->car_model }}
                                        </td>
                                        <td>{{ $list->vin }}</td>
                                        <td>₦{{ $list->daily_price }}</td>
                                        <td>{{ $list->updated_at }}</td>
                                        <td style="display : table-cell">
                                            <span class="">{{ $list->getStatusText() }}</span>
                                        </td>

                                        <td class="actions_column d-table-cell">
                                            <div style="display: flex; gap: 24px; ">

                                                <a href="#" class="edit">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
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

                                                <a href="{{ route('admin.listings.view', $list->id) }}" class="view">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_791_6396)">
                                                            <path
                                                                d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                                stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                            <path
                                                                d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                                stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_791_6396">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                                <a href="#" class="delete">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_1146_14440)">
                                                            <path
                                                                d="M10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.125 5.51269 14.4873 1.875 10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125Z"
                                                                stroke="#667085" stroke-width="2" stroke-miterlimit="10">
                                                            </path>
                                                            <path d="M4.25468 4.25391L15.7453 15.7445" stroke="#667085"
                                                                stroke-width="2" stroke-miterlimit="10"></path>
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_1146_14440">
                                                                <rect width="20" height="20" fill="white">
                                                                </rect>
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                    <div class="dataTables_paginate paging_simple_numbers" id="tm_datatable_paginate"><a
                            class="paginate_button previous disabled" aria-controls="tm_datatable" aria-disabled="true"
                            role="link" data-dt-idx="previous" tabindex="-1" id="tm_datatable_previous"><svg
                                width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M15.8337 9.99984H4.16699M4.16699 9.99984L10.0003 15.8332M4.16699 9.99984L10.0003 4.1665"
                                    stroke="#141F2B" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg> Previous</a><span><a class="paginate_button current" aria-controls="tm_datatable"
                                role="link" aria-current="page" data-dt-idx="0" tabindex="0">1</a><a
                                class="paginate_button " aria-controls="tm_datatable" role="link" data-dt-idx="1"
                                tabindex="0">2</a></span><a class="paginate_button next" aria-controls="tm_datatable"
                            role="link" data-dt-idx="next" tabindex="0" id="tm_datatable_next">Next <svg
                                width="20" height="20" viewBox="0 0 20 20" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M4.16699 9.99984H15.8337M15.8337 9.99984L10.0003 4.1665M15.8337 9.99984L10.0003 15.8332"
                                    stroke="#141F2B" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a></div>
                </div>
            </div>
        </div>
    </article>
@endsection
