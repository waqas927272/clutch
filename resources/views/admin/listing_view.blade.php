@extends('layouts.admin')

@section('content')
    <style>
        .listing-view {
            display: flex;
            flex-direction: column;
        }

        .car-img {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .listing-view .listing-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            margin-top: 28px;
        }

        a.download.reject {
            width: max-content;
            height: 40px;
            display: flex;
            align-items: center;
            background: #336AEA;
            color: white;
            box-sizing: border-box;
            border: 0;
            padding: 10px 10px;
            color: #fff;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            border-radius: 10px;
            border: 1px solid #336AEA;
            font-size: 15px;
            font-weight: 500;
        }

        .listingInfoBottom .pickup-box .buttons .reject {
            background: #336AEA;
            color: white;
            border: 0;
            padding: 10px 30px;
            color: #fff;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            border-radius: 10px;
            border: 1px solid #336AEA;
            font-size: 16px;
            font-weight: 500;

        }

        .listing-view .listing-buttons:nth-child(1) .button.back-button {
            display: flex;
            width: 150px;
            height: 48px;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid #336AEA;
            background: #FFF;
            color: #336AEA;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 26.709px;
        }

        .listing-view .listing-buttons .button.button_primary {
            border-radius: 10px;
            color: #FFF;
            border: 1px solid #FFF;
            background: #336AEA !important;
        }

        .listing-info .info-content .content-right .plans .buttons.d-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .listing-info .info-content .content-right .plans .buttons.d-flex a {
            display: flex;
            width: 150px;
            height: 48px;
            padding: 10px 30px;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid #336AEA;
            background: #336AEA;
            color: #fff;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 26.709px;
        }

        .listing-info {
            width: 100%;
            height: 100%;
            padding: 0;
            border-radius: 18px;
            border: 1px solid rgba(179, 182, 218, 0.50);
            background: #FFF;
            display: flex;
            flex-direction: column;

        }

        .listing-info .heading {
            border-bottom: 1px solid #E0E0E0;
            padding: 24px 36px 8px 36px;
            margin: 0px 5px;
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: 26px;
            /* 130% */
            letter-spacing: -0.2px;
        }

        .listing-info .info-content {
            padding: 24px 31px 31px 31px;
            display: flex;
            gap: 12px;
        }

        .listing-info .info-content .content-left,
        .listing-info .info-content .content-right {
            width: 50%;
            height: auto;
        }

        .listing-info .info-content .content-left,
        .listing-info .info-content .content-right {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .listing-info .info-content .content-left .pickup-box {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            border: 1px solid rgba(179, 182, 218, 0.50);
            background: #FFF;
        }

        .listing-info .info-content .content-left .pickup-box .pickup-box-top {
            padding: 24px 21px 14px 21px;
            border-bottom: 1px solid #E0E0E0;
            margin: 0px 5px;
        }

        .listing-info .info-content .content-left .pickup-box .pickup-box-top h2 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .listing-info .info-content .content-left .pickup-box .pickup-box-bottom {
            padding: 24px 25px 44px 24px;
        }

        .listing-info .info-content .content-left .pickup-box .pickup-box-bottom h3 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 32.051px;
            /* 200.316% */
        }

        .listing-info .info-content .content-left .select-box h3 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 32.051px;
            /* 200.316% */
        }

        .listing-info .info-content .content-left .pickup-box .pickup-box-bottom input {
            border: none;
            border-radius: none;
            border-bottom: 1px solid #E0E0E0;
            color: #336AEA;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            height: 46px;
            width: 100%;
            background: #fff;
        }

        .listing-info .info-content .content-left .InformationInputs {
            padding-bottom: 32px;
        }

        .listing-info .info-content .content-left .InformationInputs .pickup-box-bottom {
            padding-bottom: 6px;
        }

        .listing-info .info-content .content-left .InformationInputs .inputBoxes {
            display: flex;
            gap: 23px;
        }

        .listing-info .info-content .content-left .InformationInputs .inputBoxes .pickup-box-bottom {
            width: 311px;
        }

        .listing-info .info-content .content-left .InformationInputs .inputBoxes .pickup-box-bottom:nth-child(1) {
            padding-right: 0;
        }

        .listing-info .info-content .content-left .InformationInputs .inputBoxes .pickup-box-bottom:nth-child(2) {
            padding-left: 0;
        }

        .listing-info .info-content .content-left .InformationInputs .DescriptionBox {
            padding-top: 24px;
            margin-top: 42px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-left: 28px;
            border-top: 1px solid #E0E0E0;
        }

        .listing-info .info-content .content-left .InformationInputs .input {
            display: flex;
            flex-direction: column;
        }

        .listing-info .info-content .content-left .InformationInputs .input label {
            font-size: 16px;
            font-weight: 500;
            color: #8F92A1;
            margin-bottom: 14px;
            line-height: 19px;
        }

        .listing-info .info-content .content-left .InformationInputs .input textarea {
            width: calc(100% - 28px);
            line-height: 22px;
            font-family: 'Rubik', sans-serif;
            height: 66px;
            font-size: 16px;
        }

        .listing-info .info-content .content-left .InformationInputs .addDescription.input textarea {
            color: #336AEA;
            border-bottom: 1px solid #B3B6DA;
            padding: 12px 24px;
            height: 98px;
        }

        .listing-info .info-content .content-left .InformationInputs .addDescription.input textarea::placeholder {
            color: #336AEA;
        }

        .listing-info .info-content .content-left .InformationInputs .addDescription.input label {
            color: #141F2B;
            line-height: 32.051px;
            margin-bottom: 4px;
        }

        .listing-info .info-content .content-left .uploadsImages .imgs {
            flex-wrap: wrap;
            padding: 24px 0px 28px 0px;
            display: flex;
            row-gap: 24px;
            border-top: 1px solid #E0E0E0;
            justify-content: center;
            column-gap: 16px;
        }

        .listing-info .info-content .content-left .uploadsImages .imgs img {
            width: 206px;
            height: 229px;
            border-radius: 10px;
            border: 1px solid #B3B6DA;
        }




        /* RIGHT SECTION ================================>>>>>>> */

        .listing-info .info-content .content-right .plans {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            border: 1px solid rgba(179, 182, 218, 0.50);
            background: #FFF;
        }

        .listing-info .info-content .content-right .plans .plans-top {
            padding: 24px 21px 14px 21px;
            border-bottom: 1px solid #E0E0E0;
            margin: 0px 5px;
        }

        .listing-info .info-content .content-right .plans .plans-top h1,
        .listing-info .info-content .content-right .plans .plans-top h2 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .listing-info .info-content .content-right .plans .plans-top h1 {
            font-size: 24px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 0px 24px 0px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan {
            border-radius: 18px;
            border: 1px solid rgba(179, 182, 218, 0.50);
            background: rgba(51, 106, 234, 0.10);
            width: 524px;
            height: 369px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-top {
            padding: 24px 15px 12px 15px;
            margin: 0px 5px;
            border-bottom: 1px solid #E0E0E0;
            margin: 0px 5px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-top input {
            width: 20px;
            height: 20px;
        }


        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-top h3 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 18px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom {
            padding: 8px 23px 14px 23px;
            display: flex;
            flex-direction: column;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-content {
            display: flex;
            flex-direction: column;
            padding: 0 23px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-content p,
        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-content ul li {
            color: #8F92A1;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 22px;
            /* 137.5% */
            letter-spacing: 1px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-content ul li {
            margin-left: 24px;
            list-style: disc;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-content b {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 22px;
            letter-spacing: 1px;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-extras {
            margin-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-extras p {
            font-size: 16px;
            font-weight: 600;
            display: flex;
            gap: 6px;
            align-items: center;
            color: #336AEA;
            font-family: 'Rubik', sans-serif;
        }

        .listing-info .info-content .content-right .plans .plans-bottom .premium-plan .premium-bottom .premium-extras h2 {
            font-size: 20px;
            font-weight: 600;
            color: #336AEA;
            font-family: 'Rubik', sans-serif;
        }

        .listing-info .info-content .content-right .plans .plansBottom {
            padding-left: 29px;
            padding-right: 33px;
            display: flex;
            flex-direction: column;
            padding-bottom: 32px;
            gap: 12px;
        }

        .listing-info .info-content .content-right .plans .plansBottom p {
            color: #8F92A1;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            line-height: 22px;
            letter-spacing: 1px;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputBox {
            width: 100%;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputBox label {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-weight: 500;
            line-height: 32.051px;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputBox input {
            height: 46px;
            width: 100%;
            padding-left: 18px;
            border-bottom: 1px solid #B3B6DA;
            font-size: 16px;
            color: #336AEA;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputBox span {
            color: #8F92A1;
            margin-left: 18px;
            font-family: 'Rubik', sans-serif;
            font-size: 12px;
            margin-top: 6px;
            letter-spacing: 1px;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputs {
            display: flex;
            gap: 26px;
        }

        .listing-info .info-content .content-right .plans .plansBottom .plansInputs .plansInputBox {
            width: 311px;
        }

        .listing-info .info-content .content-right .plans.payment .plans-top .input {
            align-items: center;
            gap: 16px;
            display: flex
        }

        .listing-info .info-content .content-right .plans.payment .plans-top .input input {
            width: 20px;
            height: 20px !important;
        }

        .listing-info .info-content .content-right .plans.payment .plans-top-Main {
            padding: 20px 0 12px 31px;
            border-bottom: 1px solid #E0E0E0;
        }

        .listing-info .info-content .content-right .plans.payment .plans-top-Main h1 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 24px;
            font-style: normal;
            font-weight: 600;
            line-height: 26px;
        }

        .listing-info .info-content .content-right .plans.payment .plans-top {
            margin-bottom: 36px;
        }

        .listing-info .info-content .content-right .plans.payment input {
            height: 62px !important;
        }

        .listing-info .info-content .content-right .plans.payment .cardNumber {
            gap: 20px;
            display: flex;
            flex-direction: column;
        }

        .listing-info .info-content .content-right .plans.payment .cardNumber span {
            margin-left: 0;
            margin-top: 0;
            line-height: 10px;
        }

        .listing-info .info-content .content-right .plans.payment .cardNumber label {
            line-height: 11px;
        }

        .listing-info .info-content .content-right .plans.payment .cardNumber input {
            background: #F9FBFC;
            padding-left: 68px;
        }

        .listing-info .info-content .content-right .plans.payment .exDate input {
            width: 142px;
        }

        .listing-info .info-content .content-right .plans.payment .exDate p {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-weight: 600;
            line-height: 32.051px;
        }

        .listing-info .info-content .content-right .plans.payment .plansInputs .plansInputBox {
            display: flex;
            flex-direction: column;
        }

        .listing-info .info-content .content-right .plans.payment .plansInputs span {
            margin-left: 0;
        }

        .listing-info .info-content .content-right .plans.payment .exDate {
            display: flex;
            align-items: center;
            flex-direction: row !important;
            gap: 16px;
        }

        .listingInfoBottom .pickup-box img {
            width: 450px;
            height: 291px;
            margin: auto;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .listingInfoBottom .pickup-box .buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 34px;
        }

        .listingInfoBottom .pickup-box .buttons button {
            padding: 10px 30px;
            color: #336AEA;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            border-radius: 10px;
            border: 1px solid #336AEA;
            font-size: 16px;
            font-weight: 500;
            line-height: 26.709px;
            /* 166.93% */
        }

        .listingInfoBottom .pickup-box .buttons button.accept {
            background: #336AEA;
            color: white;
            border: 0;
        }

        .listingInfoBottom .info-content .pickup-box {
            display: flex;
            flex-direction: column;
            border-radius: 18px;
            border: 1px solid rgba(179, 182, 218, 0.50);
            padding-bottom: 32px;
            background: #FFF;
        }

        .listingInfoBottom .info-content .pickup-box .pickup-box-top {
            padding: 24px 21px 14px 21px;
            border-bottom: 1px solid #E0E0E0;
            margin: 0px 5px;
        }

        .listingInfoBottom .info-content .pickup-box .pickup-box-top h2 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }

        .listingInfoBottom .content-right .pickup-box-bottom,
        .listingInfoBottom .info-content .pickup-box .pickup-box-bottom {
            padding: 24px 25px 24px 24px !important;
        }

        .listingInfoBottom .info-content .pickup-box .pickup-box-bottom h3 {
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 32.051px;
        }

        .listingInfoBottom .info-content .pickup-box .pickup-box-bottom input {
            border: none;
            border-radius: none;
            border-bottom: 1px solid #E0E0E0;
            color: #336AEA;
            font-family: 'Rubik', sans-serif;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            height: 46px;
            width: 100%;
            background: #fff;
        }


        .payment .buttons button {
            padding: 10px 30px;
            color: #336AEA;
            text-align: center;
            font-family: 'Rubik', sans-serif;
            border-radius: 10px;
            border: 1px solid #336AEA;
            font-size: 16px;
            font-weight: 500;
            line-height: 26.709px;
            /* 166.93% */
        }

        .payment .buttons button.accept {
            background: #336AEA;
            color: white;
            border: 0;
        }

        .select-box::after {
            background-image: none;
        }

        @media screen and (max-width: 900px) {

            .listingInfoBottom .pickup-box .buttons button.accept,
            .listingInfoBottom .pickup-box .buttons .reject,
            .payment .buttons button,
            .listing-info .info-content .content-right .plans .buttons.d-flex a {
                height: 40px;
                padding: 10px 20px;
                width: max-content;
                display: flex;
                align-items: center;
            }
        }

        @media screen and (max-width: 1169px) {
            article {
                padding-top: 120px !important;
            }
        }

        @media screen and (max-width: 768px) {
            article {
                padding-top: 60px !important;
                padding-bottom: 70px !important;
            }

            .listing-view {
                padding: 0px !important;
            }

            .listing-info {
                border-radius: 0px;
                margin-bottom: 20px;
            }

            .listing-info .info-content {
                padding: 24px 20px 31px 20px;
                display: flex;
                gap: 12px;
            }

            .listingInfoBottom .info-content .pickup-box,
            .listing-info .info-content .content-right .plans,
            .listing-info .info-content .content-left .pickup-box {
                border-radius: 0px !important;
            }

            .listing-info .heading {
                background: #336AEA;
                margin: 0px !important;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 12px !important;
                border: none !important;
                color: #fff !important;

            }

            .listing-info .info-content {
                flex-direction: column;
            }

            .listing-info .info-content .content-left,
            .listing-info .info-content .content-right {
                width: 100%;
                height: auto;
            }

            .listing-info .info-content .content-left .uploadsImages .imgs img {
                width: 100%;
                height: 230px;
                border-radius: 0px;
                border: 1px solid #B3B6DA;
            }

            a.download.reject,
            .listingInfoBottom .pickup-box .buttons button.accept,
            .listingInfoBottom .pickup-box .buttons .reject,
            .payment .buttons button,
            .listing-info .info-content .content-right .plans .buttons.d-flex a,
            .listingInfoBottom .info-content .pickup-box .pickup-box-bottom input,
            .listing-view .listing-buttons:nth-child(1) .button.back-button,
            .listing-info .info-content .content-left .pickup-box .pickup-box-bottom input,
            .listing-info .info-content .content-left .InformationInputs .addDescription.input textarea,
            .listing-info .info-content .content-right .plans .plansBottom .plansInputBox input {
                border-radius: 0px !important;
            }

            .listingInfoBottom .pickup-box .buttons {
                padding: 0 20px;
            }
        }
    </style>

    <article>
        <div class="container-fluid page listing-view">
            <div class="listing-buttons">
                <a href="{{ route('admin.listings.index') }}" class="button back-button">Back</a>
                {{-- <form action="{{ route('admin.publish.list') }}" method="POST">
                    <input type="hidden" name="list_id" value="{{ $single_list->id ?? '' }}">
                    <input type="hidden" name="request_user_id" value="{{ $single_list->user_id ?? '' }}">
                    @csrf
                    <button type="button" class="button button_primary">Publish</button>
                </form> --}}
            </div>
            <div class="listing-info">
                <div class="heading">
                    <h2>Information</h2>
                </div>
                <div class="info-content">
                    <div class="content-left">
                        <div class="pickup-box">
                            <div class="pickup-box-top">
                                <h2>Pickup Address</h2>
                            </div>
                            <div class="pickup-box-bottom">
                                <h3>Enter Pickup Address </h3>
                                <input type="text" value="{{ $single_list->address ?? '' }}"
                                    placeholder="Picku Block B Shop No. 28 & 54 Robinson ">
                            </div>
                        </div>
                        <div class="pickup-box InformationInputs">
                            <div class="pickup-box-top">
                                <h2>Car Information</h2>
                            </div>
                            {{-- <div class="inputBoxes"> --}}
                            {{-- <div class="pickup-box-bottom">
                                    <h3>Plate Number</h3>
                                    <input type="text" value="{{ $single_list->car_plate_number ?? '' }}"
                                        placeholder="GGE-123ZY">
                                </div> --}}
                            <div class="pickup-box-bottom">
                                <h3>Registration Number. </h3>
                                <input type="text" value="{{ $single_list->vin ?? '' }}" placeholder="Reg No ">
                            </div>
                            <div class="select-box mb-0 ml-4">
                                <h3>Transmission</h3>
                                <div class="d-flex mt-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" disabled
                                            {{ $single_list->transmission == 'Manual' ? 'checked' : '' }}>
                                        <h3>Manual</h3>
                                    </div>
                                    <div class="form-check ml-4">
                                        <input class="form-check-input" type="radio" disabled
                                            {{ $single_list->transmission == 'Automatic' ? 'checked' : '' }}>
                                        <h3>Automatic</h3>
                                    </div>
                                </div>
                            </div>
                            <hr class="mt-4">

                            <div class="inputBoxes">
                                <div class="pickup-box-bottom">
                                    <h3>Make</h3>
                                    <input type="text" value="{{ $single_list->car_brand ?? '' }}" placeholder="2015">
                                </div>
                                <div class="pickup-box-bottom">
                                    <h3>Model</h3>
                                    <input type="text" value="{{ $single_list->car_model ?? '' }}" placeholder="Model ">
                                </div>
                            </div>

                            <div class="inputBoxes">
                                <div class="pickup-box-bottom">
                                    <h3>Year</h3>
                                    <input type="text" value="{{ $single_list->car_year ?? '' }}" placeholder="2015">
                                </div>
                                <div class="pickup-box-bottom">
                                    <h3>Color</h3>
                                    <input type="text" value="{{ $single_list->car_color ?? '' }}" placeholder="White">
                                </div>
                            </div>

                            <div class="inputBoxes">
                                <div class="pickup-box-bottom">
                                    <h3>Fuel Type</h3>
                                    <input type="text" value="{{ $single_list->fuel ?? '' }}" placeholder="Fuel">
                                </div>
                                {{-- <div class="pickup-box-bottom">
                                    <h3>Car Mileage (miles/litre)</h3>
                                    <input type="text" value="{{ $single_list->mileage ?? '' }}" placeholder="mileage">
                                </div> --}}
                            </div>

                            <div class="DescriptionBox">
                                <div class="addDescription input">
                                    <label for="">Features</label>
                                    <p class="d-flex">
                                        {{-- Check if features is an array --}}
                                        @if (is_array($single_list->features))
                                            {{-- Iterate over each feature and display it --}}
                                            @foreach ($single_list->features as $key => $feature)
                                                <span><strong>{{ $key + 1 }}.</strong>&nbsp;&nbsp;{{ $feature }}</span>&nbsp;&nbsp;
                                            @endforeach
                                        @else
                                            {{-- Handle case where $single_list->features is not an array --}}
                                            No features available
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="DescriptionBox">
                                <div class="addDescription input">
                                    <label for="">Description</label>
                                    <textarea id="" cols="30" rows="5" placeholder="Description...">{!! $single_list->car_description ?? '' !!}</textarea>
                                </div>
                            </div>

                        </div>
                        <div class="pickup-box uploadsImages">
                            <div class="pickup-box-top">
                                <h2>Car Images</h2>
                                <div class="imgs d-flex">
                                    @foreach ($images as $image)
                                        <div class="car-img">
                                            <img src="{{ $image }}" alt="">
                                            <a href="{{ $image }}" class="download reject" download>
                                                Download
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="content-right">
                        {{-- <div class="plans">
                            <div class="plans-top">
                                <h2>Clutch Protection Plan</h2>
                            </div>
                            <div class="plans-bottom">

                                @if ($single_list->protection_plan == 1)
                                    <div class="premium-plan">
                                        <div class="premium-top">
                                            <input type="radio" checked>
                                            <h3>Premium Plus Protection</h3>
                                        </div>
                                        <div class="premium-bottom">
                                            <div class="premium-content">
                                                <p>Get the most coverage for your fleet</p>
                                                <b>Insurance and Vehicle Coverage</b>
                                                <ul>
                                                    <li>₦1 Million Liability Coverage</li>
                                                    <li>₦500 deductible per incident</li>
                                                    <li>Up to $50,000 Physical damage coverage</li>
                                                </ul>
                                                <b>Incident Coverage</b>
                                                <ul>
                                                    <li>Up to ₦75 cleaning reimbursement</li>
                                                    <li>100% Gas reimbursement</li>
                                                    <li>100% mileage overage reimbursement</li>
                                                    <li>100% Impound fee reimbubrsement</li>
                                                    <li>Up to ₦300 lost key replacement</li>
                                                </ul>
                                            </div>
                                            <div class="premium-extras">
                                                <p>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20"
                                                        viewBox="0 0 22 20" fill="none">
                                                        <path
                                                            d="M10.5263 16.0737L17.0316 20L15.3053 12.6L21.0526 7.62105L13.4842 6.97895L10.5263 0L7.56842 6.97895L0 7.62105L5.74737 12.6L4.02105 20L10.5263 16.0737Z"
                                                            fill="#FFD748" />
                                                    </svg>
                                                    Recommended
                                                </p>
                                                <h2>
                                                    You Earn 70%
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($single_list->protection_plan == 2)
                                    <div class="premium-plan">
                                        <div class="premium-top">
                                            <input type="radio" checked>
                                            <h3>Premium Protection</h3>
                                        </div>
                                        <div class="premium-bottom">
                                            <div class="premium-content">
                                                <p>Get the most coverage for your fleet</p>
                                                <b>Insurance and Vehicle Coverage</b>
                                                <ul>
                                                    <li>₦1 Million Liability Coverage</li>
                                                    <li>₦1000 deductible per incident</li>
                                                    <li>up to ₦50,000 Physical damage Coverage</li>
                                                </ul>
                                                <b>Incident Coverage</b>
                                                <ul>
                                                    <li>up to ₦60 cleaning reimbursement</li>
                                                    <li>85% Gas reimbursement</li>
                                                    <li>85% mileage overage reimbursement</li>
                                                    <li>85% impound fee reimbursement</li>
                                                    <li>Up to $250 lost key replacement</li>
                                                </ul>
                                            </div>
                                            <div class="premium-extras">
                                                <p>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20"
                                                        viewBox="0 0 22 20" fill="none">
                                                        <path
                                                            d="M10.5263 16.0737L17.0316 20L15.3053 12.6L21.0526 7.62105L13.4842 6.97895L10.5263 0L7.56842 6.97895L0 7.62105L5.74737 12.6L4.02105 20L10.5263 16.0737Z"
                                                            fill="#FFD748" />
                                                    </svg>
                                                    Recommended
                                                </p>
                                                <h2>
                                                    You Earn 75%
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($single_list->protection_plan == 3)
                                    <div class="premium-plan">
                                        <div class="premium-top">
                                            <input type="radio" checked>
                                            <h3>Standard Protection</h3>
                                        </div>
                                        <div class="premium-bottom">
                                            <div class="premium-content">
                                                <b>Insurance and Vehicle Coverage</b>
                                                <ul>
                                                    <li>₦1 Million Liability Coverage</li>
                                                    <li>₦2,500 deductible per incident</li>
                                                    <li>Up to ₦50,000 Physical damage coverage</li>
                                                </ul>
                                                <b>Incident Coverage</b>
                                                <ul>
                                                    <li>Up to ₦50 cleaning reimbursement</li>
                                                    <li>80% Gas reimbursement</li>
                                                    <li>80% mileage overage reimbursement</li>
                                                </ul>
                                            </div>
                                            <div class="premium-extras">
                                                <p>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20"
                                                        viewBox="0 0 22 20" fill="none">
                                                        <path
                                                            d="M10.5263 16.0737L17.0316 20L15.3053 12.6L21.0526 7.62105L13.4842 6.97895L10.5263 0L7.56842 6.97895L0 7.62105L5.74737 12.6L4.02105 20L10.5263 16.0737Z"
                                                            fill="#FFD748" />
                                                    </svg>
                                                    Recommended
                                                </p>
                                                <h2>
                                                    You Earn 80%
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="premium-plan">
                                        <div class="premium-top">
                                            <input type="radio" checked>
                                            <h3>Basic Protection</h3>
                                        </div>
                                        <div class="premium-bottom">
                                            <div class="premium-content">
                                                <p>Get the most coverage for your fleet</p>
                                                <b>Insurance and Vehicle Coverage</b>
                                                <ul>
                                                    <li>₦1 Million Liability Coverage</li>
                                                    <li>₦3,000 deductible per incident</li>
                                                    <li>Up to ₦50,000 Physical damage coverage</li>
                                                </ul>
                                                <b>Incident Coverage</b>
                                                <ul>
                                                    <li>Up to ₦30 cleaning reimbursement</li>
                                                    <li>65% Gas reimbursement</li>
                                                    <li>65% mileage overage reimbursement</li>
                                                </ul>
                                            </div>
                                            <div class="premium-extras">
                                                <p>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="20"
                                                        viewBox="0 0 22 20" fill="none">
                                                        <path
                                                            d="M10.5263 16.0737L17.0316 20L15.3053 12.6L21.0526 7.62105L13.4842 6.97895L10.5263 0L7.56842 6.97895L0 7.62105L5.74737 12.6L4.02105 20L10.5263 16.0737Z"
                                                            fill="#FFD748" />
                                                    </svg>
                                                    Recommended
                                                </p>
                                                <h2>
                                                    You Earn 80%
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div> --}}
                        <div class="plans">
                            <div class="plans-top">
                                <h2>Pricing</h2>
                            </div>
                            <div class="plansBottom">
                                <div class="plansInputBox mt-3">
                                    <label>Daily Price </label>
                                    <input type="text" value="{{ $single_list->daily_price ?? '0' }}₦"
                                        placeholder="49₦">
                                </div>
                                <div class="plansInputs">
                                    <div class="plansInputBox">
                                        <label>Weekly Discount </label>
                                        <input type="text" value="{{ $single_list->weekly_discount ?? '0' }}%"
                                            placeholder="5%">
                                    </div>
                                    <div class="plansInputBox">
                                        <label>Monthly Discount </label>
                                        <input type="text" value="{{ $single_list->monthly_discount ?? '0' }}%"
                                            placeholder="10%">
                                    </div>
                                </div>
                                {{-- <div class="plansInputBox">
                                    <label>Daily Allowed Miles </label>
                                    <input type="text" value="{{ $single_list->allowed_mileage ?? '' }} miles per day"
                                        placeholder="1000 miles per day">
                                    <span>Earn ₦39.20 daily</span>
                                </div> --}}
                            </div>
                        </div>

                        <div class="plans payment">

                            <div class="plans-top-Main">
                                <h1>Tracker Fee</h1>
                            </div>

                            <div class="plans-top">
                                <h1>{{ $user->getFee('tracker') ?? '0' }}</h1>
                                {{-- <div class="input">
                                    <input type="radio" {{ $single_list->tracker == 1 ? 'checked' : '' }} onclick="return false;">
                                    <h2>Yes</h2>
                                    <input type="radio" {{ $single_list->tracker == 0 ? 'checked' : '' }} onclick="return false;">
                                    <h2>No</h2>
                                </div> --}}
                            </div>

                        </div>

                        <div class="plans payment">

                            <div class="plans-top-Main">
                                <h1>Payment Information</h1>
                            </div>
                            @if ($single_list->getBankReceipt())
                                <div class="plans-top">
                                    <div class="input">
                                        <input type="radio" checked>
                                        <h2>Bank Information</h2>
                                    </div>
                                </div>
                                <div class="plansBottom">
                                    <img src="{{ $single_list->getBankReceipt() }}" alt="">
                                </div>
                                <div class="buttons d-flex" style="padding: 12px 25px">
                                    @if (
                                        $single_list->doc_approve &&
                                            $single_list->doc_approve->bank_doc_status != 'pending' &&
                                            $single_list->doc_approve->bank_doc_status == 'reject')
                                        <button class="accept" class="btn_owner" onclick="acceptDoc(this,'bank', 'accept')">
                                            Accept
                                        </button>
                                    @elseif ($single_list->doc_approve && $single_list->doc_approve->bank_doc_status == 'pending')
                                        <button class="accept" class="btn_owner" onclick="acceptDoc(this,'bank', 'accept')">
                                            Accept
                                        </button>
                                    @else
                                        <button class="accept" disabled>
                                            Accepted
                                        </button>
                                    @endif


                                    @if ($single_list->doc_approve && $single_list->doc_approve->bank_doc_status == 'pending')
                                        <button class="reject" onclick="acceptDoc(this,'bank', 'reject')">
                                            Reject
                                        </button>
                                    @endif

                                    <a href="{{ $single_list->getBankReceipt() }}" class="reject" class="btn_owner"
                                        download="">
                                        Download
                                    </a>

                                </div>
                            @else
                                <div class="plans-top">
                                    <div class="input">
                                        <input type="radio">
                                        <h2>Card Information</h2>
                                    </div>
                                </div>
                                <div class="plansBottom">

                                    <div class="plansInputBox cardNumber">
                                        <label>Card Number</label>
                                        <span>Enter the 16-digit card number on the card </span>
                                        <input type="text" placeholder="1234 - 1234 - 1234 - 1234">
                                    </div>
                                    <div class="plansInputBox cardNumber">
                                        <label>Card Holder Name</label>
                                        <span>Enter the name on card </span>
                                        <input type="text" placeholder="Olivia Rhye">
                                    </div>
                                    <div class="plansInputs">
                                        <div class="plansInputBox">
                                            <label>CVV Number</label>
                                            <span>Enter the 3-digit number on the card </span>
                                        </div>
                                        <div class="plansInputBox">
                                            <input type="text" placeholder="327">
                                        </div>
                                    </div>
                                    <div class="plansInputs">
                                        <div class="plansInputBox">
                                            <label>Expiry Date</label>
                                            <span>Enter the expiration date of the card </span>
                                        </div>
                                        <div class="plansInputBox exDate">
                                            <input type="text" placeholder="327">
                                            <p>/</p>
                                            <input type="text" placeholder="327">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="listing-info listingInfoBottom">
                <div class="heading">
                    <h2>Documents Request Verification</h2>
                    <input type="hidden" name="listing_id" id="listing_id" value="{{ $single_list->id }}">
                    <input type="hidden" name="request_user_id" id="request_user_id"
                        value="{{ $single_list->user_id }}">
                </div>
                <div class="info-content">
                    <div class="content-left">

                        <div class="pickup-box">
                            <div class="pickup-box-top">
                                <h2>Vehicle Registration</h2>
                            </div>
                            <img src="{{ $single_list->getRegistrationFile() }}" alt="">
                            <div class="pickup-box-bottom">
                                <h3>Expiry: <strong>{{ $single_list->registration_expiry ?? '' }}</strong> </h3>
                                <h3>Add Comment </h3>
                                <input type="text" placeholder="Write comment here ">
                            </div>

                            <div class="buttons">
                                @if (
                                    $single_list->doc_approve &&
                                        $single_list->doc_approve->reg_doc_status != 'pending' &&
                                        $single_list->doc_approve->reg_doc_status == 'reject')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'registration', 'accept')">
                                        Accept
                                    </button>
                                @elseif ($single_list->doc_approve && $single_list->doc_approve->reg_doc_status == 'pending')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'registration', 'accept')">
                                        Accept
                                    </button>
                                @else
                                    <button class="accept" disabled>
                                        Accepted
                                    </button>
                                @endif


                                @if ($single_list->doc_approve && $single_list->doc_approve->reg_doc_status == 'pending')
                                    <button class="reject" onclick="acceptDoc(this,'registration', 'reject')">
                                        Reject
                                    </button>
                                @endif

                                <a href="{{ $single_list->getRegistrationFile() }}" class="reject" class="btn_owner"
                                    download>
                                    Download
                                </a>
                            </div>

                        </div>

                        <div class="pickup-box">
                            <div class="pickup-box-top">
                                <h2>Proof of Address</h2>
                            </div>
                            <img src="{{ $single_list->getOwnerAddressProf() }}" alt="">
                            <div class="pickup-box-bottom">
                                <h3>Add Comment </h3>
                                <input type="text" placeholder="Write comment here ">
                            </div>

                            <div class="buttons d-flex">
                                @if (
                                    $single_list->doc_approve &&
                                        $single_list->doc_approve->owner_address_doc_status != 'pending' &&
                                        $single_list->doc_approve->owner_address_doc_status == 'reject')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'address', 'accept')">
                                        Accept
                                    </button>
                                @elseif ($single_list->doc_approve && $single_list->doc_approve->owner_address_doc_status == 'pending')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'address', 'accept')">
                                        Accept
                                    </button>
                                @else
                                    <button class="accept" disabled>
                                        Accepted
                                    </button>
                                @endif


                                @if ($single_list->doc_approve && $single_list->doc_approve->owner_address_doc_status == 'pending')
                                    <button class="reject" onclick="acceptDoc(this,'address', 'reject')">
                                        Reject
                                    </button>
                                @endif
                                <a href="{{ $single_list->getOwnerAddressProf() }}" class="reject" download>
                                    Download
                                </a>
                            </div>
                        </div>



                    </div>
                    <div class="content-right">
                        <div class="pickup-box">
                            <div class="pickup-box-top">
                                <h2>Owner’s ID</h2>
                            </div>
                            <img src="{{ $single_list->getOwnerFile() }}" alt="">
                            <div class="pickup-box-bottom">
                                {{-- <h3>Expiry: <strong>{{ $single_list->owner_id_expiry ?? '' }}</strong> </h3> --}}
                                <h3>NIN No: <strong>{{ $single_list->nin_number ?? '' }}</strong> </h3>
                                <h3 style="visibility: hidden;">Add Comment </h3>
                                {{-- <input type="text" placeholder="Write comment here "> --}}
                            </div>

                            <div class="buttons d-flex">
                                @if (
                                    $single_list->doc_approve &&
                                        $single_list->doc_approve->owner_id_doc_status != 'pending' &&
                                        $single_list->doc_approve->owner_id_doc_status == 'reject')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'owner_id', 'accept')">
                                        Accept
                                    </button>
                                @elseif ($single_list->doc_approve && $single_list->doc_approve->owner_id_doc_status == 'pending')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'owner_id', 'accept')">
                                        Accept
                                    </button>
                                @else
                                    <button class="accept" disabled>
                                        Accepted
                                    </button>
                                @endif


                                @if ($single_list->doc_approve && $single_list->doc_approve->owner_id_doc_status == 'pending')
                                    <button class="reject" onclick="acceptDoc(this,'owner_id', 'reject')">
                                        Reject
                                    </button>
                                @endif

                                <a href="{{ $single_list->getOwnerFile() }}" class="reject" download>
                                    Download
                                </a>
                            </div>
                        </div>
                        <div class="pickup-box">
                            <div class="pickup-box-top">
                                <h2>Proof of Ownership</h2>
                            </div>
                            <img src="{{ $single_list->getOwnerAddress() }}" alt="">
                            <div class="pickup-box-bottom">
                                <h3>Add Comment </h3>
                                <input type="text" placeholder="Write comment here ">
                            </div>

                            <div class="buttons d-flex">
                                @if (
                                    $single_list->doc_approve &&
                                        $single_list->doc_approve->prof_ownership_doc_status != 'pending' &&
                                        $single_list->doc_approve->prof_ownership_doc_status == 'reject')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'address_ownership', 'accept')">
                                        Accept
                                    </button>
                                @elseif ($single_list->doc_approve && $single_list->doc_approve->prof_ownership_doc_status == 'pending')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'address_ownership', 'accept')">
                                        Accept
                                    </button>
                                @else
                                    <button class="accept" disabled>
                                        Accepted
                                    </button>
                                @endif


                                @if ($single_list->doc_approve && $single_list->doc_approve->prof_ownership_doc_status == 'pending')
                                    <button class="reject" onclick="acceptDoc(this,'address_ownership', 'reject')">
                                        Reject
                                    </button>
                                @endif
                                <a href="{{ $single_list->getOwnerAddress() }}" class="reject" download>
                                    Download
                                </a>
                            </div>
                        </div>
                    </div>



                </div>
            </div>

            {{-- Insurance Document --}}
            @if ($single_list->insurance->insranceDocument())
                <div class="listing-info listingInfoBottom">
                    <div class="heading">
                        <h2>Insurance Documents</h2>
                    </div>
                    <div class="info-content">
                        <div class="content-left">

                            <div class="pickup-box">
                                {{-- <div class="pickup-box-top">
                                <h2>Vehicle Registration</h2>
                            </div> --}}

                                @if (pathinfo($single_list->insurance->insranceDocument(), PATHINFO_EXTENSION) === 'pdf')
                                    <img src="{{ asset('img/pdf.png') }}" alt="PDF Icon">
                                @else
                                    <img src="{{ $single_list->insurance->insranceDocument() }}" alt="">
                                @endif




                                {{-- <div class="pickup-box-bottom">
                                <h3>Expiry: <strong>{{ $single_list->registration_expiry ?? '' }}</strong> </h3>
                            </div> --}}

                                <div class="buttons">
                                    {{-- @if ($single_list->doc_approve && $single_list->doc_approve->reg_doc_status != 'pending' && $single_list->doc_approve->reg_doc_status == 'reject')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'registration', 'accept')">
                                        Accept
                                    </button>
                                @elseif ($single_list->doc_approve && $single_list->doc_approve->reg_doc_status == 'pending')
                                    <button class="accept" class="btn_owner"
                                        onclick="acceptDoc(this,'registration', 'accept')">
                                        Accept
                                    </button>
                                @else
                                    <button class="accept" disabled>
                                        Accepted
                                    </button>
                                @endif


                                @if ($single_list->doc_approve && $single_list->doc_approve->reg_doc_status == 'pending')
                                    <button class="reject" onclick="acceptDoc(this,'registration', 'reject')">
                                        Reject
                                    </button>
                                @endif --}}

                                    <a href="{{ $single_list->insurance->insranceDocument() }}" class="reject"
                                        class="btn_owner" download>
                                        Download
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            @endif


        </div>
    </article>
@endsection

<script>
    function acceptDoc(button, value, btnValue) {

        var listing_id = document.getElementById('listing_id').value;
        var request_user_id = document.getElementById('request_user_id').value;

        $(button).text('Waiting...');

        $.ajax({
            type: 'GET',
            url: '{{ route('admin.doc.verification') }}',
            data: {
                listing_id: listing_id,
                request_user_id: request_user_id,
                value: value,
                btnValue: btnValue,
            },
            success: function(response) {

                if (response.msg) {
                    notifier.success(response.msg);
                    console.log('success');
                    window.location.reload();

                    if (btnValue == 'accept') {
                        $(button).text('Accept');
                    } else {
                        $(button).text('Reject');
                    }

                } else {
                    notifier.alert(response.emsg);
                    if (btnValue == 'accept') {
                        $(button).text('Accept');
                    } else {
                        $(button).text('Reject');
                    }
                }

            },
            error: function(xhr, status, error) {
                notifier.alert('Somthing went wrong');
                if (btnValue == 'accept') {
                    $(button).text('Accept');
                } else {
                    $(button).text('Reject');
                }
            }
        });

    }
</script>
