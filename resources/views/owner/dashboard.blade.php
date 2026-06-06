@extends('layouts.owner')

@section('content')
    <style>
        .mobiletable {
            display: none
        }

        .DetailsMb {
            display: none;
        }

        .mobileContainer {
            display: none;
        }

        @media screen and (min-width : 450px) {
            .rental-title h1 {
                padding-left: 25px;
            }

        }

        @media screen and (max-width : 500px) {
            .mobileContainer {
                display: block;
            }

            #DataTables_Table_1_wrapper>table.dataTable.no-footer {
                display: block !important;
            }

            .pcContainer {
                display: none;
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

            .mobiletable .tableHead {
                margin: 0 !important
            }

            .DetailsMb .left {
                padding-left: 10px;
                padding-right: 0;
            }

            table.dataTable.no-footer {
                width: auto !important;
            }
        }

        @media screen and (max-width : 414px) {
            .mobiletable .tableHead th:nth-child(1) {
                width: max-content !important;
                min-width: max-content !important;
                margin-right: 10px;
            }

            .mobiletable .tableBody td:nth-child(2) {
                gap: 10px;
            }

            .mobiletable .tableBody td:nth-child(1) {
                padding-left: 15px
            }
        }
    </style>
    <article>
        <div class="container-fluid pcContainer">
            <div class="row">
                <div class="col-md-8 retal-responsive">
                    <div class="rentals-main" style="height: calc(100% - 32px);">
                        <div class="rental-title">
                            <h1>Rentals</h1>
                            <a href="{{ route('owner.order.index') }}">View more</a>
                        </div>
                        <div class="boxes">
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Today’s
                                    </h1>
                                    <h2>
                                        {{ $today_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past 7 Days
                                    </h1>
                                    <h2>
                                        {{ $week_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past 30 Days
                                    </h1>
                                    <h2>
                                        {{ $month_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past Year
                                    </h1>
                                    <h2>
                                        {{ $year_orders_count }}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-4 rental-view">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>Action Needed</h1>
                            <a href="{{route('owner.order.index')}}">View more</a>
                        </div>
                        <div class="boxes boxes-view">
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Rental Requests
                                    </h1>
                                    <h2>
                                        {{$requested_orders_count}}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Late Rentals
                                    </h1>
                                    <h2>
                                        {{$expired_orders_count}}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- PIE CHART SECTION -->
                <div class="col-md-4 rental-view">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>Rental Status</h1>
                            <a href="{{ route('owner.order.index') }}">View more</a>
                        </div>
                        <div class="asignees-status mt-3">
                            <a href="{{ route('owner.order.index') }}">
                                <h1>
                                    Requested <strong>{{ $requested_orders_count }}</strong>
                                </h1>
                            </a>
                            <h1>
                                Accepted <strong>{{ $accepted_orders_count }}</strong>
                            </h1>
                            <h1>
                                Rejected <strong>{{ $rejected_orders_count }}</strong>
                            </h1>
                        </div>
                        <div class="asignees-status">
                            <h1>
                                Active <strong>{{ $active_orders_count }}</strong>
                            </h1>
                            <h1>
                                Lates <strong>{{ $late_orders_count }}</strong>
                            </h1>
                        </div>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 retal-responsive">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>Listings</h1>
                            <a href="{{ route('owner.listing.index') }}">See All Listings</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table tm_table" cellspacing="0" cellpadding="0" width="100%">
                                <thead>

                                    <tr>
                                        <th>S.No</th>
                                        <th>Year, Make, Model</th>
                                        <th>Reg No</th>
                                        <th>DAILY</th>
                                        <th>UPDATED</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                @foreach ($listings as $key => $l)
                                    <tr>
                                        <td class="">{{ $key + 1 }}</td>
                                        <td class="focused face_row">{{ $l->getFullName() }}</td>
                                        <td>{{ $l->vin }}</td>
                                        <td>{{ $l->getPrice() }}</td>
                                        <td>{{ $l->getStartDate() }}</td>
                                        <td>
                                            @php
                                                $pending = $l->orders->contains('status', 'pending');
                                                $approved = $l->orders->contains('status', 'approved');
                                                $completed = $l->orders->contains('status', 'completed');
                                                $rejected = $l->orders->contains('status', 'rejected');
                                                $handoverCheckedOut =
                                                    $approved &&
                                                    $l->orders->contains('payment_status', 'completed') &&
                                                    $l->orders->contains('handover', 'checkedout');

                                            @endphp

                                            @if ($handoverCheckedOut)
                                                Active
                                            @elseif ($approved || $completed)
                                                Accepted
                                            @elseif ($rejected)
                                                Rejected
                                            @elseif ($pending)
                                                Requested
                                            @else
                                                Approved
                                            @endif
                                        </td>


                                    </tr>
                                @endforeach
                            </table>
                            {{ $listings->appends(request()->input())->links() }}
                        </div>
                    </div>
                    <!-- PIE CHART SECTION END -->
                </div>
                <!-- ACHIVEMENT SECTION -->
                <div class="col-md-4 rental-view">

                    {{-- <div class="col-md-4 rental-view">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>{{$requested_orders_count}} Listings Need Updates</h1>
                        </div>
                        <div class="box-text-scheduled">
                            <h1>
                                {{$active_orders_count}} pickups scheduled yet.
                            </h1>
                        </div>
                    </div>
                </div> --}}
                    <div class="bottom-rental-view">

                        <div class="rental-view">
                            <div class="rentals-main">
                                <div class="rental-title">
                                    <h1>{{ $today_orders_count }} Pickups Today</h1>
                                    @if ($today_orders_count > 0)
                                        <a href="{{ route('owner.order.export', 'today') }}" target="_blank">Download</a>
                                    @endif
                                </div>
                                <div class="box-text-scheduled">
                                    <h1>
                                        {{ $today_orders_count ?: '0' }} pickups scheduled.
                                    </h1>
                                </div>
                            </div>
                        </div>
                        <div class="rental-view">
                            <div class="rentals-main">
                                <div class="rental-title">
                                    <h1>{{ $tomorrow_orders_count }} Pickups Tomorrow</h1>
                                    @if ($tomorrow_orders_count > 0)
                                        <!-- <a href="{{ route('owner.order.export', 'tomorrow') }}" target="_blank">Download</a> -->
                                    @endif
                                </div>
                                <div class="box-text-scheduled">
                                    <h1>
                                        {{ $tomorrow_orders_count ?: '0' }} pickups scheduled.
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ACHIVEMENT SECTION END -->
            </div>
        </div>
        <div class="container-fluid mobileContainer">
            <div class="row">
                <!-- PIE CHART SECTION -->
                <div class="col-md-4 rental-view">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>Rental Status</h1>
                            <a href="{{ route('owner.order.index') }}">View more</a>
                        </div>
                        <div class="asignees-status mt-3">
                            <a href="{{ route('owner.order.index') }}" style="width: 100%">
                            <h1>
                                    Requested <strong>{{ $requested_orders_count }}</strong>
                                </h1>
                            </a>
                            <h1>
                                Accepted <strong>{{ $accepted_orders_count }}</strong>
                            </h1>
                            <h1>
                                Rejected <strong>{{ $rejected_orders_count }}</strong>
                            </h1>
                        </div>
                        <div class="asignees-status">
                            <h1>
                                Active <strong>{{ $active_orders_count }}</strong>
                            </h1>
                            <h1>
                                Lates <strong>{{ $late_orders_count }}</strong>
                            </h1>
                        </div>

                    </div>
                </div>
                <div class="col-md-8 retal-responsive">
                    <div class="rentals-main" style="height: calc(100% - 32px);">
                        <div class="rental-title">
                            <h1>Rentals</h1>
                            <a href="{{ route('owner.order.index') }}">View more</a>
                        </div>
                        <div class="boxes">
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Today’s
                                    </h1>
                                    <h2>
                                        {{ $today_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past 7 Days
                                    </h1>
                                    <h2>
                                        {{ $week_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past 30 Days
                                    </h1>
                                    <h2>
                                        {{ $month_orders_count }}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Past Year
                                    </h1>
                                    <h2>
                                        {{ $year_orders_count }}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-md-4 rental-view">
                    <div class="rentals-main">
                        <div class="rental-title">
                            <h1>Action Needed</h1>
                            <a href="{{route('owner.order.index')}}">View more</a>
                        </div>
                        <div class="boxes boxes-view">
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Rental Requests
                                    </h1>
                                    <h2>
                                        {{$requested_orders_count}}
                                    </h2>
                                </div>
                            </div>
                            <div class="box-1">
                                <div class="box-text">
                                    <h1>
                                        Late Rentals
                                    </h1>
                                    <h2>
                                        {{$expired_orders_count}}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}


            </div>
            <div class="row">
                <div class="col-md-4 rental-view">

                    {{-- <div class="col-md-4 rental-view">
                        <div class="rentals-main ">
                            <div class="rental-title">
                                <h1>{{$requested_orders_count}} Listings Need Updates</h1>
                            </div>
                            <div class="box-text-scheduled">
                                <h1>
                                    {{$active_orders_count}} pickups scheduled yet.
                                </h1>
                            </div>
                        </div>
                    </div> --}}
                    <div class="bottom-rental-view">

                        <div class="rental-view">
                            <div class="rentals-main">
                                <div class="rental-title">
                                    <h1>Pickups</h1>
                                    @if ($today_orders_count > 0)
                                        <a href="{{ route('owner.order.export', 'today') }}" target="_blank">Download</a>
                                    @endif
                                </div>
                                <div class="box-text-scheduled asignees-status ">
                                    <h1>
                                        Todays Pickups <strong>{{ $today_orders_count }}</strong>
                                    </h1>
                                    <h1>
                                        Tomorrow Pickups <strong>{{ $tomorrow_orders_count }}</strong>
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 retal-responsive">
                    <div class="rentals-main">
                        <div class="rental-title ">
                            <h1>Listings</h1>
                            <a href="{{ route('owner.listing.index') }}">See All Listings</a>
                        </div>
                        <div class="table-responsive">
                            <table class="mobiletable orders_table tm_datatable">
                                <?php
                                $index = 0;
                                ?>
                                <thead class="tableHead">
                                    <th>Year, Make, Model</th>
                                    <th>Status</th>
                                </thead>
                                <tbody class="tableBody">

                                    @foreach ($orders as $o)
                                        @php
                                            $index += 1;
                                            $c = $o->status;
                                            $days = $o->get_days();
                                            $listing = $o->listing;
                                        @endphp
                                        <tr class="row">
                                            <td>{{ $listing->getFullName() }}</td>
                                            <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                                <div class="pills">
                                                    <span
                                                        class="status{{ $c == 'pending' ? '-pending' : '' }}">{{ ucfirst($c) }}</span>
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

                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>S.No</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $o->id }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Year, Make, Model</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $listing->getFullName() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>VIN</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $listing->vin }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Daily</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ $o->getPriceRental() }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>Updated</h2>
                                                    </div>
                                                    <div class="right">
                                                        <p>{{ date('F d, Y', strtotime($o->updated_at)) }}</p>
                                                    </div>
                                                </div>
                                                <div class="InnerRow">
                                                    <div class="left">
                                                        <h2>status</h2>
                                                    </div>
                                                    <div class="right">
                                                        <div class="pills">
                                                            <span
                                                                class="status{{ $c == 'pending' ? '-pending' : '' }}">{{ ucfirst($c) }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                            <table class="table tm_table " cellspacing="0" cellpadding="0" width="100%">
                                <thead>

                                    <tr>
                                        <th>S.No</th>
                                        <th class="face_row">Year, Make, Model</th>
                                        <th>VIN</th>
                                        <th>Daily</th>
                                        <th>Updated</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                @foreach ($orders as $o)
                                    @php
                                        $c = $o->status;
                                        $days = $o->get_days();
                                        $listing = $o->listing;
                                    @endphp
                                    <tr>
                                        <td class="">{{ $o->id }}</td>
                                        <td class="focused face_row">{{ $listing->getFullName() }}</td>
                                        <td>{{ $listing->vin }}</td>
                                        <td>{{ $o->getPrice() }}</td>
                                        <td>{{ date('F d, Y', strtotime($o->updated_at)) }}</td>
                                        <td><span
                                                class="status status{{ $c == 'pending' ? '-pending' : '' }}">{{ ucfirst($c) }}</span>
                                        </td>

                                    </tr>
                                @endforeach

                            </table>
                        </div>
                    </div>
                    <!-- PIE CHART SECTION END -->
                </div>
                <!-- ACHIVEMENT SECTION -->

                <!-- ACHIVEMENT SECTION END -->
            </div>


    </article>
    <script>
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
    </script>
@endsection
