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

        table.tm_table tbody td.actions_column div {
            justify-content: center;
        }

        table.tm_table tbody td span {
            margin: auto;
        }

        .title-box .rental-box-title {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .rental-box-content {
            padding-top: 0;
        }

        .paginate_button {
            padding: 0.5em 1em;
        }
    </style>
    <article>
        <div class="container-fluid listing-container reservations">
            <div class="row rental-container" style="flex-direction: column; gap: 16px;">
                <div class="request-box">
                    <div class="rental-title-listing rental-box-title">
                        <ul>
                            <li>
                                <h1>Orders</h1>
                            </li>
                            <li><a href="{{ route('admin.reservations.index') }}"
                                    @if (!request()->get('status')) class="active" @endif>Requests</a></li>
                            <li><a href="{{ route('admin.reservations.index', ['status' => 'approved']) }}"
                                    @if (request()->get('status') == 'approved') class="active" @endif>Approved</a></li>
                            <li><a href="{{ route('admin.reservations.index', ['status' => 'current']) }}"
                                    @if (request()->get('status') == 'current') class="active" @endif>Current</a></li>
                            <li><a href="{{ route('admin.reservations.index', ['status' => 'past']) }}"
                                    @if (request()->get('status') == 'past') class="active" @endif>Past</a></li>
                            <li><a href="{{ route('admin.reservations.index', ['status' => 'late']) }}"
                                    @if (request()->get('status') == 'late') class="active" @endif>Late</a></li>
                            <li><a href="{{ route('admin.reservations.index', ['status' => 'cancel']) }}"
                                    @if (request()->get('status') == 'cancel') class="active" @endif>Cancel</a></li>
                        </ul>
                    </div>

                    {{-- <div class="rental-box-content">
                        <div
                            class="rental-title-listing box-title listing-filter-title-box  d-flex justify-content-between align-items-center">
                            <div class="title-box d-flex align-items-center border-0">
                                <div class="listing-heading-filter">
                                    <h1>Orders</h1>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <div class="table-div">
                        <table class="table-responsive table  tm_table" width="100%">
                            <thead>
                                <tr>
                                    <th>BOOKING ID</th>
                                    <th>CAR NAME</th>
                                    <th>Owner Name</th>
                                    <th>Driver Name</th>
                                    <th>Days Of Driving</th>
                                    <th>Pick Up Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $each)
                                    <div class="offcanvas offcanvas-end" tabindex="-1"
                                        id="offcanvasRight_{{ $each->id }}" aria-labelledby="offcanvasRightLabel_15">
                                        <!-- CANVAS CUSTOM HEADER -->

                                        <div class="canvas-rental-title listing-canvas">
                                            <img class="offcanvas-title" id="offcanvasRightLabel_15 canvas-img"
                                                src="{{ $each->listing->getImage() ?? '' }}">
                                            <button type="button" class="btn-close close-btn" data-bs-dismiss="offcanvas"
                                                aria-label="Close"></button>
                                        </div>
                                        <!-- CANVASS CUSTOM HEADER -->
                                        <!-- CANVAS BODY  -->
                                        <div class="offcanvas-body offbody" id="offbody">
                                            <div class="canvas-content detail-listing">
                                                <div class="listing-canvas-detail">
                                                    <h1>
                                                        {{ $each->listing->getFullName() }}
                                                    </h1>
                                                    <h2>
                                                        {{ $each->listing->vin }}
                                                    </h2>
                                                </div>

                                            </div>

                                            <div class="canvas-content">
                                                <div class="expires">
                                                    <h4>
                                                        Pickup
                                                    </h4>
                                                    <span>
                                                        {{ $each->getStartDate() }}
                                                        <strong>
                                                            {{ $each->getStartDate('h:i A') }}
                                                        </strong>
                                                    </span>
                                                </div>
                                                <div class="expires">
                                                    <h4>
                                                        Payment cycle
                                                    </h4>
                                                    <span>
                                                        {{ $each->get_days() }} Days
                                                    </span>
                                                </div>

                                                @if (
                                                    \Carbon\Carbon::now()->gte(\Carbon\Carbon::parse($each->start_date)) &&
                                                        $each->payment_status == 'completed' &&
                                                        $each->handover != 'checkedin')
                                                    <div class="expires">
                                                        <h4>
                                                            Car status
                                                        </h4>
                                                        <span>
                                                            @if ($each->handover == 'pending' || $each->handover == 'reserve')
                                                                <a href="{{ route('admin.order.handover', ['id' => $each->id, 'status' => 'checkedout']) }}"
                                                                    style="color: white; text-decoration: none;"><button
                                                                        type="button" class="start">Checked
                                                                        out</button></a>
                                                            @endif
                                                            @if ($each->handover == 'checkedout')
                                                                <a href="{{ route('admin.order.handover', ['id' => $each->id, 'status' => 'checkedin']) }}"
                                                                    style="color: white; text-decoration: none;"><button
                                                                        type="button" class="start">Checked
                                                                        In</button></a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>

                                            @if ($each->getPaymentReceipt())
                                                <div class="p-3">
                                                    <a href="{{ asset($each->getPaymentReceipt()) }}"
                                                        class="btn btn-primary w-100" target="_blank">Bank Receipt</a>
                                                    @if ($each->payment_status == 'submitted')
                                                        <div class="d-flex align-items-center justify-content-between my-2"
                                                            style="padding-left: 28px; padding-right: 29px;">
                                                            <button class="exit"><a
                                                                    href="{{ route('admin.order-payment', ['id' => $each->id, 'status' => 'rejected']) }}"
                                                                    style="text-decoration: none;">Reject</a></button>
                                                            <a href="{{ route('admin.order-payment', ['id' => $each->id, 'status' => 'completed']) }}"
                                                                style="color: white; text-decoration: none;"><button
                                                                    type="submit" class="start">Accept</button></a>
                                                        </div>
                                                    @else
                                                        @if ($each->payment_status == 'submitted')
                                                            Pending
                                                        @else
                                                            Pending
                                                        @endif
                                                    @endif
                                                </div>
                                            @endif


                                        </div>
                                        <div class="offcanvas-body offbody2 d-none" id="offbody2">

                                            <div class="canvas-content detail-listing">
                                                <div class="listing-canvas-detail">
                                                    <h1>
                                                        Hyundai IS
                                                    </h1>
                                                    <h2>
                                                        P9SJFJK5YMUA6B8ST
                                                    </h2>
                                                </div>
                                                <div class="canvas-icon d-flex align-items-center">
                                                    <img src="https://clutch.sn66.me/img/share-icon.png" alt="icons">
                                                    <span>
                                                        Share
                                                    </span>
                                                    <img src="https://clutch.sn66.me/img/edit-icon.png" alt="icons">
                                                    <a href="https://clutch.sn66.me/owner/listing/edit/15">
                                                        <span>Edit</span>
                                                    </a>
                                                    <img src="https://clutch.sn66.me/img/help-icon.png" alt="icons">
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
                                                </div>
                                                <form action="https://clutch.sn66.me/owner/listing/update-status/15"
                                                    method="GET" class="canvas-content listing-values"
                                                    style="border: none;">
                                                </form>
                                                <div class="radio-btn-parent">
                                                    <div class="radio-btn-box">
                                                        <input type="radio" name="status" value="approved"
                                                            checked="">
                                                        <div class="right">
                                                            <h2>Active</h2>
                                                            <p>Make this car active</p>
                                                        </div>
                                                    </div>
                                                    <div class="radio-btn-box">
                                                        <input type="radio" name="status" value="snoozed">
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
                                                    <button type="button" class="back-btn toggle-offbody" id="toggleOFF"
                                                        onclick="backpressed(this)">Back</button>
                                                    <button type="submit" class="continue-btn">Update</button>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <tr data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_103"
                                        aria-controls="offcanvasRight_103" style="cursor: pointer;">
                                        <td>
                                            {{ $each->id }}
                                        </td>
                                        <td>{{ $each->listing->getFullName() }}</td>
                                        <td>{{ $each->listing->user->getFullName() }}</td>
                                        <td>{{ $each->user->getFullName() }}</td>
                                        <td>{{ $each->get_days() }} Days</td>
                                        <td>{{ $each->start_date }}</td>
                                        <td>{{ $each->end_date }}</td>
                                        <td style="display : table-cell"><span class="review">{{ $each->status }}</span>
                                        </td>
                                        <td style="display : table-cell">
                                            @if ($each->payment_status == 'submitted')
                                                Pending
                                            @elseif ($each->payment_status == 'completed')
                                                Completed
                                            @else
                                                Pending
                                            @endif
                                        </td>
                                        <td class="actions_column d-table-cell">
                                            <div style="display: flex; gap: 24px; ">

                                                {{-- <a href="#" class="edit">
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
                                                </a> --}}

                                                <a href="javascript:void(0)" class="view" data-bs-toggle="offcanvas"
                                                    data-bs-target="#offcanvasRight_{{ $each->id }}"
                                                    aria-controls="offcanvasRight">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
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

                                                {{-- <a href="#" class="delete">
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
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
                                                </a> --}}

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach


                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </article>
@endsection
