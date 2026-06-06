@extends('layouts.driver')

@section('content')
    <div class="page transactions dashboard article-container mr-4 refunds">
        <div class="left left-top dashboard-left-full">
            <style>
                .hidden {
                    display: none !important;
                }

                .DetailsMb {
                    display: none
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

                @media screen and (max-width : 1169px) {
                    .page.transactions>.left>.orders table td.actions_column a {
                        margin-left: 0;
                    }
                }

                #DataTables_Table_0_wrapper,
                .mobiletable {
                    display: none
                }

                .hidden {
                    display: none !important;
                }

                @media screen and (max-width : 768px) {
                    .page.transactions>.left>.orders {
                        border-radius: 0;
                        border: 2px solid #B3B6DA;
                    }

                    .chat-with-us {
                        position: absolute;
                        width: auto;
                        right: 10px;
                        float: right;
                    }
                }

                @media screen and (max-width : 500px) {

                    #tm_datatable_wrapper,
                    .orders_table {
                        display: none
                    }

                    .DetailsMb.active {
                        display: flex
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

                    @media screen and (max-height : 768px) {
                        .DetailsMb {
                            max-height: 77vh !important;
                            overflow: scroll !important;
                        }
                    }
                }
            </style>
            <div class="orders" id="top-order">
                <div class="top_row">

                    <div class="title">
                        Refund
                    </div>
                </div>

                <div class="top_row">

                    <form action="{{ route('driver.refund.request') }}" method="POST">
                        @csrf
                        <label for="">Owner Name</label>
                        <input type="text" name="name" placeholder="Search by name..." value="{{ request('name') }}">
                        <button type="submit" class="search_button">Search</button>
                    </form>

                </div>

                <table class="mobiletable main_table orders_table  tm_datatable">
                    <?php
                    $index = 0;
                    ?>
                    <thead class="tableHead">
                        <th>ORDER NO</th>
                        <th>Status</th>
                    </thead>
                    <tbody class="tableBody">
                        @if (count($refunds) > 0)
                            @foreach ($refunds as $key => $refund)
                                @php
                                    $index += 1;

                                @endphp
                                <tr class="row ">
                                    <td>{{ $refund->order_id ?? '' }}</td>
                                    <td onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                        <div class="pills">
                                            @if ($refund->refundStatus() == 'Pending')
                                                <div class="pill yellow_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ $refund->refundStatus() }}
                                                </div>
                                            @endif
                                            @if ($refund->refundStatus() == 'Refunded')
                                                <div class="pill green_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ $refund->refundStatus() }}
                                                </div>
                                            @endif
                                        </div>
                                        <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb"
                                            alt="">
                                    </td>
                                    <div class="DetailsMb DetailsMb{{ $index }}">
                                        <div class="top">

                                            <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                alt=""
                                                onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                            <h2>Refund Details</h2>
                                            <a class="chat-with-us" href="{{ route('driver.chat.group', $refund->id) }}">
                                                <svg width="19" height="19" viewBox="0 0 19 19" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M5.25 6.95H13.75M5.25 10.35H8.65M9.5 18C14.1944 18 18 14.1944 18 9.5C18 4.80558 14.1944 1 9.5 1C4.80558 1 1 4.80558 1 9.5C1 11.7636 1.8848 13.8205 3.3274 15.3438L1.61779 17.2949C1.37707 17.5696 1.57217 18 1.93745 18H9.5Z"
                                                        stroke="white" stroke-width="1.3" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>#ID</h2>
                                            </div>
                                            <div class=" right">
                                                <p>{{ $key + 1 }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Order NO</h2>
                                            </div>
                                            <div class="right">
                                                <p> {{ $refund->order_id ?? '' }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>User</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $refund->user->firstname ?? '' }}
                                                    {{ $refund->user->lastname ?? '' }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2> Image</h2>
                                            </div>
                                            <div class="right">
                                                <img src="{{ $refund->refundImage() }}" alt="" width="50px;">
                                            </div>
                                        </div>
                                        <div class="InnerRow ">
                                            <div class="left">
                                                <h2>Status </h2>
                                            </div>
                                            <div class="right">
                                                @if ($refund->refundStatus() == 'Pending')
                                                    <div class="pill yellow_pill">
                                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        {{ $refund->refundStatus() }}
                                                    </div>
                                                @endif
                                                @if ($refund->refundStatus() == 'Refunded')
                                                    <div class="pill green_pill">
                                                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                        </svg>
                                                        {{ $refund->refundStatus() }}
                                                    </div>
                                                @endif

                                            </div>
                                        </div>

                                    </div>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>
                </table>
                <table class="orders_table main_table tm_table tm_datatable" id="tm_datatable">
                    <thead class="table_head">
                        <tr>
                            <th>#ID</th>
                            <th>Order NO</th>
                            <th>Car Owner</th>
                            <th>Amount</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($refunds) > 0)
                            @foreach ($refunds as $key => $refund)
                                @php
                                    $owner_name = $refund->owner ?? '';
                                @endphp

                                <tr>

                                    {{-- Refund Modal --}}
                                    <div class="modal fade" id="refundModal_{{ $refund->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h3 class="modal-title" id="exampleModalLabel">
                                                        {{ $refund->refundStatus() }}</h3>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <img src="{{ $refund->refundImage() }}" width="100%"
                                                        alt="" class="driver_liscence">
                                                    <div class="text" style="margin-top: 15px;">
                                                        <span>Status: </span>
                                                        {{ $refund->refundStatus() }}
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn_close"
                                                        data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Rfund Modal End --}}

                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $refund->order_id ?? '' }}</td>
                                    <td>{{ $owner_name->getFullName() }}
                                    <td>{{ $refund->transprice->amount ?? '' }}</td>
                                    </td>
                                    <td><img src="{{ $refund->refundImage() }}" alt="" width="50px;">
                                    </td>
                                    <td class="status_column" style="display : table-cell">
                                        <div class="pills">
                                            @if ($refund->refundStatus() == 'Pending')
                                                <div class="pill yellow_pill" style="width: 119px; margin: auto;">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ $refund->refundStatus() }}
                                                </div>
                                            @endif
                                            @if ($refund->refundStatus() == 'Refunded')
                                                <div class="pill green_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ $refund->refundStatus() }}
                                                </div>
                                            @endif
                                            @if ($refund->refundStatus() == 'Rejected')
                                                <div class="pill red_pill">
                                                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="4" cy="4" r="4" fill="#22C55E" />
                                                    </svg>
                                                    {{ $refund->refundStatus() }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="actions_column d-flex justify-center">

                                        <a href="javascript:void(0)" class="view" data-toggle="modal"
                                            data-target="#refundModal_{{ $refund->id }}">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_791_6396)">
                                                    <path
                                                        d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z"
                                                        stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z"
                                                        stroke="#667085" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_791_6396">
                                                        <rect width="20" height="20" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                        </a>

                                        <a href="{{ route('driver.chat.group', $refund->id) }}" class="chat ml-3">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                    fill="#667085" stroke="#667085" stroke-width="0.5" />
                                            </svg>
                                        </a>


                                    </td>
                                </tr>
                            @endforeach
                        @endif

                    </tbody>

                </table>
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
    </script>
@endsection
