@extends('layouts.driver')

@section('content')
    <style>
        .mobiletable {
            display: none
        }

        .DetailsMb {
            display: none;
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

        #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
        }

        .hidden {
            display: none !important;
        }

        @media screen and (max-width : 500px) {
            .DetailsMb.active {
                display: flex
            }

            .DetailsMb .right a .pill {
                width: 118px !important;
                margin-left: 0;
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
                height: auto !important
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

            @media screen and (max-height : 768px) {
                .DetailsMb {
                    max-height: 65vh;
                    overflow: scroll;
                }
            }

            .page.reservations>.left>.orders {
                border: 2px solid #B3B6DA;
            }
        }
    </style>

    <div class="page reservations dashboard article-container mr-4">
        <div class="left left-top dashboard-left-full">

            <div class="orders">
                <div class="top_row top-row-order">
                    <div class="title">
                        Orders
                    </div>
                    <div class="tm_tabs">
                        <a href="{{ route('driver.order.index') }}"
                            class="filter @if (request()->is('driver/orders')) active @endif">All</a>
                        <a href="{{ route('driver.order.approved') }}"
                            class="filter @if (request()->is('driver/orders/approved')) active @endif" data="active">Approved</a>
                        <a href="{{ route('driver.order.active') }}"
                            class="filter @if (request()->is('driver/orders/active')) active @endif" data="active">Active</a>
                        <a href="{{ route('driver.order.completed') }}"
                            class="filter @if (request()->is('driver/orders/completed')) active @endif" data="completed">Completed</a>

                        <a href="{{ route('driver.order.cancel') }}"
                            class="filter @if (request()->is('driver/orders/cancel')) active @endif" data="completed">Cancel</a>
                    </div>
                </div>
                <table class="mobiletable main_table orders_table  tm_datatable">
                    <?php
                    $index = 0;
                    ?>
                    <thead class="tableHead">
                        <th>Car NAME</th>
                        <th>AMount</th>
                    </thead>
                    <tbody class="tableBody">
                        @foreach ($orders as $o)
                            @php
                                $c = $o->status;
                                $p = $o->payment_status;
                                $days = $o->get_days();
                                $listing = $o->listing;
                                $index += 1;

                            @endphp
                            <tr class="row {{ $o->status == 'completed' ? 'completed' : 'active' }}">
                                <td>{{ $listing->getFullName() }}</td>
                                <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                    <div class="pills">
                                        <div
                                            class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                            </svg>
                                            {{ ucfirst($c) }}
                                        </div>

                                        @if ($p == 'pending' && $c == 'approved')
                                            <a href="{{ route('driver.order.pay', ['id' => $o->id]) }}">
                                                <div
                                                    class="pill ml-2 @if ($p == 'approved') blue_pill @elseif($p == 'completed') green_pill @else yellow_pill @endif">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    Pay now
                                                </div>
                                            </a>
                                        @endif

                                        @if (
                                            $o->status == 'approved' &&
                                                $o->payment_status == 'completed' &&
                                                !$o->extend_order_id &&
                                                $o->end_date &&
                                                \Carbon\Carbon::now()->addDays(1)->gte(\Carbon\Carbon::parse($o->end_date)))
                                            <a
                                                href="{{ route('driver.book.get', ['slug' => $listing->getSlug(), 'id' => $o->listing_id, 'extend_order_id' => $o->id, 'end_date' => $o->end_date]) }}">
                                                <div class="pill ml-2 blue_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    Extend
                                                </div>
                                            </a>
                                        @endif

                                        @if ($o->status == 'approved' && $o->payment_status == 'completed')
                                            <a href="#" data-toggle="modal" data-target="#refundModal"
                                                onclick="getOrderId({{ $o->id }}, {{ $listing->user->id }})">
                                                <div class="pill ml-2 blue_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    Refund
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                    <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb" alt="">
                                </td>
                                <div class="DetailsMb DetailsMb{{ $index }}">
                                    <div class="top">
                                        <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                            alt="" onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                        <h2>Orders</h2>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Car Name</h2>
                                        </div>
                                        <div class=" right">
                                            <p> {{ $listing->getFullName() }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Owner Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $listing->user->getFullName() }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Days of Driving</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $days }} Days</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Pickup Date</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ date('F d, Y', strtotime($o->start_date)) }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Return Date</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ date('F d, Y', strtotime($o->end_date)) }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow status_column {{ $c }}"
                                        data-col_val="{{ $c }}">
                                        <div class="left">
                                            <h2>Status </h2>
                                        </div>
                                        <div class="right">
                                            <div
                                                class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                {{ ucfirst($c) }}
                                            </div>

                                            @if ($c == 'pending')
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#cancelModal" onclick="getOrder('{{ $o->id }}')">
                                                    <div
                                                        class="pill ml-2 @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        Cancel
                                                    </div>
                                                </a>
                                            @endif


                                            @if ($p == 'pending' && $c == 'approved')
                                                <a href="{{ route('driver.order.pay', ['id' => $o->id]) }}">
                                                    <div
                                                        class="pill ml-2 @if ($p == 'approved') blue_pill @elseif($p == 'completed') green_pill @else yellow_pill @endif">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        Pay now
                                                    </div>
                                                </a>
                                            @endif

                                            @if (
                                                $o->status == 'approved' &&
                                                    $o->payment_status == 'completed' &&
                                                    !$o->extend_order_id &&
                                                    $o->end_date &&
                                                    \Carbon\Carbon::now()->addDays(1)->gte(\Carbon\Carbon::parse($o->end_date)))
                                                <a
                                                    href="{{ route('driver.book.get', ['slug' => $listing->getSlug(), 'id' => $o->listing_id, 'extend_order_id' => $o->id, 'end_date' => $o->end_date]) }}">
                                                    <div class="pill ml-2 blue_pill">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        Extend
                                                    </div>
                                                </a>
                                            @endif

                                            @if ($o->status == 'approved' && $o->payment_status == 'completed')
                                                <a href="#" data-toggle="modal" data-target="#refundModal"
                                                    onclick="getOrderId({{ $o->id }}, {{ $listing->user->id }})">
                                                    <div class="pill ml-2 blue_pill">
                                                        <svg width="8" height="8" viewBox="0 0 8 8"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        Refund
                                                    </div>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <table class="orders_table main_table tm_table tm_datatable" id="tm_datatable">
                    <thead class="table_head">
                        <tr class="thead-tr">
                            <th>Car Name</th>
                            <th>Owner Name</th>
                            <th>Payment Cycle</th>
                            <th>Pickup Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $o)
                            @php
                                $c = $o->status;
                                $p = $o->payment_status;
                                $days = $o->get_days();
                                $listing = $o->listing;
                            @endphp
                            <tr class="{{ $o->status == 'completed' ? 'completed' : 'active' }}">
                                <td class="face_row">{{ $listing->getFullName() }}</td>
                                <td><a
                                        href="{{ route('driver.owner.profile', $listing->user->id) }}">{{ $listing->user->getFullName() }}</a>
                                </td>
                                <td data-col_val="{{ $days }}">{{ $days }} Days</td>
                                <td>{{ date('F d, Y', strtotime($o->start_date)) }}</td>
                                <td>{{ date('F d, Y', strtotime($o->end_date)) }} </td>
                                <td class="status_column {{ $c }}" data-col_val="{{ $c }}">
                                    <div
                                        class="pill @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else yellow_pill @endif">
                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                        </svg>
                                        {{ ucfirst($c) }}
                                    </div>

                                    @if ($c == 'pending')
                                        <a href="javascript:void(0)" data-toggle="modal" data-target="#cancelModal"
                                            onclick="getOrder('{{ $o->id }}')">
                                            <div
                                                class="pill ml-2 @if ($c == 'approved') blue_pill @elseif($c == 'completed') green_pill @else red_pill @endif">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                Cancel
                                            </div>
                                        </a>
                                    @endif


                                    @if ($p == 'pending' && $c == 'approved')
                                        <a href="{{ route('driver.order.pay', ['id' => $o->id]) }}">
                                            <div
                                                class="pill ml-2 @if ($p == 'approved') blue_pill @elseif($p == 'completed') green_pill @else yellow_pill @endif">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                Pay now
                                            </div>
                                        </a>
                                    @endif

                                    @if (
                                        $o->status == 'approved' &&
                                            $o->payment_status == 'completed' &&
                                            !$o->extend_order_id &&
                                            $o->end_date &&
                                            \Carbon\Carbon::now()->addDays(1)->gte(\Carbon\Carbon::parse($o->end_date)))
                                        <a
                                            href="{{ route('driver.book.get', ['slug' => $listing->getSlug(), 'id' => $o->listing_id, 'extend_order_id' => $o->id, 'end_date' => $o->end_date]) }}">
                                            <div class="pill ml-2 blue_pill">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                Extend
                                            </div>
                                        </a>
                                    @endif

                                    @if ($o->status == 'approved' && $o->payment_status == 'completed')
                                        <a href="#" data-toggle="modal" data-target="#refundModal"
                                            onclick="getOrderId({{ $o->id }}, {{ $listing->user->id }})">
                                            <div class="pill ml-2 blue_pill">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                </svg>
                                                Refund
                                            </div>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>


            </div>

        </div>
    </div>


    {{-- Refund Modal --}}
    <div class="modal fade" id="refundModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLabel">Refund</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('driver.order.refund') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="order_id" id="order_id">
                    <input type="hidden" name="owner_id" id="owner_id">

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="exampleInputEmail1">Image</label>
                            <input type="file" name="refund" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Comment</label>
                            <textarea name="description" cols="30" rows="3" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                        <div class="submit_row">
                            <button type="submit" class="btn_refund">Refund</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cancel Modal -->
    <div class="modal" id="cancelModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 style="font-weight: 600;" class="modal-title" id="exampleModalLabel">Cancel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('driver.cancel.status') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="id">
                    <div class="modal-body text-center">
                        <h2 style="font-size: 17px; font-weight: bold;">Are you sure you want to Cancel ?</h2>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn_refund">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        function getOrderId(order_id, owner_id) {
            document.getElementById('order_id').value = order_id;
            document.getElementById('owner_id').value = owner_id;
        }

        function getOrder(id) {
            document.getElementById('id').value = id;
        }
    </script>
@endsection
