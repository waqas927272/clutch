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
        .page.wallet>.left>.balance_row{
            gap: 8px;
        }
        .page.wallet>.left>.balance_row .card {
            padding-top: 24px;
        }

        .page.wallet>.left>.balance_row .card .bottom {
            display: flex;
            justify-content: space-between;
            padding: 26px 15px 0px 15px;
            align-items: center
        }

        .page.wallet>.left>.balance_row .card .bottom .value {
            font-size: 24px;
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-weight: 400;
        }

        .page.wallet>.left>.balance_row .card .bottom .value span {
            color: #141F2B;
        }

        .page.wallet>.left>.balance_row .card .bottom .icon {
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            width: 64px;
            height: 64px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(51, 106, 234, 0.10);
        }

        .page.wallet>.left>.balance_row .card {
            min-height: 187px;
            max-height: 187px;
        }

        span.review {
            margin: auto
        }




        .analyticsGraph {
            display: flex;
            gap: 16px;
            margin-top: 16px;
            margin-bottom: 16px;
        }

        .analyticsGraph .left {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: #FFF;
            padding: 32px 32px 26px 32px;
            width: 977px;

        }

        .analyticsGraph .left .leftTop {
            display: flex;
            gap: 62px;
            justify-content: flex-start;
        }

        .analyticsGraph .left .leftTop p {
            display: flex;
            font-size: 16px;
            align-items: center;
            color: #141F2B;
            gap: 16px;
        }

        .analyticsGraph .left .leftTop select {
            margin-left: auto;
            font-size: 16px;
        }

        .analyticsGraph .left .bottom {
            margin-top: 28px;
            position: relative;
        }

        .analyticsGraph .left .bottom .bgLines {
            position: absolute;
            height: 100%;
            width: 100%;
            z-index: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .analyticsGraph .left .bottom .bgLines div {
            width: 100%;
            height: 1px;
            border-bottom: 1px dashed #E2E7E7;
        }

        .analyticsGraph .left .bottom .bgLines div:nth-last-child(1) {
            border-style: solid;
        }

        .analyticsGraph .left .bottom .lines {
            display: flex;
            gap: 48px;
            height: 274px;
            position: relative;
            margin-bottom: 27px;
        }

        .analyticsGraph .left .bottom .lines .lineRow {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            position: relative;

        }

        .analyticsGraph .left .bottom .lines .lineRow .line {
            width: 11px;
        }

        .analyticsGraph .left .bottom .lines .lineRow .number {
            position: absolute;
            bottom: -27px;
            left: 7px;
            font-size: 15px;
            color: #727272;
        }

        .analyticsGraph .left .bottom .lines .lineRow .line.blue {
            height: 219px;
            background: #336AEA;
        }

        .analyticsGraph .left .bottom .lines .lineRow .line.red {
            height: 122px;
            background: #F2383A;
        }

        .analyticsGraph .left .bottom .linesBottom {
            display: flex;
            gap: 37px;
            padding-top: 20px;
        }

        .analyticsGraph .left .bottom .linesBottom .p {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .analyticsGraph .left .bottom .linesBottom .p div {
            width: 12px;
            height: 12px;
            border-radius: 100%;
            background: #336AEA;
        }

        .analyticsGraph .left .bottom .linesBottom .p p {
            font-size: 16px;
            color: #727272;
        }

        .analyticsGraph .right {
            border-radius: 18px;
            border: 1px solid #B3B6DA;
            background: #FFF;
            width: 494px;
            padding: 32px 17px;
        }

        .analyticsGraph .right .rightTop {
            padding-bottom: 14px;
            border-bottom: 1px solid #E0E0E0;
        }

        .analyticsGraph .right .rightTop h2 {
            font-size: 20px;
            color: #141F2B;
            font-weight: 600;
        }

        .analyticsGraph .right .main {
            position: relative;
        }

        .analyticsGraph .right .main .mainCircle {
            border-radius: 100%;
            position: absolute;
            color: white;
            gap: 8px;
        }

        .analyticsGraph .right .main .mainCircle .circle {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .analyticsGraph .right .main .mainCircle svg {
            position: absolute;
        }

        .analyticsGraph .right .main .mainCircle h2 {
            font-weight: 400;
        }

        .analyticsGraph .right .main .mainCircle.black {
            width: 135px;
            height: 135px;
            background: rgb(20, 31, 43, .8);
            top: 56px;
            left: 112px;
        }

        .analyticsGraph .right .main .mainCircle.black h2 {
            font-size: 27.124px;
            line-height: 27.124px;
            letter-spacing: 0.424px;
        }

        .analyticsGraph .right .main .mainCircle.black p {
            font-size: 14px;
            line-height: 16px;
        }

        .analyticsGraph .right .main .mainCircle.blue {
            width: 220px;
            height: 220px;
            top: 85px;
            left: 218px;
            background: rgb(51, 106, 234, .8);
        }

        .analyticsGraph .right .main .mainCircle.blue h2 {
            font-size: 44.107px;
            line-height: 44.107px;
            letter-spacing: 0.689px;
        }

        .analyticsGraph .right .main .mainCircle.red p,
        .analyticsGraph .right .main .mainCircle.blue p {
            font-size: 16px;
        }

        .analyticsGraph .right .main .mainCircle.red {
            width: 159px;
            top: 202px;
            left: 48px;
            height: 159px;
            background: rgb(242, 56, 58, .8)
        }

        .analyticsGraph .right .main .mainCircle.red h2 {
            font-size: 27.124px;
            line-height: 27.124px;
            letter-spacing: 0.424px;
        }
       
        @media screen and (max-width : 1169px){
            article .static.dashboard-left-full{
                padding-top: 4rem;
            }
            .wallet.dashboard table.dataTable.no-footer, .driver-owner-table table.dataTable.no-footer{
                min-width : 1100px !important
            }
        }
                    .DetailsMb {
                        display : none;
                    }
                    #DataTables_Table_0_wrapper{
                        display: none
                    }
        @media screen and (max-width : 500px) {
            #tm_datatable_wrapper,
            .orders_table {
                /* display: none */
            }
            #DataTables_Table_0_wrapper,
            .wallet.dashboard table.dataTable.no-footer, .driver-owner-table table.dataTable.no-footer{
                width: 100% !important;
                min-width: 100% !important;
            }

            #DataTables_Table_0_wrapper {
                display: block;
                overflow-x: hidden;
            }

            table.dataTable.mobiletable.no-footer {
                width: auto !important;
                overflow-x: hidden;
            }
            .DetailsMb.active {
                height: 90vh;
                        display : flex;
                    }
                    .DetailsMb .right a{
                        width: 22px;
                    }
                    .filter-list ul{
                        flex-wrap: wrap;
                        row-gap: 23px;
                    }
                    #tm_datatable_wrapper, .orders_table{
                        display: table !important
                    }
                    #DataTables_Table_0_wrapper{
                        display: block
                    }
                    #tm_datatable{
                        display: none !important
                    }
                    #tm_datatable_wrapper{
                        display: flex !important
                    }
        }
        @media screen and (max-height : 768px) {
            .DetailsMb {
                max-height: 77vh !important;
                overflow: scroll !important;
            }
        }
        @media screen and (max-width : 450px) {
            .page.wallet>.left>.balance_row .card .bottom .value{
        font-size: 50px !important;
        letter-spacing: 0;
    }
    .card_top_row{
        height: 36px;
        padding: 0 15px;
    }
    .page.wallet>.left>.balance_row .card .bottom .icon{
        border-radius: 0;
    }
    .page.wallet>.left>.balance_row .card .card_title{
        height: 36px !important;
        font-size: 16px !important;
    }
        }
       
    </style>
    <article class="page wallet dashboard">
        <div class="left left-top dashboard-left-full static">
            <div class="balance_row wallet-card-row">
                <div class="card wallet-card avail">
                    <div class="card_title">Total Revenue</div>
                    <div class="bottom">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                fill="none">
                                <path
                                    d="M26.826 5.39844L18.8496 10.5183L19.6581 10.9611L26.7546 6.40586L38.7915 13.224L31.8873 17.6555L32.2236 17.8396V18.4014L37.6314 14.9301L38.7664 15.5731L32.2235 19.7727V20.7343L37.5255 17.3311L38.7664 18.0341L32.2235 22.2337V23.1954L37.5255 19.7921L38.7664 20.4951L32.2235 24.6947V25.6564L40.4294 20.3892L38.3927 19.2356L40.4293 17.9283L38.3926 16.7746L40.4292 15.4673L38.4984 14.3736L40.4542 13.1181L26.826 5.39844H26.826ZM29.3745 9.06852C27.6487 9.93444 25.3501 10.0809 23.7316 9.42806L20.5676 11.4589L30.9777 17.1576L33.9785 15.2315C32.7964 14.2983 32.8949 12.9059 34.2199 11.8133L29.3744 9.06852H29.3745ZM18.6621 12.0991L12.8634 15.8802L23.9877 22.2841L24.0968 22.2143C24.3019 22.0823 24.5914 21.8952 24.937 21.6719C25.6277 21.2254 26.5417 20.6334 27.4532 20.0427C28.7658 19.1921 29.4423 18.7532 30.0713 18.3452L18.6621 12.0991ZM28.134 12.1951C28.134 12.1951 28.1341 12.1951 28.1342 12.1951C28.3965 12.1967 28.6371 12.2529 28.8167 12.3546C28.9212 12.4138 29.0023 12.4868 29.0553 12.5695C29.1083 12.6522 29.1322 12.7429 29.1255 12.8364C29.1189 12.93 29.0819 13.0246 29.0167 13.1148C28.9515 13.205 28.8592 13.289 28.7453 13.3621C28.6315 13.4352 28.4981 13.4959 28.3529 13.5408C28.2077 13.5857 28.0535 13.6138 27.899 13.6237C27.7446 13.6335 27.593 13.6248 27.4529 13.5981C27.3127 13.5714 27.1868 13.5271 27.0823 13.4679C26.8713 13.3484 26.7602 13.1751 26.7736 12.9862C26.787 12.7973 26.9237 12.6082 27.1537 12.4606C27.2843 12.3767 27.4403 12.3093 27.61 12.2633C27.7798 12.2173 27.9589 12.194 28.134 12.1951ZM10.2164 16.06L1.56994 21.6098L3.50071 22.7035L1.54492 23.959L3.58159 25.1126L1.54492 26.42L3.58159 27.5736L1.54492 28.881L15.1732 36.6007L23.4012 31.319V30.3576L15.2446 35.5932L3.20786 28.775L4.37721 28.0244L15.1732 34.1396L23.4012 28.8581V27.8967L15.2446 33.1322L3.20786 26.314L4.37721 25.5634L15.1732 31.6786L23.4012 26.3971V25.4357L15.2446 30.6713L3.20786 23.8531L4.29641 23.1542L15.1984 29.3295L23.4012 24.0641V23.6498L22.9517 23.3911L15.2695 28.322L3.23304 21.5039L11.0063 16.5144L10.2164 16.0597L10.2164 16.06ZM11.8948 17.0263L8.0459 19.4967C9.22797 20.4297 9.12953 21.8221 7.80456 22.9149L12.65 25.6597C14.3757 24.7937 16.6742 24.6472 18.2927 25.3L22.0632 22.8798L11.8946 17.0262L11.8948 17.0263ZM30.747 19.6669C30.0871 20.0948 29.5052 20.4726 28.2563 21.2819C27.4174 21.8257 26.5782 22.3691 25.7387 22.9121C25.3928 23.1356 25.1026 23.3231 24.8956 23.4561C24.8882 23.4611 24.8852 23.4627 24.878 23.4674V30.5158L30.7471 26.5711L30.747 19.6669ZM14.2595 21.1008C14.5219 21.1024 14.7624 21.1587 14.942 21.2605C15.1531 21.38 15.2641 21.5533 15.2507 21.7422C15.2373 21.9312 15.1006 22.1202 14.8707 22.2678C14.6407 22.4154 14.3363 22.5095 14.0245 22.5293C13.7127 22.5492 13.4189 22.4932 13.2079 22.3737C12.9968 22.2541 12.8858 22.0808 12.8992 21.8919C12.9126 21.703 13.0493 21.5139 13.2792 21.3663C13.4099 21.2825 13.5659 21.2151 13.7356 21.1691C13.9053 21.1231 14.0844 21.0998 14.2595 21.1009V21.1008Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="value"><span>₦</span> {{ $data['admin_commission'] ?? '0' }}</div>
                    </div>
                </div>
                <div class="card wallet-card total_trans">
                    <div class="card_title">Total Car Listed</div>
                    <div class="bottom">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                fill="none">
                                <path
                                    d="M31.2844 17.1875L30.9326 17.0615L27.9532 11.4755C27.3937 10.4257 26.5593 9.54783 25.5393 8.93565C24.5193 8.32348 23.3521 8.00006 22.1625 8H14.6602C13.2826 7.99994 11.9398 8.43346 10.8223 9.23911C9.70475 10.0448 8.86909 11.1817 8.43375 12.4887L7.01363 16.7491C5.82385 17.2506 4.80844 18.0919 4.09451 19.1677C3.38059 20.2435 2.99986 21.506 3 22.7971V25.7188C3 27.5825 4.11037 29.1838 5.70375 29.9056C5.91009 31.0879 6.51525 32.1637 7.41843 32.954C8.32161 33.7443 9.46828 34.2013 10.6675 34.2488C11.8666 34.2964 13.0459 33.9317 14.0088 33.2155C14.9718 32.4992 15.6603 31.4747 15.9596 30.3125H26.7904C27.0897 31.4747 27.7782 32.4992 28.7412 33.2155C29.7041 33.9317 30.8834 34.2964 32.0825 34.2488C33.2817 34.2013 34.4284 33.7443 35.3316 32.954C36.2347 32.1637 36.8399 31.0879 37.0462 29.9056C37.852 29.5419 38.5357 28.9534 39.0153 28.2107C39.4949 27.4681 39.75 26.6028 39.75 25.7188V24.8289C39.7498 23.4742 39.3304 22.1527 38.5492 21.0459C37.7681 19.9391 36.6636 19.1011 35.3872 18.647L31.4235 17.2374V17.1875H31.2844ZM14.6602 10.625H17.4375V17.1875H9.63337L10.9223 13.3183C11.1836 12.5337 11.6853 11.8513 12.3562 11.3678C13.0272 10.8844 13.8333 10.6245 14.6602 10.625ZM20.0625 10.625H22.1625C22.8763 10.6247 23.5768 10.8185 24.189 11.1857C24.8012 11.5528 25.302 12.0794 25.638 12.7093L28.0268 17.1875H20.0625V10.625ZM30.8329 19.8125L34.5079 21.1198C35.2736 21.3923 35.9362 21.8951 36.4048 22.5592C36.8733 23.2233 37.1249 24.0161 37.125 24.8289V25.7188C37.125 26.1781 36.9675 26.6007 36.705 26.9367C36.275 25.9275 35.5397 25.0783 34.6023 24.5084C33.6649 23.9386 32.5726 23.6767 31.4787 23.7595C30.3848 23.8423 29.3443 24.2657 28.5034 24.9703C27.6626 25.6748 27.0635 26.625 26.7904 27.6875H15.9596C15.6865 26.625 15.0874 25.6748 14.2466 24.9703C13.4057 24.2657 12.3652 23.8423 11.2713 23.7595C10.1774 23.6767 9.08508 23.9386 8.1477 24.5084C7.21031 25.0783 6.47498 25.9275 6.045 26.9367C5.77181 26.5896 5.62382 26.1605 5.625 25.7188V22.7971C5.625 21.6159 6.15 20.5396 6.99 19.8125H30.8329ZM8.25 29C8.25 28.3038 8.52656 27.6361 9.01884 27.1438C9.51113 26.6516 10.1788 26.375 10.875 26.375C11.5712 26.375 12.2389 26.6516 12.7312 27.1438C13.2234 27.6361 13.5 28.3038 13.5 29C13.5 29.6962 13.2234 30.3639 12.7312 30.8562C12.2389 31.3484 11.5712 31.625 10.875 31.625C10.1788 31.625 9.51113 31.3484 9.01884 30.8562C8.52656 30.3639 8.25 29.6962 8.25 29ZM31.875 26.375C32.5712 26.375 33.2389 26.6516 33.7312 27.1438C34.2234 27.6361 34.5 28.3038 34.5 29C34.5 29.6962 34.2234 30.3639 33.7312 30.8562C33.2389 31.3484 32.5712 31.625 31.875 31.625C31.1788 31.625 30.5111 31.3484 30.0188 30.8562C29.5266 30.3639 29.25 29.6962 29.25 29C29.25 28.3038 29.5266 27.6361 30.0188 27.1438C30.5111 26.6516 31.1788 26.375 31.875 26.375Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="value">{{ $data['total_car_listed'] ?? '0' }}</div>
                    </div>
                </div>
                <div class="card wallet-card referral">
                    <div class="card_title">Active Cars</div>
                    <div class="bottom">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                fill="none">
                                <path
                                    d="M15.0935 21.6559H6.56225C6.29007 21.6547 6.02109 21.5971 5.77231 21.4867C5.52353 21.3763 5.30035 21.2155 5.11685 21.0144C4.92979 20.8095 4.7874 20.5678 4.69872 20.3049C4.61003 20.0419 4.57699 19.7634 4.6017 19.487C4.81687 17.1219 5.54387 14.8318 6.7323 12.7757C7.92072 10.7195 9.54214 8.94644 11.4841 7.57937C11.7075 7.42217 11.9612 7.31318 12.229 7.25933C12.4968 7.20548 12.7729 7.20796 13.0397 7.2666C13.3065 7.32523 13.5582 7.43875 13.7787 7.59993C13.9993 7.76111 14.1839 7.96642 14.3208 8.20281L18.5765 15.5856C18.655 15.7356 18.6725 15.9101 18.6253 16.0727C18.5782 16.2352 18.47 16.3733 18.3235 16.458C18.1769 16.5427 18.0033 16.5675 17.8389 16.5272C17.6745 16.4869 17.532 16.3847 17.4412 16.2419L13.1838 8.85906C13.1382 8.77982 13.0766 8.71097 13.0029 8.65693C12.9292 8.60288 12.845 8.56484 12.7557 8.54522C12.6665 8.5256 12.5741 8.52485 12.4845 8.54302C12.3949 8.56118 12.3101 8.59786 12.2355 8.6507C10.4494 9.90854 8.95812 11.5398 7.86517 13.4313C6.77222 15.3229 6.10372 17.4295 5.906 19.6052C5.89759 19.7002 5.90899 19.7959 5.93949 19.8862C5.96999 19.9766 6.01892 20.0597 6.08318 20.1302C6.14344 20.1975 6.21729 20.2514 6.29986 20.2881C6.38243 20.3249 6.47186 20.3437 6.56225 20.3434H15.0935C15.2675 20.3434 15.4345 20.4126 15.5575 20.5356C15.6806 20.6587 15.7497 20.8256 15.7497 20.9997C15.7497 21.1737 15.6806 21.3407 15.5575 21.4637C15.4345 21.5868 15.2675 21.6559 15.0935 21.6559ZM37.406 19.487C37.1899 17.1212 36.4616 14.8307 35.2717 12.7745C34.0819 10.7183 32.4589 8.94561 30.5154 7.57937C30.292 7.42245 30.0385 7.31368 29.7708 7.25999C29.5032 7.20629 29.2273 7.20884 28.9607 7.26747C28.6941 7.32609 28.4426 7.43952 28.2222 7.60054C28.0018 7.76156 27.8173 7.96666 27.6804 8.20281L23.4229 15.5856C23.3445 15.7356 23.327 15.9101 23.3742 16.0727C23.4213 16.2352 23.5295 16.3733 23.676 16.458C23.8226 16.5427 23.9962 16.5675 24.1606 16.5272C24.325 16.4869 24.4675 16.3847 24.5583 16.2419L28.8157 8.85906C28.8612 8.77982 28.9229 8.71097 28.9966 8.65693C29.0703 8.60288 29.1545 8.56484 29.2438 8.54522C29.333 8.5256 29.4254 8.52485 29.515 8.54302C29.6046 8.56118 29.6894 8.59786 29.764 8.6507C31.5501 9.90854 33.0414 11.5398 34.1343 13.4313C35.2273 15.3229 35.8958 17.4295 36.0935 19.6052C36.1019 19.7002 36.0905 19.7959 36.06 19.8862C36.0295 19.9766 35.9806 20.0597 35.9163 20.1302C35.856 20.1975 35.7822 20.2514 35.6996 20.2881C35.6171 20.3249 35.5276 20.3437 35.4372 20.3434H26.906C26.7319 20.3434 26.565 20.4126 26.442 20.5356C26.3189 20.6587 26.2497 20.8256 26.2497 20.9997C26.2497 21.1737 26.3189 21.3407 26.442 21.4637C26.565 21.5868 26.7319 21.6559 26.906 21.6559H35.4372C35.7094 21.6547 35.9784 21.5971 36.2272 21.4867C36.476 21.3763 36.6991 21.2155 36.8826 21.0144C37.0712 20.8102 37.2151 20.5688 37.3052 20.3059C37.3953 20.0429 37.4296 19.764 37.406 19.487ZM24.5304 25.787C24.4433 25.6363 24.3 25.5262 24.1318 25.4812C23.9637 25.4361 23.7845 25.4597 23.6338 25.5467C23.483 25.6337 23.373 25.7771 23.3279 25.9452C23.2828 26.1133 23.3064 26.2925 23.3934 26.4433L27.6295 33.7818C27.6754 33.861 27.7042 33.9489 27.7141 34.0399C27.724 34.1308 27.7147 34.2229 27.6869 34.3101C27.6603 34.3969 27.6156 34.477 27.5556 34.5452C27.4956 34.6134 27.4218 34.668 27.3391 34.7055C25.3537 35.62 23.1938 36.0935 21.0079 36.0935C18.8221 36.0935 16.6622 35.62 14.6768 34.7055C14.5941 34.668 14.5203 34.6134 14.4603 34.5452C14.4003 34.477 14.3556 34.3969 14.329 34.3101C14.3012 34.2229 14.2919 34.1308 14.3018 34.0399C14.3117 33.9489 14.3405 33.861 14.3864 33.7818L18.6225 26.4433C18.7095 26.2925 18.7331 26.1133 18.688 25.9452C18.6429 25.7771 18.5329 25.6337 18.3821 25.5467C18.2314 25.4597 18.0522 25.4361 17.884 25.4812C17.7159 25.5262 17.5726 25.6363 17.4855 25.787L13.2412 33.1255C13.1044 33.3623 13.0184 33.6249 12.9887 33.8967C12.959 34.1684 12.9862 34.4434 13.0686 34.7041C13.1511 34.9648 13.2869 35.2055 13.4674 35.4108C13.648 35.6161 13.8693 35.7815 14.1173 35.8966C16.2755 36.891 18.6235 37.406 20.9997 37.406C23.376 37.406 25.724 36.891 27.8822 35.8966C28.1302 35.7815 28.3515 35.6161 28.5321 35.4108C28.7126 35.2055 28.8484 34.9648 28.9308 34.7041C29.0133 34.4434 29.0405 34.1684 29.0108 33.8967C28.9811 33.6249 28.8951 33.3623 28.7583 33.1255L24.5304 25.787ZM20.9997 22.3122C21.2593 22.3122 21.5131 22.2352 21.7289 22.091C21.9448 21.9468 22.113 21.7418 22.2123 21.502C22.3117 21.2621 22.3377 20.9982 22.287 20.7436C22.2364 20.489 22.1114 20.2552 21.9278 20.0716C21.7443 19.8881 21.5104 19.763 21.2558 19.7124C21.0012 19.6618 20.7373 19.6878 20.4975 19.7871C20.2576 19.8864 20.0527 20.0547 19.9084 20.2705C19.7642 20.4863 19.6872 20.7401 19.6872 20.9997C19.6872 21.3478 19.8255 21.6816 20.0717 21.9278C20.3178 22.1739 20.6516 22.3122 20.9997 22.3122Z"
                                    fill="#336AEA" stroke="#336AEA" />
                            </svg>
                        </div>
                        <div class="value">{{ $data['active_car'] ?? '0' }}</div>
                    </div>
                </div>
                <div class="card wallet-card tot_orders">
                    <div class="card_title">Order Completed</div>
                    <div class="bottom">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 42 42"
                                fill="none">
                                <path
                                    d="M21 4.375C16.5908 4.375 12.3621 6.12656 9.24435 9.24435C6.12656 12.3621 4.375 16.5908 4.375 21C4.375 25.4092 6.12656 29.6379 9.24435 32.7556C12.3621 35.8734 16.5908 37.625 21 37.625C21.3481 37.625 21.6819 37.7633 21.9281 38.0094C22.1742 38.2556 22.3125 38.5894 22.3125 38.9375C22.3125 39.2856 22.1742 39.6194 21.9281 39.8656C21.6819 40.1117 21.3481 40.25 21 40.25C10.3688 40.25 1.75 31.6313 1.75 21C1.75 10.3688 10.3688 1.75 21 1.75C31.6313 1.75 40.25 10.3688 40.25 21C40.25 21.3481 40.1117 21.6819 39.8656 21.9281C39.6194 22.1742 39.2856 22.3125 38.9375 22.3125C38.5894 22.3125 38.2556 22.1742 38.0094 21.9281C37.7633 21.6819 37.625 21.3481 37.625 21C37.625 16.5908 35.8734 12.3621 32.7556 9.24435C29.6379 6.12656 25.4092 4.375 21 4.375Z"
                                    fill="#336AEA" />
                                <path
                                    d="M24.0784 30.5892L30.6024 36.3887C30.68 36.4579 30.776 36.5032 30.8788 36.5191C30.9816 36.535 31.0868 36.5208 31.1817 36.4782C31.2766 36.4357 31.3571 36.3666 31.4136 36.2793C31.4702 36.192 31.5002 36.0902 31.5002 35.9862V31.4992H38.9377C39.2858 31.4992 39.6196 31.3609 39.8657 31.1148C40.1119 30.8686 40.2502 30.5348 40.2502 30.1867C40.2502 29.8386 40.1119 29.5047 39.8657 29.2586C39.6196 29.0125 39.2858 28.8742 38.9377 28.8742H31.5002V24.3872C31.5002 24.2832 31.4702 24.1814 31.4136 24.0941C31.3571 24.0068 31.2766 23.9377 31.1817 23.8951C31.0868 23.8526 30.9816 23.8384 30.8788 23.8543C30.776 23.8702 30.68 23.9155 30.6024 23.9847L24.0784 29.7842C24.0214 29.8346 23.9757 29.8966 23.9445 29.9659C23.9132 30.0353 23.897 30.1106 23.897 30.1867C23.897 30.2628 23.9132 30.338 23.9445 30.4074C23.9757 30.4768 24.0214 30.5388 24.0784 30.5892ZM30.2402 16.2392C30.362 16.1174 30.4586 15.9728 30.5245 15.8136C30.5904 15.6545 30.6243 15.4839 30.6243 15.3117C30.6243 15.1394 30.5904 14.9689 30.5245 14.8097C30.4586 14.6506 30.362 14.506 30.2402 14.3842C30.1184 14.2624 29.9738 14.1658 29.8146 14.0998C29.6555 14.0339 29.4849 14 29.3127 14C29.1404 14 28.9698 14.0339 28.8107 14.0998C28.6516 14.1658 28.507 14.2624 28.3852 14.3842L17.9377 24.8299L13.6152 20.5092C13.4934 20.3874 13.3488 20.2908 13.1896 20.2248C13.0305 20.1589 12.8599 20.125 12.6877 20.125C12.5154 20.125 12.3448 20.1589 12.1857 20.2248C12.0266 20.2908 11.882 20.3874 11.7602 20.5092C11.6384 20.631 11.5417 20.7756 11.4758 20.9347C11.4099 21.0939 11.376 21.2644 11.376 21.4367C11.376 21.6089 11.4099 21.7795 11.4758 21.9386C11.5417 22.0978 11.6384 22.2424 11.7602 22.3642L17.0102 27.6142C17.1319 27.7361 17.2765 27.8328 17.4356 27.8988C17.5948 27.9648 17.7654 27.9988 17.9377 27.9988C18.1099 27.9988 18.2805 27.9648 18.4397 27.8988C18.5988 27.8328 18.7434 27.7361 18.8652 27.6142L30.2402 16.2392Z"
                                    fill="#336AEA" />
                            </svg>
                        </div>
                        <div class="value">{{ $data['completed_order'] ?? '0' }}</div>
                    </div>
                </div>
            </div>

            {{-- <div class="analyticsGraph">
			<div class="left">
				<div class="leftTop">
					<p>
						Drivers
						<svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
							<path d="M32.0985 17.6333L31.7376 17.504L28.6808 11.7728C28.1067 10.6958 27.2506 9.79508 26.2041 9.167C25.1576 8.53891 23.9601 8.2071 22.7396 8.20703H15.0424C13.6289 8.20697 12.2513 8.65175 11.1047 9.47834C9.95808 10.3049 9.10071 11.4714 8.65406 12.8124L7.19703 17.1835C5.97634 17.698 4.93454 18.5612 4.20206 19.6649C3.46958 20.7687 3.07896 22.064 3.0791 23.3887V26.3862C3.0791 28.2984 4.21833 29.9413 5.85311 30.6819C6.06482 31.8949 6.6857 32.9987 7.61235 33.8095C8.539 34.6203 9.71547 35.0892 10.9458 35.138C12.1761 35.1868 13.3861 34.8126 14.374 34.0778C15.362 33.3429 16.0684 32.2917 16.3755 31.0994H27.4877C27.7948 32.2917 28.5012 33.3429 29.4892 34.0778C30.4772 34.8126 31.6871 35.1868 32.9174 35.138C34.1477 35.0892 35.3242 34.6203 36.2509 33.8095C37.1775 32.9987 37.7984 31.8949 38.0101 30.6819C38.8368 30.3087 39.5383 29.7049 40.0303 28.943C40.5224 28.181 40.7841 27.2933 40.7841 26.3862V25.4732C40.7839 24.0833 40.3536 22.7275 39.5521 21.5919C38.7507 20.4564 37.6175 19.5966 36.308 19.1307L32.2412 17.6845V17.6333H32.0985ZM15.0424 10.9002H17.8918V17.6333H9.88486L11.2072 13.6635C11.4753 12.8585 11.9901 12.1584 12.6785 11.6624C13.3668 11.1664 14.1939 10.8998 15.0424 10.9002ZM20.585 10.9002H22.7396C23.4719 10.9 24.1906 11.0988 24.8187 11.4755C25.4468 11.8522 25.9607 12.3925 26.3054 13.0387L28.7562 17.6333H20.585V10.9002ZM31.6353 20.3265L35.4058 21.6677C36.1914 21.9474 36.8712 22.4632 37.3519 23.1446C37.8327 23.8259 38.0908 24.6394 38.0909 25.4732V26.3862C38.0909 26.8575 37.9293 27.2912 37.66 27.6359C37.2188 26.6004 36.4644 25.7292 35.5026 25.1445C34.5409 24.5598 33.4202 24.2911 32.2978 24.3761C31.1755 24.461 30.108 24.8955 29.2453 25.6183C28.3826 26.3411 27.7679 27.3161 27.4877 28.4061H16.3755C16.0953 27.3161 15.4807 26.3411 14.6179 25.6183C13.7552 24.8955 12.6877 24.461 11.5654 24.3761C10.4431 24.2911 9.32232 24.5598 8.36057 25.1445C7.39882 25.7292 6.64439 26.6004 6.20323 27.6359C5.92294 27.2798 5.7711 26.8394 5.77232 26.3862V23.3887C5.77232 22.1767 6.31096 21.0725 7.17279 20.3265H31.6353ZM8.46553 29.7528C8.46553 29.0385 8.74928 28.3534 9.25436 27.8484C9.75943 27.3433 10.4445 27.0595 11.1587 27.0595C11.873 27.0595 12.5581 27.3433 13.0631 27.8484C13.5682 28.3534 13.852 29.0385 13.852 29.7528C13.852 30.467 13.5682 31.1521 13.0631 31.6571C12.5581 32.1622 11.873 32.446 11.1587 32.446C10.4445 32.446 9.75943 32.1622 9.25436 31.6571C8.74928 31.1521 8.46553 30.467 8.46553 29.7528ZM32.7045 27.0595C33.4188 27.0595 34.1038 27.3433 34.6089 27.8484C35.1139 28.3534 35.3977 29.0385 35.3977 29.7528C35.3977 30.467 35.1139 31.1521 34.6089 31.6571C34.1038 32.1622 33.4188 32.446 32.7045 32.446C31.9902 32.446 31.3052 32.1622 30.8001 31.6571C30.295 31.1521 30.0113 30.467 30.0113 29.7528C30.0113 29.0385 30.295 28.3534 30.8001 27.8484C31.3052 27.3433 31.9902 27.0595 32.7045 27.0595Z" fill="#336AEA"/>
						</svg>
					</p>
					<p>
						Owners
						<svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 44 44" fill="none">
							<path d="M32.5438 17.6333L32.1829 17.504L29.1261 11.7728C28.552 10.6958 27.6959 9.79508 26.6494 9.167C25.6029 8.53891 24.4054 8.2071 23.1849 8.20703H15.4877C14.0742 8.20697 12.6966 8.65175 11.55 9.47834C10.4034 10.3049 9.54603 11.4714 9.09937 12.8124L7.64234 17.1835C6.42165 17.698 5.37985 18.5612 4.64737 19.6649C3.91489 20.7687 3.52427 22.064 3.52441 23.3887V26.3862C3.52441 28.2984 4.66364 29.9413 6.29843 30.6819C6.51013 31.8949 7.13102 32.9987 8.05766 33.8095C8.98431 34.6203 10.1608 35.0892 11.3911 35.138C12.6215 35.1868 13.8314 34.8126 14.8193 34.0778C15.8073 33.3429 16.5137 32.2917 16.8208 31.0994H27.933C28.2402 32.2917 28.9465 33.3429 29.9345 34.0778C30.9225 34.8126 32.1324 35.1868 33.3627 35.138C34.5931 35.0892 35.7695 34.6203 36.6962 33.8095C37.6228 32.9987 38.2437 31.8949 38.4554 30.6819C39.2821 30.3087 39.9836 29.7049 40.4756 28.943C40.9677 28.181 41.2294 27.2933 41.2294 26.3862V25.4732C41.2292 24.0833 40.7989 22.7275 39.9975 21.5919C39.196 20.4564 38.0628 19.5966 36.7533 19.1307L32.6865 17.6845V17.6333H32.5438ZM15.4877 10.9002H18.3371V17.6333H10.3302L11.6525 13.6635C11.9206 12.8585 12.4354 12.1584 13.1238 11.6624C13.8122 11.1664 14.6392 10.8998 15.4877 10.9002ZM21.0303 10.9002H23.1849C23.9173 10.9 24.6359 11.0988 25.264 11.4755C25.8921 11.8522 26.406 12.3925 26.7507 13.0387L29.2015 17.6333H21.0303V10.9002ZM32.0806 20.3265L35.8511 21.6677C36.6367 21.9474 37.3165 22.4632 37.7972 23.1446C38.278 23.8259 38.5361 24.6394 38.5362 25.4732V26.3862C38.5362 26.8575 38.3746 27.2912 38.1053 27.6359C37.6641 26.6004 36.9097 25.7292 35.948 25.1445C34.9862 24.5598 33.8655 24.2911 32.7432 24.3761C31.6208 24.461 30.5533 24.8955 29.6906 25.6183C28.8279 26.3411 28.2132 27.3161 27.933 28.4061H16.8208C16.5406 27.3161 15.926 26.3411 15.0632 25.6183C14.2005 24.8955 13.133 24.461 12.0107 24.3761C10.8884 24.2911 9.76763 24.5598 8.80588 25.1445C7.84413 25.7292 7.0897 26.6004 6.64854 27.6359C6.36825 27.2798 6.21642 26.8394 6.21763 26.3862V23.3887C6.21763 22.1767 6.75627 21.0725 7.6181 20.3265H32.0806ZM8.91084 29.7528C8.91084 29.0385 9.19459 28.3534 9.69967 27.8484C10.2047 27.3433 10.8898 27.0595 11.6041 27.0595C12.3183 27.0595 13.0034 27.3433 13.5084 27.8484C14.0135 28.3534 14.2973 29.0385 14.2973 29.7528C14.2973 30.467 14.0135 31.1521 13.5084 31.6571C13.0034 32.1622 12.3183 32.446 11.6041 32.446C10.8898 32.446 10.2047 32.1622 9.69967 31.6571C9.19459 31.1521 8.91084 30.467 8.91084 29.7528ZM33.1498 27.0595C33.8641 27.0595 34.5491 27.3433 35.0542 27.8484C35.5592 28.3534 35.843 29.0385 35.843 29.7528C35.843 30.467 35.5592 31.1521 35.0542 31.6571C34.5491 32.1622 33.8641 32.446 33.1498 32.446C32.4355 32.446 31.7505 32.1622 31.2454 31.6571C30.7403 31.1521 30.4566 30.467 30.4566 29.7528C30.4566 29.0385 30.7403 28.3534 31.2454 27.8484C31.7505 27.3433 32.4355 27.0595 33.1498 27.0595Z" fill="#F2383A"/>
						</svg>
					</p>
					<select name="" id="">
						<option value="">Week</option>
						<option value="">Month</option>
						<option value="">Year</option>
					</select>
				</div>
				<div class="bottom">
					<div class="lines">
						<div class="bgLines">
							<div></div>
							<div></div>
							<div></div>
							<div></div>
							<div></div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
						<div class="lineRow">
							<div class="line blue"></div>
							<div class="line red"></div>
							<div class="number">
								01
							</div>
						</div>
					</div>
					<div class="linesBottom">
						<div class="p">
							<div></div>
							<p>Last 6 Days</p>
						</div>
						<div class="p">
							<div></div>
							<p>Last Week</p>
						</div>
					</div>
				</div>
			</div>
			<div class="right">
				<div class="rightTop">
					<h2>Status</h2>
				</div>
				<div class="main">
					<div class="mainCircle black">
						<svg style="    top: -4px;
						right: -4px;" xmlns="http://www.w3.org/2000/svg" width="135" height="144" viewBox="0 0 138 146" fill="none">
							<path d="M64.8532 1C104.644 1 136.9 33.2565 136.9 73.0469C136.9 112.837 104.644 145.094 64.8532 145.094C37.6642 145.094 13.9928 130.033 1.72656 107.799" stroke="#141F2B" stroke-width="1.69522"/>
						  </svg>
						<div class="circle">
							<h2>
								259
							</h2>
							<p>Order
								Completed</p>
						</div>
					</div>
					<div class="mainCircle blue">
						<svg style="    top: -7px;
						right: -7px;" xmlns="http://www.w3.org/2000/svg" width="219" height="234" viewBox="0 0 223 238" fill="none">
							<path d="M104.184 2.14062C168.89 2.14062 221.344 54.5952 221.344 119.301C221.344 184.007 168.89 236.462 104.184 236.462C59.97 236.462 21.4763 211.97 1.5293 175.814" stroke="#336AEA" stroke-width="2.75672"/>
						  </svg>
						<div class="circle">
							<h2>
								259
							</h2>
							<p>Order
								Completed</p>
						</div>
					</div>
					<div class="mainCircle red">
						<svg style="top: -5px;
						right: -5px;" xmlns="http://www.w3.org/2000/svg" width="159" height="169" viewBox="0 0 162 172" fill="none">
							<path d="M75.9563 1.08398C122.878 1.08398 160.915 39.1212 160.915 86.0425C160.915 132.964 122.878 171.001 75.9563 171.001C43.8947 171.001 15.9811 153.241 1.5166 127.022" stroke="#F2383A" stroke-width="1.99902"/>
						  </svg>
						<div class="circle">
							<h2>
								259
							</h2>
							<p>Order
								Completed</p>
						</div>
					</div>
				</div>
			</div>
		</div> --}}

            <div class="orders">
                <div class="top_row card_top_row">
                    <div class="title">
                        Transactions
                    </div>
                </div>
                <div id="tm_datatable_wrapper" class="dataTables_wrapper no-footer">
                    <table class="mobiletable main_table orders_table  tm_datatable">
                        <?php
                        $index = 0;
                        ?>
                        <thead class="tableHead">
                            <th>Car NAME</th>
                            <th>Amount</th>
                        </thead>
                        <tbody class="tableBody">
                            @foreach ($data['trans'] as $key => $tran)
                                @php
                                    $index += 1;
                                @endphp
                                <tr class="row ">
                                    @php
                                        $amount = $tran->amount;
                                        $p = $amount >= 0;
                                        $c = $p ? 'green' : 'red';
                                        // $tenPercent = $amount * 0.1;
                                    @endphp
                                    <td>{{ $p ? '+' : '-' }}${{ number_format(abs($amount)) }}</td>
                                    <td class="numbers" onclick="OpenDetailsMb('DetailsMb{{ $index }}', true)">
                                        {{ $tran->user->getFullName() }}
                                        <img src="{{ asset('img/tdRightArrowMb.png') }}" class="tdRightArrowMb" alt="">
                                    </td>
                                    <div class="DetailsMb DetailsMb{{ $index }}">
                                        <div class="top">
                                            <img src="{{ asset('img/tdDetailsArrow.png') }}" class="closeDetailsMb"
                                                alt="" onclick="OpenDetailsMb('DetailsMb{{ $index }}', false)">
                                            <h2>Transaction Details</h2>
                                        </div>
                                        
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Payment ID</h2>
                                            </div>
                                            <div class=" face_row right">
                                                <p>#{{ $key + 1 }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Payment Method</h2>
                                            </div>
                                            <div class=" face_row right">
                                                <p>Bank Transfer</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Amount</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $p ? '+' : '-' }}${{ number_format(abs($amount)) }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Send by</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $tran->user->getFullName() }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Send to</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $tran->getSenderName->firstname ?? '' }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Date</h2>
                                            </div>
                                            <div class="right">
                                                <p>{{ $tran->getDate('F d, Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="InnerRow">
                                            <div class="left">
                                                <h2>Status</h2>
                                            </div>
                                            <div class="right">
                                                <p> @if ($tran->status == 'pending')
                                                    Pending
                                                @else
                                                    Approved
                                                @endif</p>
                                            </div>
                                        </div>
                                    </div>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <table class="orders_table main_table tm_table dataTable no-footer tm_datatable" id="tm_datatable"
                        aria-describedby="tm_datatable_info">
                        <thead class="table_head">
                            <tr>
                                <th>
                                    Payment ID</th>
                                <th>
                                    Payment Method</th>
                                <th>
                                    Amount</th>
                                <th>
                                    Send by</th>
                                <th>Send to</th>
                                {{-- <th>Invoice Date</th>
								<th>Due Date
								</th> --}}
                                <th>Date
                                </th>
                                <th>Status
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            @if (count($data['trans']) > 0)
                                @foreach ($data['trans'] as $key => $tran)
                                    <tr class="red odd">
                                        <td>#{{ $key + 1 }}</td>
                                        <td>Bank Transfer</td>
                                        @php
                                            $amount = $tran->amount;
                                            $p = $amount >= 0;
                                            $c = $p ? 'green' : 'red';
											// $tenPercent = $amount * 0.1;
                                        @endphp
                                        <td>{{ $p ? '+' : '-' }}${{ number_format(abs($amount)) }}</td>
                                        <td>{{ $tran->user->getFullName() }}</td>
                                        <td>{{ $tran->getSenderName->firstname ?? '' }}</td>
                                        {{-- <td>March 16, 2023</td>
										<td>March 16, 2023</td> --}}
                                        <td>{{ $tran->getDate('F d, Y') }}</td>
                                        <td>
                                            @if ($tran->status == 'pending')
                                                Pending
                                            @else
                                                Approved
                                            @endif
                                        </td>
                                        {{-- <td style="display : table-cell" class="actions_column">
											<div class="d-flex justify-center">

												<a href="javascript:void(0)" class="view" data-bs-toggle="offcanvas"
													data-bs-target="#offcanvasowner_1" aria-controls="offcanvasRight">
													<svg width="20" height="20" viewBox="0 0 20 20"
														fill="none" xmlns="http://www.w3.org/2000/svg">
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

											</div>

										</td> --}}

                                    </tr>
                                @endforeach
                            @endif

                        </tbody>
                    </table>

                </div>
            </div>

        </div>
        <script>
            var transfer_code = false;

            function toggle_withdraw() {
                document.querySelector('.popup.withdraw_popup').classList.toggle('active');
            }

            function toggle_otp() {
                document.querySelector('.popup.otp_popup').classList.toggle('active');
            }

            function validate_withdraw(el) {
                if (el.classList.contains('disabled')) {
                    return;
                }
                var amount = document.querySelector('#withdraw_form #amount').value;
                if (amount > 100) {
                    notifier.alert('You do not have sufficient funds.');
                    return;
                }
                if (!amount || amount == 0) {
                    notifier.alert('Please enter an amount.');
                    return;
                }
                // document.querySelector('#withdraw_form').submit();
                el.classList.add('disabled');
                notifier.info('Please wait....');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "kziCgP8fYKgLhyEUygxj5LtV1mUA67sBoa2t8r5N"
                    }
                });
                $.ajax({
                    type: "POST",
                    url: 'https://clutch.sn66.me/paystack/withdraw',
                    data: {
                        'amount': amount,
                    },
                    success: function(response) {
                        json = JSON.parse(response);
                        console.log(json);
                        toggle_withdraw();
                        el.classList.remove('disabled');
                        if (json.status) {
                            notifier.info(json.message);
                            toggle_otp();
                            transfer_code = json.data.transfer_code;
                        } else {
                            notifier.alert(json.message);
                        }
                        if (json.redirect) {
                            setTimeout(() => {
                                window.location = json.redirect;
                            }, 5000);
                        }
                    },
                    error: function(error) {
                        console.error(error);
                    },
                });
            }

            function finalize_withdraw(el) {
                if (el.classList.contains('disabled')) {
                    return;
                }
                var otp = document.querySelector('#otp_form #otp').value;
                if (!otp) {
                    notifier.alert('Please enter the OTP.');
                    return;
                }

                el.classList.add('disabled');
                notifier.info('Please wait....');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "kziCgP8fYKgLhyEUygxj5LtV1mUA67sBoa2t8r5N"
                    }
                });
                $.ajax({
                    type: "POST",
                    url: 'https://clutch.sn66.me/paystack/withdraw/finalize',
                    data: {
                        otp: otp,
                        transfer_code: transfer_code
                    },
                    success: function(response) {
                        json = JSON.parse(response);
                        console.log(json);
                        toggle_otp();
                        el.classList.remove('disabled');
                        if (json.status) {
                            notifier.info(json.message);
                            // do whatever else necessary
                        } else {
                            notifier.alert(json.message);
                        }
                    },
                    error: function(error) {
                        console.error(error);
                    },
                });
            }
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
    </article>
@endsection
