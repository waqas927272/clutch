@extends('layouts.admin')
@section('content')
<style>
    #tm_datatable_filter{
        display: none!important;
    }

    td.status_column .pill, .pill.tm_pill {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px 19px;
        font-size: 12px;
        line-height: 20px;
        border-radius: 40px;
        width: max-content;
        margin:auto;
    }
    td.status_column .pill svg{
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

</style>
<article>
    <div class="container-fluid">
        <div class="row rental-container" style="flex-direction: column; gap: 16px;">
            <div class="request-box">
                <div class="rental-title-listing rental-box-title">
                    <ul>
                        <li>
                            <h1>Orders</h1>
                        </li>
                        <li><a href="rental-request.html" class="active">Requests</a></li>
                        <li><a href="current-requests.html">Current</a></li>
                        <li><a href="past-requests.html">Past</a></li>
                    </ul>
                </div>
                <div class="rental-box-content">
                    <div class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                        <div class="title-box d-flex align-items-center">
                            <h1>Rental Requests</h1>
                        </div>
                        <div class="box-search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18"
                            fill="none">
                            <path
                            d="M15.75 15.75L11.25 11.25M12.75 7.5C12.75 10.3995 10.3995 12.75 7.5 12.75C4.60051 12.75 2.25 10.3995 2.25 7.5C2.25 4.60051 4.60051 2.25 7.5 2.25C10.3995 2.25 12.75 4.60051 12.75 7.5Z"
                            stroke="#A1A1AA" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        </svg>
                        <input type="text" class="form-control"
                        placeholder="Search driver name, year, make, model">
                    </div>
                </div>
            </div>
            <div>
                <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0" width="100%">
                    <thead>
                        <tr>
                        </div>
                        <th>Expires</th>
                        <th class="face_row">Year, Make, Model</th>
                        <th>Pickup</th>
                        <th>Rental</th>
                        <th>Driver</th>
                        <th>Net earning</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                 @foreach($orders as $o)
                 @php
                 $me = auth()->user();
                 $listing = $o->listing;
                 $owner = $listing->user;
                 $driver = $o->user;
                 @endphp
                 <tr class="{{$o->status}}">
                    <div class="offcanvas offcanvas-end offcanvasRight" tabindex="-1" id="offcanvasRight_{{$o->id}}" aria-labelledby="offcanvasRightLabel">
                        <!-- CANVAS CUSTOM HEADER -->
                        <div class="canvas-rental-title">
                            <h5 class="offcanvas-title offcanvasRightLabel" id="offcanvasRightLabel">Rental Request</h5>
                            <button type="button" class="btn-close border-0" data-bs-dismiss="offcanvas" aria-label="Close">
                                <svg width="37" height="36" viewBox="0 0 37 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0.5 18C0.5 13.2261 2.39642 8.64773 5.77208 5.27208C9.14773 1.89642 13.7261 0 18.5 0C23.2739 0 27.8523 1.89642 31.2279 5.27208C34.6036 8.64773 36.5 13.2261 36.5 18C36.5 22.7739 34.6036 27.3523 31.2279 30.7279C27.8523 34.1036 23.2739 36 18.5 36C13.7261 36 9.14773 34.1036 5.77208 30.7279C2.39642 27.3523 0.5 22.7739 0.5 18ZM18.5 2.58191C14.4109 2.58191 10.4892 4.20631 7.59776 7.09776C4.70631 9.98922 3.08191 13.9109 3.08191 18C3.08191 22.0891 4.70631 26.0108 7.59776 28.9022C10.4892 31.7937 14.4109 33.4181 18.5 33.4181C22.5891 33.4181 26.5108 31.7937 29.4022 28.9022C32.2937 26.0108 33.9181 22.0891 33.9181 18C33.9181 13.9109 32.2937 9.98922 29.4022 7.09776C26.5108 4.20631 22.5891 2.58191 18.5 2.58191ZM24.8977 11.605C25.1525 11.8598 25.2956 12.2054 25.2956 12.5658C25.2956 12.9261 25.1525 13.2717 24.8977 13.5265L20.4215 18L24.8977 22.4735C25.1529 22.7287 25.2962 23.0747 25.2962 23.4356C25.2962 23.7965 25.1529 24.1425 24.8977 24.3977C24.6425 24.6529 24.2965 24.7962 23.9356 24.7962C23.5747 24.7962 23.2287 24.6529 22.9735 24.3977L18.5 19.9215L14.0265 24.3977C13.9002 24.524 13.7502 24.6243 13.5851 24.6926C13.42 24.761 13.2431 24.7962 13.0644 24.7962C12.8857 24.7962 12.7088 24.761 12.5437 24.6926C12.3786 24.6243 12.2286 24.524 12.1023 24.3977C11.976 24.2714 11.8757 24.1214 11.8074 23.9563C11.739 23.7912 11.7038 23.6143 11.7038 23.4356C11.7038 23.2569 11.739 23.08 11.8074 22.9149C11.8757 22.7498 11.976 22.5998 12.1023 22.4735L16.5785 18L12.1023 13.5265C11.8471 13.2713 11.7038 12.9253 11.7038 12.5644C11.7038 12.2035 11.8471 11.8575 12.1023 11.6023C12.3575 11.3471 12.7035 11.2038 13.0644 11.2038C13.4253 11.2038 13.7713 11.3471 14.0265 11.6023L18.5 16.0785L22.9735 11.6023C23.0997 11.4757 23.2497 11.3753 23.4148 11.3068C23.5799 11.2383 23.7569 11.2031 23.9356 11.2031C24.1143 11.2031 24.2913 11.2383 24.4564 11.3068C24.6215 11.3753 24.7715 11.4785 24.8977 11.605Z" fill="#141F2B"/></svg>
                            </button>
                        </div>
                        <!-- CANVASS CUSTOM HEADER -->
                        <!-- CANVAS BODY  -->
                        <div class="offcanvas-body">
                            <div class="canvas-content">
                                <div class="expires">
                                    <img src="{{asset("img/CLOCK.png")}}" alt="expires">
                                    <h4>
                                        Expires In
                                    </h4>
                                    <span>
                                        {{$o->getRemainingTime()}}
                                    </span>
                                </div>
                                <div class="expires">
                                    <img src="{{asset("img/dollar.png")}}" alt="expires">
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
                                        {{$o->getStartDate()}}
                                        <strong>
                                            {{ $o->getStartDate('h:i A') }} PDT
                                        </strong>
                                    </span>
                                </div>
                                <div class="expires">
                                    <h4>
                                        Rentals
                                    </h4>
                                    <span>
                                        {{ $o->get_days() }} Days
                                    </span>
                                </div>
                            </div>

                            <div class="rank-section mb-4">
                                <div class="driver-profile">
                                    <h4>
                                        Driver
                                    </h4>
                                    <a href="{{ route('owner.driver.get', $driver->id) }}" class="driver-info">
                                        <img src="{{$driver->getProfilePic()}}" alt="profile" style="width:44px;height:44px;border-radius:100%;object-fit: cover;">
                                        <h3>
                                            {{$driver->getFullName()}}
                                        </h3>
                                        <svg width="73" height="12" viewBox="0 0 73 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.31579 9.64421L10.2189 12L9.18316 7.56L12.6316 4.57263L8.09053 4.18737L6.31579 0L4.54105 4.18737L0 4.57263L3.44842 7.56L2.41263 12L6.31579 9.64421Z" fill="#FFD748"/><path d="M21.3473 9.64421L25.2504 12L24.2147 7.56L27.6631 4.57263L23.122 4.18737L21.3473 0L19.5725 4.18737L15.0315 4.57263L18.4799 7.56L17.4441 12L21.3473 9.64421Z" fill="#FFD748"/><path d="M36.3788 9.64421L40.2819 12L39.2461 7.56L42.6946 4.57263L38.1535 4.18737L36.3788 0L34.604 4.18737L30.063 4.57263L33.5114 7.56L32.4756 12L36.3788 9.64421Z" fill="#FFD748"/><path d="M51.4105 9.64421L55.3137 12L54.2779 7.56L57.7263 4.57263L53.1853 4.18737L51.4105 0L49.6358 4.18737L45.0947 4.57263L48.5431 7.56L47.5074 12L51.4105 9.64421Z" fill="#FFD748"/><path d="M66.4423 9.64421L70.3454 12L69.3096 7.56L72.758 4.57263L68.217 4.18737L66.4423 0L64.6675 4.18737L60.1265 4.57263L63.5749 7.56L62.5391 12L66.4423 9.64421Z" fill="#FFD748"/> </svg>
                                    </a>
                                </div>

                                <div class="car-info d-flex">
                                    <div class="car-model">
                                        <img src="{{$listing->getImage()}}" alt="car">
                                    </div>
                                    <div class="car-model-info">
                                        <strong>
                                            {{ $listing->getFullName() }}
                                        </strong>
                                        <div class="car-heading">
                                            <h2>
                                                {{$listing->vin}}
                                            </h2>
                                        </div>
                                        <h1>
                                            Price: <span>{{$o->getPrice()}}</span>
                                        </h1>
                                    </div>
                                </div>
                                <button class="btn btn-primary car-btn" type="button" onclick="window.location = '{{ route('owner.chats', $driver->id) }}'">
                                    Message Driver
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- CANVAS BODY END -->
                    <td>{{$o->getRemainingTime()}}</td>
                    <td class="face_row">{{$listing->getFullName()}}</td>
                    <td>{{$o->getStartDate()}}</td>
                    {{-- <td>{{$listing->vin}}</td> --}}
                    <td>{{ $o->get_days() }} Days</td>
                    <td>{{ $driver->getFullName() }}</td>
                    <td>{{$o->getEarning()}}</td>
                    @php
                    $c = $o->status;
                    $p = $o->payment_status;
                    $days = $o->get_days();
                    $listing = $o->listing;
                    @endphp
                    <td class="status_column {{$c}}" data-col_val="{{$c}}">
                        <div class="pill @if($c=='approved') blue_pill @elseif($c=='completed') green_pill @else red_pill @endif">
                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="4" fill="#22C55E"/></svg>
                            {{ ucfirst($c) }}
                        </div>
                    </td>
                    <td class="status_column {{$p}}" data-col_val="{{$p}}">
                        <div class="pill @if($p=='submitted') blue_pill @elseif($p=='completed') green_pill @else red_pill @endif">
                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="4" fill="#22C55E"/></svg>
                            {{ ucfirst($p) }}
                        </div>
                    </td>
                    <td data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight_{{$o->id}}" aria-controls="offcanvasRight" style="cursor: pointer;"><span class="review">Review</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>
</div>
</article>
<script>
    function update_search(s) {
        var s_in = document.querySelector('#tm_datatable_filter input');
        s_in.value = s;
        s_in.dispatchEvent(new Event('keyup'));
    }
</script>
@endsection
