@extends('layouts.admin')

@section('content')
    <article>

        <style>
            .inner.references {
                padding: 20px 0px !important;
            }

            .form_section a,
            .first-img a,
            .second-img a {
                background: #336aea;
                color: white;
                padding: 5px 20px;
                border-radius: 10px;
            }

            .form_section .inner {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .DetailsMb {
                display: none;
            }

            .offcanvas-body {
                flex-grow: 1;
                padding: 1rem 1rem;
                overflow-x: hidden;
                overflow-y: auto;
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active {
                color: #336aea !important;
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .img {
                display: none !important
            }

            .admin_primary_nav .dropdownNav.link .accordion .link.active .active .hover-img {
                display: flex !important;
            }

            .top_row {
                display: flex;
            }

            .top_row .title {
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 26px;
                min-width: 100px;
                letter-spacing: -0.2px;
                margin-left: 13px;
            }

            .tm_tab_switchers {
                display: flex;
            }

            .tm_tab_switchers .tm_tab_switcher {
                cursor: pointer;
                height: 31px;
                width: 138px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 18px;
                margin-right: 10px;
                color: #8F92A1;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
                letter-spacing: -0.2px;
            }

            .tm_tab_switchers .tm_tab_switcher.active {
                background: #336AEA;
                color: white;
            }

            .tm_tab:not(.active) {
                display: none;
            }

            table td.actions_column {
                display: flex;
            }

            table td.actions_column a {
                margin: 0 5px;
            }

            .second-img,
            .first-img {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .form_section {
                padding: 0 42px;
            }

            .form_section .section_title {
                position: relative;
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 20px;
                font-style: normal;
                font-weight: 600;
                line-height: 26px;
                letter-spacing: -0.2px;
            }

            .form_section .section_title::after {
                content: '';
                position: absolute;
                height: 1px;
                bottom: -12px;
                left: -58px;
                right: -58px;
                background: #E0E0E0;
            }

            .form_section .inner {
                padding: 36px 0px;
            }

            .form_section.double_image .inner .images {
                display: flex;
                justify-content: space-between;
            }

            .form_section.double_image .inner .images img {
                width: calc(100% - 30px);
            }

            .form_section .inner .text {
                color: #336AEA;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .text span {
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 18px;
                font-style: normal;
                font-weight: 400;
                line-height: normal;
            }

            .form_section .inner .approval_form .title {
                display: flex;
                color: #141F2B;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 32.051px;
                margin-top: 24px;
            }

            #DataTables_Table_0_wrapper,
            .mobiletable {
                display: none
            }

            .form_section .inner .approval_form input {
                padding: 14px 18px;
                width: 100%;
                border: none;
                border-bottom: 1px solid #B3B6DA;
                background: #FFF;
            }

            .form_section .inner .approval_form .buttons .button {
                text-align: center;
                font-family: 'Rubik', sans-serif;
                font-size: 16px;
                font-style: normal;
                font-weight: 500;
                line-height: 26.709px;
                border-radius: 10px;
                padding: 11px 30px;
            }

            .form_section .inner .approval_form .buttons {
                display: flex;
                justify-content: center;
                margin-top: 24px;
            }

            .rental-title-listing {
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

            .form_section .inner .e-hailing {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .form_section .inner .approval_form .buttons .button.reject_button {
                border: 1px solid #336AEA;
                color: #336AEA;
                margin-right: 24px;
            }

            .form_section .inner .approval_form .buttons .button.accept_button {
                background: #336AEA;
                color: white;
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

            .verification_btn {
                cursor: pointer;
            }

            .canvas-content {
                border: 0px !important;
            }

            @media screen and (max-width: 1200px) {
                .offcanvas-end {
                    width: 550px !important;
                }

                .form_section .inner {
                    padding: 30px 0px;
                }
            }

            @media screen and (max-width : 768px) {
                .inner.e-hailing {
                    align-items: center;
                }

                .form_section .section_title::after {
                    bottom: 0px !important;
                }

                .inner.references {
                    padding: 10px 0px !important;
                }

                .form_section.double_image .inner .images {
                    margin-left: 0px !important;
                    margin-right: 0px !important;
                    gap: 10px;
                }

                .form_section.double_image .inner .images img {
                    width: calc(100%);
                    height: auto;
                }

                .canvas-rental-title {
                    background: #336AEA !important;
                    border: none !important;
                }

                .canvas-rental-title svg {
                    filter: brightness(0) invert(1);
                    opacity: 1 !important;
                    fill: #fff !important;
                }

                h5.offcanvasRightLabel {
                    color: #fff !important;
                }

                .offcanvas {
                    z-index: 100000;
                }

                .modal-backdrop {
                    z-index: 10001;
                }

                .offcanvas-end {
                    width: 100% !important;
                }

                .inner img {
                    height: 600px;
                    object-fit: scale-down;
                }

                .form_section {
                    padding: 0 20px;
                }

                .rental-title-listing {
                    flex-direction: column;
                    padding-bottom: 15px !important;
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
            }

            @media screen and (max-width : 500px) {
                .canvas-rental-title {
                    padding: 0px;
                }

                h5.offcanvasRightLabel {
                    font-size: 20px !important;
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

                .rental-title-listing form input {
                    width: 200px !important;
                }

                .form_section .inner {
                    padding: 30px 0px;
                }
            }

            @media screen and (max-height : 768px) {
                .DetailsMb {
                    max-height: 77vh !important;
                    overflow: scroll !important;
                }
            }
        </style>

        <div class="page reservations dashboard article-container mr-4 driver-owner-table ">
            <div class="left left-top dashboard-left-full">

                <div class="orders">
                    <div class="request-box">
                        <div class="rental-title-listing rental-box-title">
                            <div class="title">Referals</div>
                            <ul>
                                <li>
                                    <h2>Referals</h2>
                                </li>
                                {{-- <li><a href="{{ route('admin.drivers.index') }}"
                                        @if (request()->get('status') != 'verified' && request()->get('status') != 'requested') class="active" @endif>Pending</a></li>

                                <li><a href="{{ route('admin.drivers.index', ['status' => 'requested']) }}"
                                        @if (request()->get('status') != 'verified' && request()->get('status') == 'requested') class="active" @endif>Requested</a></li>

                                <li><a href="{{ route('admin.drivers.index', ['status' => 'verified']) }}"
                                        @if (request()->get('status') == 'verified') class="active" @endif>Verified</a></li> --}}
                            </ul>
                            <div class="top_row">
                                <form action="{{ route('admin.referals.index') }}" method="POST">
                                    @csrf
                                    <input type="text" name="email" placeholder="Search by email...">
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                                <form action="{{ route('admin.referals.index') }}" method="POST" class="ml-3">
                                    @csrf
                                    <input type="text" name="ref_email" placeholder="Search by referal email...">
                                    <button type="submit" class="search_button">Search</button>
                                </form>
                            </div>
                        </div>

                        <table class="users_table main_table tm_table tm_datatable" id="tm_datatable">
                            <thead class="table_head">
                                <tr class="thead-tr">
                                    <th>Name</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Referal Name</th>
                                    <th>Referal Email</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($ref_users as $ref_user)
                                    <tr>
                                        <td>{{ $ref_user->user->getFullName() }}</td>
                                        <td>{{ $ref_user->user->role ?? '' }}</td>
                                        <td>{{ $ref_user->user->email ?? '' }}</td>
                                        <td>{{ $ref_user->referal->getFullName() }}</td>
                                        <td>{{ $ref_user->referal->email ?? '' }}</td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>



        <script>
            function switch_tab(tab) {
                for (let i of document.querySelectorAll('.tm_tab, .tm_tab_switchers .tm_tab_switcher')) {
                    i.classList.remove('active');
                }
                document.querySelector('.tm_tab.tab_' + tab).classList.add('active');
                document.querySelector(`.tm_tab_switchers .tm_tab_switcher[data-tab="${tab}"]`).classList.add('active');
            }
            window.addEventListener('DOMContentLoaded', () => {
                for (let i of document.querySelectorAll('.tm_tab_switchers .tm_tab_switcher')) {
                    i.onclick = () => {
                        switch_tab(i.dataset.tab);
                    }
                }
                // document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
            });
        </script>
    </article>
@endsection
