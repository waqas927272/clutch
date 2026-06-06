@extends('layouts.admin')

@section('content')
    <style>
        .popup:not(.active) {
            display: none;
        }

        .popup .overlay {
            position: fixed;
            z-index: 14;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background: #0000005e;
        }

        .popup .content {
            position: fixed;
            z-index: 15;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
        }

        .popup .content .title {
            color: #141F2B;
            font-size: 20px;
            font-weight: 600;
            padding-bottom: 12px;
            border-bottom: 1px solid #E0E0E0;
            margin-bottom: 14px;
        }

        .popup .content .submit {
            padding: 10px 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            text-align: center;
            font-size: 16px;
            line-height: 26.709px;
            font-weight: 500;
            background: #336AEA;
            color: white;
        }

        .popup .content .submit.disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .page.wallet>.left>.balance_row .card {
            width: 653px;
            height: 225px;
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: rgba(51, 106, 234, 0.10);
            justify-content: space-between;
        }

        .page.wallet>.left>.balance_row .card .bottom {
            display: flex;
            justify-content: space-between;
            padding-bottom: 17px;
            padding: 24px 18px 32px 18px;
            align-items: center;
        }

        table.tm_table tbody td span {
            margin: auto;
        }

        .page.wallet>.left>.balance_row {
            margin-bottom: 24px;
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

        .rental-box-title {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .tm_tab {
            display: none;
        }

        .tm_tab.active {
            display: block;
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
            padding: 36px 67px;
        }

        .form_section.double_image .inner .images {
            display: flex;
            justify-content: space-between;
            margin-left: -26px;
            margin-right: -26px;
        }

        .form_section.double_image .inner .images img {
            width: calc(50% - 12px);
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
            justify-content: space-between;
            margin-top: 24px;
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

        .form_section .inner .approval_form .transactiondetails {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 22px;
        }

        .form_section .inner .approval_form .text {
            display: flex;
            width: 326px;
            justify-content: space-between;
        }

        .form_section .inner .approval_form .text p {
            color: #336AEA;

            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-weight: 600;
            line-height: 27.2px;
            /* 170% */
            letter-spacing: -0.2px;
            text-transform: uppercase;
        }

        .form_section .inner .approval_form .text p:nth-child(2) {
            color: #727272;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 27.2px;
            /* 170% */
            letter-spacing: -0.2px;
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
        article .static.dashboard-left-full{
            padding-top: 4rem !important;
        }
        @media screen and (max-width : 1350px){
            .wallet.dashboard table.dataTable.no-footer{
                width: 100% !important;
            }
        }
        @media screen and (max-width : 1169px){
            article .static.dashboard-left-full{
            padding-top: 6rem !important;
        }   
        }
        @media screen and (max-width : 768px){
            article{
                padding-bottom: 60px !important;
            }
            .card_top_row{
                flex-wrap: wrap;
                padding: 0;
                padding-bottom: 20px;
            }
            .card_top_row{
                background: transparent !important;
            }
            .card_top_row .title{
                justify-content: center;
                background: #336AEA;
                color: white;
                white-space: nowrap;
                font-weight: 700;
                width: 100%;
                font-size: 18px;
                height: 50px;
                display: flex;
                align-items: center;
                padding-left: 15px;
                margin-right: 0;
                margin-bottom: 15px;
            }
            .wallet.dashboard table.dataTable.no-footer, .driver-owner-table table.dataTable.no-footer{
                width: 100% !important;
            }
            .card_top_row button.add-brands-btn{
                border-radius: 0;
                display: block;
                margin-left: 15px;
                width: max-content !important;
            }
            .page.wallet>.left>.orders{
                border-radius: 0
            }
            article .static.dashboard-left-full {
                padding-top: 2rem !important;
            }
        }
        @media (max-width : 500px){
            table.tm_table{
                display: table !important
            }
        } 
        @media (max-width : 450px){
            .card_top_row .title{
                height: 36px;
                font-size: 16px;
            }
        }
    </style>
    <article class="page wallet dashboard">
        <div class="left left-top dashboard-left-full static">


            <div class="orders">
                <div class="top_row card_top_row">
                    <div class="title" style="white-space: nowrap; font-weight: 700;">
                        Banks
                    </div>
                    <div class="rental-title-listing rental-box-title">
                        <ul class="tm_tab_switchers">
                            <li><a class="tm_tab_switcher" data-tab="cards" class="active">Banks</a></li>
                    </div>


                    <button class="btn btn-primary w-50 add-brands-btn" data-toggle="modal" data-target="#bankModal">Add
                        Banks</button>


                </div>
                <div class="tabs">

                    <div id="tm_datatable_wrapper" class="tm_tab tab_cards dataTables_wrapper no-footer">
                        <table class="orders_table main_table tm_table dataTable no-footer" id="tm_datatable_cards">
                            <thead class="table_head">
                                <tr>
                                    <th>#ID</th>
                                    <th>Bank</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($banks))
                                    @foreach ($banks as $key => $bank)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $bank->name ?? '' }}</td>
                                            <td class="actions_column d-flex justify-center">
                                                <a href="javascript:void(0)" class="edit"
                                                    onclick="editBank({{ $bank->id }}, '{{ $bank->name }}')">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g clip-path="url(#clip0_791_6392)">
                                                            <path
                                                                d="M14.166 2.49993C14.3849 2.28106 14.6447 2.10744 14.9307 1.98899C15.2167 1.87054 15.5232 1.80957 15.8327 1.80957C16.1422 1.80957 16.4487 1.87054 16.7347 1.98899C17.0206 2.10744 17.2805 2.28106 17.4993 2.49993C17.7182 2.7188 17.8918 2.97863 18.0103 3.2646C18.1287 3.55057 18.1897 3.85706 18.1897 4.16659C18.1897 4.47612 18.1287 4.78262 18.0103 5.06859C17.8918 5.35455 17.7182 5.61439 17.4993 5.83326L6.24935 17.0833L1.66602 18.3333L2.91602 13.7499L14.166 2.49993Z"
                                                                stroke="#667085" stroke-width="1.66667"
                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                        </g>
                                                        <defs>
                                                            <clipPath id="clip0_791_6392">
                                                                <rect width="20" height="20" fill="white" />
                                                            </clipPath>
                                                        </defs>
                                                    </svg>
                                                </a>

                                                <a href="javascript:void(0)" class="delete"
                                                    onclick="deleteBank({{ $bank->id }})">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                        viewBox="0 0 20 20" fill="none">
                                                        <path
                                                            d="M2.5 4.99935H4.16667M4.16667 4.99935H17.5M4.16667 4.99935V16.666C4.16667 17.108 4.34226 17.532 4.65482 17.8445C4.96738 18.1571 5.39131 18.3327 5.83333 18.3327H14.1667C14.6087 18.3327 15.0326 18.1571 15.3452 17.8445C15.6577 17.532 15.8333 17.108 15.8333 16.666V4.99935H4.16667ZM6.66667 4.99935V3.33268C6.66667 2.89065 6.84226 2.46673 7.15482 2.15417C7.46738 1.84161 7.89131 1.66602 8.33333 1.66602H11.6667C12.1087 1.66602 12.5326 1.84161 12.8452 2.15417C13.1577 2.46673 13.3333 2.89065 13.3333 3.33268V4.99935M8.33333 9.16602V14.166M11.6667 9.16602V14.166"
                                                            stroke="#667085" stroke-width="1.66667" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </a>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>

                    </div>



                </div>

            </div>

        </div>

        <!-- Car Brands Modal -->
        <div class="modal" id="bankModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Add Banks</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="{{ route('admin.store.banks') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Bank Name</label>
                                <input type="text" name="name" placeholder="Enter bank name" class="form-control"
                                    required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn_close" data-dismiss="modal">Close</button>
                            <div class="submit_row">
                                <button type="submit" class="btn_refund">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!--Edit Car Brands Modal -->
        <div class="modal" id="editBankModal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Edit Car Brands</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form action="{{ route('admin.update.banks') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="bank_id">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Car Brand</label>
                                <input type="text" name="name" id="bank_name" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn_close" data-dismiss="modal"
                                onclick="hideBank()">Close</button>
                            <div class="submit_row">
                                <button type="submit" class="btn_refund">Update</button>
                            </div>
                        </div>
                    </form>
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
                if (tab === 'cards') {
                    document.querySelector('.add-brands-btn').style.display = 'block';
                    document.querySelector('.add-models-btn').style.display = 'none';
                    document.getElementById("searchForm").style.display = 'none';
                } else if (tab === 'bank') {
                    document.querySelector('.add-brands-btn').style.display = 'none';
                    document.querySelector('.add-models-btn').style.display = 'block';
                    document.getElementById("searchForm").style.display = 'block';
                }
                // Store the active tab in localStorage
                localStorage.setItem('active_tab', tab);
            }

            window.addEventListener('DOMContentLoaded', () => {
                for (let i of document.querySelectorAll('.tm_tab_switchers .tm_tab_switcher')) {
                    i.onclick = () => {
                        switch_tab(i.dataset.tab);
                    }
                }
                // Retrieve the active tab from localStorage
                const activeTab = localStorage.getItem('active_tab');
                if (activeTab) {
                    switch_tab(activeTab);
                } else {
                    document.querySelector('.tm_tab_switchers .tm_tab_switcher').click();
                }
            });

            function editBank(id, name) {

                $('#editBankModal').modal('show');

                document.getElementById("bank_id").value = id;
                document.getElementById("bank_name").value = name;
            }


            function hideBank() {
                $('#editBankModal').modal('hide');
            }

            function deleteBank(id) {
                // Show a confirmation alert
                var isConfirmed = confirm("Are you sure you want to delete ?");

                // If the user confirms, proceed with the AJAX call
                if (isConfirmed) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('admin.delete.banks') }}',
                        data: {
                            id: id,
                        },
                        success: function(response) {

                            if (response.success == true) {
                                notifier.success('Bank delete successfully');
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            } else {
                                notifier.alert('Bank not deleted');
                            }
                        },
                        error: function(xhr, status, error) {
                            notifier.alert('Somthing went wrong');
                        }
                    });
                }
            }
        </script>
    </article>
@endsection
