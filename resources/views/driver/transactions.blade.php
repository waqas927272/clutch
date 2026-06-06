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

        #DataTables_Table_0_wrapper,
        .mobiletable {
            display: none
        }

        .hidden {
            display: none !important;
        }

        .page.transactions>.left>.orders .top_row button {
            border-radius: 10px;
            background: #336AEA;
            color: white !important;
            height: 45px;
            padding: 10px 20px;
            margin-right: 20px;
        }

        .page.transactions>.left>.orders .top_row input {
            padding: 5px 10px;
            height: 45px;
        }
        .page.transactions>.left>.orders .top_row:nth-child(2) .form{
            flex-direction: row !important;
            align-items: flex-start !important;
        }

        @media screen and (max-width : 768px) {
            .page.transactions>.left>.orders {
                border-radius: 0;
                border: 2px solid #B3B6DA;
            }

            .page.transactions>.left>.orders .top_row:nth-child(2) {
                background: #fff !important;
                padding: 10px 30px;
            }

            .page.transactions>.left>.orders .top_row input {
                padding: 5px 10px;
                height: 40px;
                width: 140px;
                border-radius: 0px;
            }

            .page.transactions>.left>.orders .top_row button {
                border-radius: 0px;
                padding: 5px 15px;
                height: 40px;
                margin: 0 0 0 10px;
            }
            .page.reservations>.left>.orders .top_row .tm_tabs,
            .page.reservations>.left>.orders .top_row .tm_tabs{
                margin-bottom: 10px !important;
            }
           
            
            .page.reservations>.left>.orders .top_row .tm_tabs .filter{
                border-radius: 0;
                height: 35px;
                padding: 0px 10px;
                color: #336AEA;
                background: #fff;
                border: 1px solid #336AEA;
            }
        }

        @media screen and (max-width : 670px) {
            .page.transactions>.left>.orders .top_row input {
                width: 40px;
            }
            .page.transactions>.left>.orders .top_row:nth-child(2) .form{
                flex-direction: row !important;
                align-items: flex-start !important;
                width: 100%;
            }
            .page.transactions>.left>.orders .top_row:nth-child(2) .form .from, .page.transactions>.left>.orders .top_row:nth-child(2) .form .to{
                display: flex;
                flex-direction: column !important;
                align-items: flex-start !important;
                width: 48% !important;
                margin-left: 0 !important;
            }
            .page.transactions>.left>.orders .top_row input {
                padding: 5px 10px;
                height: 40px;
                width: 200px !important;
                border-radius: 0px;
            }
            .page.transactions>.left>.orders .top_row button {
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
            .page.transactions>.left>.orders .top_row {
                height: auto !important;
            }
            .page.transactions>.left>.orders .top_row:nth-child(2) {
                height: auto;
                align-items: flex-start;
                justify-content: flex-start;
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
                overflow-x: hidden;
            }

            .page.transactions>.left>.orders .top_row label {
                color: #141F2B;
                font-size: 12px;
                font-weight: 500;
                line-height: 20.051px;
                margin-bottom: 4px;
            }

            .page.transactions>.left>.orders .top_row button {
                font-size: 13px;
            }
        }

        @media screen and (max-height : 768px) {
            .DetailsMb {
                max-height: 77vh !important;
                overflow: scroll !important;
            }
        }

    </style>

    <div class="page reservations transactions dashboard article-container mr-4">
        <div class="left left-top dashboard-left-full">
            <style>
                #DataTables_Table_0_wrapper,
                .mobiletable {
                    display: none
                }

                .hidden {
                    display: none !important;
                }

                .page.transactions>.left>.orders .top_row button{
                    border-radius: 10px;
                    background: #336AEA;
                    color: white !important;
                    height: 45px;
                    padding: 10px 20px;
                    margin-right: 20px;
                }
                .page.transactions>.left>.orders .top_row input {
                    padding: 5px 10px;
                    height: 45px;
                }
                .page.transactions>.left>.orders .top_row:nth-child(2) .form{
                    display: flex !important;
                    align-items: center !important;
                    gap: 10px;
                }
                .page.transactions>.left>.orders .top_row button {
                        margin: 0 0 0 0px;
                    }
                @media screen and (max-width : 768px) {
                    
                    .page.transactions>.left>.orders {
                        border-radius: 0;
                        border: 2px solid #B3B6DA;
                    }
                    .page.transactions>.left>.orders .top_row:nth-child(2) {
                        background: #fff !important;
                        padding: 10px 30px;
                    }
                    .page.transactions>.left>.orders .top_row input {
                        padding: 5px 10px;
                        height: 40px;
                        width: 140px;
                        border-radius: 0px;
                    }
                    .page.transactions>.left>.orders .top_row button {
                        border-radius: 0px;
                        padding: 5px 15px;
                        height: 40px;
                        margin: 0 0 0 0px;
                    }
                    
                    .page.transactions>.left>.orders .top_row:nth-child(2) .form .from,
                    .page.transactions>.left>.orders .top_row:nth-child(2) .form .to{
                        display: flex;
                        justify-content: space-between;
                        align-items: center;

                    }
                }
                @media screen and (max-width : 670px) {
                    .page.transactions>.left>.orders .top_row:nth-child(2) .form{
                        flex-direction: column;
                        align-items: flex-start !important;
                    }
                }

                @media screen and (max-width : 500px) {
                    
                    .page.transactions>.left>.orders .top_row {
                        height: auto !important;
                    }
                    .page.transactions>.left>.orders .top_row button{
                        width: 100%;
                    }
                    .page.transactions>.left>.orders .top_row:nth-child(2) {
                        height: auto;
                        align-items: flex-start;
                        justify-content: flex-start;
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
                    .page.transactions>.left>.orders .top_row label {
                        color: #141F2B;
                        font-size: 12px;
                        font-weight: 500;
                        line-height: 20.051px;
                        margin-bottom: 4px;
                    }

                    .page.transactions>.left>.orders .top_row button{
                        font-size: 13px;
                    }
                    .DetailsMb {
                        display: none;
                        /* display: flex; */
                        max-height: 80vh;
                        overflow: scroll;
                        
                    }
                    .DetailsMb.active {
                        display : flex;
                    }
                }

                @media screen and (max-height : 768px) {
                    .DetailsMb {
                        max-height: 77vh !important;
                        overflow: scroll !important;
                    }
                }
            
            </style>

            <div class="orders" id="top-order">
                <div class="top_row top-row-order">
                    <div class="title">
                        Transactions
                    </div>
                    <div class="tm_tabs">
                        <a href="{{ route('driver.transaction.index') }}"
                            class="filter @if (request()->is('driver/transactions')) active @endif">Order Transaction</a>
                        <a href="{{ route('driver.transaction.profile') }}"
                            class="filter @if (request()->is('driver/transactions/profile')) active @endif" data="active">Profile Transaction</a>
                    </div>
                </div>



                <div class="top_row">

                    <form class="form" action="{{ route('driver.transaction.index') }}" method="POST">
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

                <table class="mobiletable main_table orders_table  tm_datatable">
                    <?php
                    $index = 0;
                    ?>
                    <thead class="tableHead">
                        <th>Owner NAME</th>
                        <th>Amount</th>
                    </thead>
                    <tbody class="tableBody">
                        @foreach ($transactions as $t)
                            @php
                                $index += 1;
                                $amount = $t->amount;
                                $p = $amount >= 0;
                                $c = $p ? 'green' : 'red';
                                $owner_name = $t->order->listing->user ?? '';
                                $car_name = $t->order->listing ?? '';
                                $bank_name = $t->bank_detail ?? '';
                            @endphp
                            <tr class="row">
                                <td>{{ $owner_name->getFullName() }}</td>
                                <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                    ₦ {{ number_format(abs($amount)) }}
                                    <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb" alt="">
                                </td>
                                <div class="DetailsMb DetailsMb{{ $index }}">
                                    <div class="top">
                                        <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                            alt="" onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                        <h2>Transaction Details</h2>
                                    </div>
                                    <img src="{{ asset(getReceipt($t->order_id)) }}" width="100%"
                                                    alt="" class="driver_liscence">
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Date</h2>
                                        </div>
                                        <div class=" face_row right">
                                            <p> {{ $t->getDate('F d, Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2> Owner Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $owner_name->getFullName() }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Car Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $car_name->getFullName() }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Bank Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $bank_name->bank_name ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Account Name</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $bank_name->account_name ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Account Number</h2>
                                        </div>
                                        <div class="right">
                                            <p> {{ $bank_name->account_number ?? '' }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Amount</h2>
                                        </div>
                                        <div class="right">
                                            <p> ₦ &nbsp;{{ number_format(abs($amount)) }}</p>
                                        </div>
                                    </div>
                                    <div class="InnerRow">
                                        <div class="left">
                                            <h2>Status</h2>
                                        </div>
                                        <div class="right">
                                            <p>  {{ $t->transactionStatus() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <table class="orders_table main_table tm_table tm_datatable" id="tm_datatable">
                    <thead class="table_head">
                        <th>Date</th>
                        <th>Owner Name</th>
                        <th>Car Name</th>
                        <th>Bank Name</th>
                        <th>Account Name</th>
                        <th>Account Number</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $t)
                            @php
                                $amount = $t->amount;
                                $p = $amount >= 0;
                                $c = $p ? 'green' : 'red';
                                $owner_name = $t->order->listing->user ?? '';
                                $car_name = $t->order->listing ?? '';
                                $bank_name = $t->bank_detail ?? '';
                            @endphp
                            <tr class="" id="table-row">

                                {{-- Receipt Modal Start --}}
                                <div class="modal fade" id="receiptModal_{{ $t->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h3 class="modal-title" id="exampleModalLabel">
                                                    {{ $t->transactionStatus() }}</h3>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <img src="{{ asset(getReceipt($t->order_id)) }}" width="100%"
                                                    alt="" class="driver_liscence">
                                                <div class="text" style="margin-top: 15px;">
                                                    <span>Status: </span>
                                                    {{ $t->transactionStatus() }}
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Receipt Modal End --}}

                                <td>{{ $t->getDate('F d, Y') }}</td>
                                <td>{{ $owner_name->getFullName() }}</td>
                                <td>{{ $car_name->getFullName() }}</td>
                                <td>{{ $bank_name->bank_name ?? '' }}</td>
                                <td>{{ $bank_name->account_name ?? '' }}</td>
                                <td>{{ $bank_name->account_number ?? '' }}</td>
                                <td data-col_val="{{ $amount }}" class="{{ $c }} face_row">
                                    ₦ &nbsp;{{ number_format(abs($amount)) }}</td>
                                <td class="actions_column d-flex justify-center">

                                    <a href="javascript:void(0)" class="view" data-toggle="modal"
                                        data-target="#receiptModal_{{ $t->id }}">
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

                                </td>
                            </tr>
                        @endforeach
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
