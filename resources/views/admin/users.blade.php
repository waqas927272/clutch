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
                            <li><a href="{{ route('admin.users.index') }}">All </a></li>
                            <li><a href="{{ route('admin.users.index', ['status_owner' => 'pending']) }}"
                                    @if (request()->input('status_owner') == 'pending') class="active" @endif>Pending Owner </a>
                            </li>
                            <li><a href="{{ route('admin.users.index', ['status_owner' => 'verified']) }}"
                                    @if (request()->input('status_owner') == 'verified') class="active" @endif>Verified Owner</a>
                            </li>
                            <li><a href="{{ route('admin.users.index', ['status_driver' => 'pending']) }}"
                                    @if (request()->input('status_driver') == 'pending') class="active" @endif>Pending Driver</a>
                            </li>
                            <li><a href="{{ route('admin.users.index', ['status_driver' => 'verified']) }}"
                                    @if (request()->input('status_driver') == 'verified') class="active" @endif>Verified
                                    Driver</a></li>
                        </ul>
                    </div>
                   



                    <div class="table-div">
                        <table class="table-responsive table pc-listing-table tm_table" id="tm_datatable" cellspacing="0"
                            cellpadding="0" width="100%">
                            <thead>
                                <tr>
                                    <th>First Name </th>
                                    <th>Last Name</th>
                                    <th>Email Address</th>
                                    <th>Role</th>
                                    <th>Liscence Number</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $u)
                                    @php
                                        $status = '';
                                        if ($u->role == 'owner') {
                                            $status = $u->owner_status;
                                        } elseif ($u->role == 'driver') {
                                            $status = $u->driver_status;
                                        }
                                    @endphp

                                    <tr>
                                        <td class="face_row">{{ $u->firstname }}</td>
                                        <td>{{ $u->lastname }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td>{{ $u->role ?? '' }}</td>
                                        <td>{{ $u->getMetaValue('d_liscence_number') }}</td>
                                        <td>{{ $status }}</td>
                                        <td class="actions_column d-flex justify-center">
                                            <a href="{{ route('admin.chats', $u->id) }}" class="chat">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 2.5C5.85812 2.5 2.5 5.85813 2.5 10C2.5 11.3531 2.8575 12.6206 3.48312 13.7156C3.52448 13.7879 3.55098 13.8677 3.56106 13.9503C3.57115 14.033 3.56463 14.1168 3.54187 14.1969L2.6425 17.3587L5.80562 16.4587C5.88571 16.436 5.96954 16.4295 6.05218 16.4396C6.13482 16.4496 6.21461 16.4761 6.28687 16.5175C7.41766 17.1634 8.69777 17.5021 10 17.5C14.1425 17.5 17.5 14.1419 17.5 10C17.5 5.85813 14.1425 2.5 10 2.5ZM1.25 10C1.25 5.1675 5.1675 1.25 10 1.25C14.8325 1.25 18.75 5.1675 18.75 10C18.75 14.8325 14.8325 18.75 10 18.75C8.52 18.75 7.12375 18.3819 5.9 17.7319L2.445 18.7144C2.28443 18.7599 2.11461 18.7617 1.95309 18.7197C1.79158 18.6776 1.64422 18.5932 1.52623 18.4751C1.40825 18.3571 1.32392 18.2097 1.28195 18.0482C1.23998 17.8866 1.2419 17.7168 1.2875 17.5562L2.27 14.1019C1.59853 12.839 1.24823 11.4303 1.25 10ZM6.25 8.125C6.25 7.95924 6.31585 7.80027 6.43306 7.68306C6.55027 7.56585 6.70924 7.5 6.875 7.5H13.125C13.2908 7.5 13.4497 7.56585 13.5669 7.68306C13.6842 7.80027 13.75 7.95924 13.75 8.125C13.75 8.29076 13.6842 8.44973 13.5669 8.56694C13.4497 8.68415 13.2908 8.75 13.125 8.75H6.875C6.70924 8.75 6.55027 8.68415 6.43306 8.56694C6.31585 8.44973 6.25 8.29076 6.25 8.125ZM6.875 11.25C6.70924 11.25 6.55027 11.3158 6.43306 11.4331C6.31585 11.5503 6.25 11.7092 6.25 11.875C6.25 12.0408 6.31585 12.1997 6.43306 12.3169C6.55027 12.4342 6.70924 12.5 6.875 12.5H10.625C10.7908 12.5 10.9497 12.4342 11.0669 12.3169C11.1842 12.1997 11.25 12.0408 11.25 11.875C11.25 11.7092 11.1842 11.5503 11.0669 11.4331C10.9497 11.3158 10.7908 11.25 10.625 11.25H6.875Z"
                                                        fill="#667085" stroke="#667085" stroke-width="0.5" />
                                                </svg>
                                            </a>
                                            <a href="#" class="edit">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_791_6392)">
                                                        <path
                                                            d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                            stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_791_6392">
                                                            <rect width="20" height="20" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>

                                            <a href="javascript:void(0)" class="view" data-bs-toggle="offcanvas"
                                                data-bs-target="#offcanvasRight_{{ $u->id }}"
                                                aria-controls="offcanvasRight">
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
                                            {{-- <a href="#" class="delete">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_1146_14440)">
                                                        <path
                                                            d="M10 18.125C14.4873 18.125 18.125 14.4873 18.125 10C18.125 5.51269 14.4873 1.875 10 1.875C5.51269 1.875 1.875 5.51269 1.875 10C1.875 14.4873 5.51269 18.125 10 18.125Z"
                                                            stroke="#667085" stroke-width="2" stroke-miterlimit="10" />
                                                        <path d="M4.25468 4.25391L15.7453 15.7445" stroke="#667085"
                                                            stroke-width="2" stroke-miterlimit="10" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_1146_14440">
                                                            <rect width="20" height="20" fill="white" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a> --}}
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
