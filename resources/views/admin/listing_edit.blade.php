@extends('layouts.admin')

@section('content')
    <style>
        input[type="file"] {
            display: block;
        }

        .listing-view {
            display: flex;
            flex-direction: column;
        }

        .listing-view .listing-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            margin-top: 28px;
        }

        .listing-view .listing-buttons .button {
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
            ;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 26.709px;
            /* 166.93% */
        }

        .listing-view .listing-buttons .button.button_primary {
            border-radius: 10px;
            color: #FFF;
            border: 1px solid #FFF;
            background: #336AEA !important;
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
            width: 496px;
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
    </style>

    @php
        $carColors = [
            'AliceBlue',
            'AntiqueWhite',
            'Aqua',
            'Aquamarine',
            'Azure',
            'Beige',
            'Bisque',
            'Black',
            'BlanchedAlmond',
            'Blue',
            'BlueViolet',
            'Brown',
            'BurlyWood',
            'CadetBlue',
            'Chartreuse',
            'Chocolate',
            'Coral',
            'CornflowerBlue',
            'Cornsilk',
            'Crimson',
            'Cyan',
            'DarkBlue',
            'DarkCyan',
            'DarkGoldenRod',
            'DarkGray',
            'DarkGreen',
            'DarkKhaki',
            'DarkMagenta',
            'DarkOliveGreen',
            'Darkorange',
            'DarkOrchid',
            'DarkRed',
            'DarkSalmon',
            'DarkSeaGreen',
            'DarkSlateBlue',
            'DarkSlateGray',
            'DarkTurquoise',
            'DarkViolet',
            'DeepPink',
            'DeepSkyBlue',
            'DimGray',
            'DimGrey',
            'DodgerBlue',
            'FireBrick',
            'FloralWhite',
            'ForestGreen',
            'Fuchsia',
            'Gainsboro',
            'GhostWhite',
            'Gold',
            'GoldenRod',
            'Gray',
            'Green',
            'GreenYellow',
            'HoneyDew',
            'HotPink',
            'IndianRed',
            'Indigo',
            'Ivory',
            'Khaki',
            'Lavender',
            'LavenderBlush',
            'LawnGreen',
            'LemonChiffon',
            'LightBlue',
            'LightCoral',
            'LightCyan',
            'LightGoldenRodYellow',
            'LightGray',
            'LightGreen',
            'LightPink',
            'LightSalmon',
            'LightSeaGreen',
            'LightSkyBlue',
            'LightSlateGray',
            'LightSteelBlue',
            'LightYellow',
            'Lime',
            'LimeGreen',
            'Linen',
            'Magenta',
            'Maroon',
            'MediumAquaMarine',
            'MediumBlue',
            'MediumOrchid',
            'MediumPurple',
            'MediumSeaGreen',
            'MediumSlateBlue',
            'MediumSpringGreen',
            'MediumTurquoise',
            'MediumVioletRed',
            'MidnightBlue',
            'MintCream',
            'MistyRose',
            'Moccasin',
            'NavajoWhite',
            'Navy',
            'OldLace',
            'Olive',
            'OliveDrab',
            'Orange',
            'OrangeRed',
            'Orchid',
            'PaleGoldenRod',
            'PaleGreen',
            'PaleTurquoise',
            'PaleVioletRed',
            'PapayaWhip',
            'PeachPuff',
            'Peru',
            'Pink',
            'Plum',
            'PowderBlue',
            'Purple',
            'Red',
            'RosyBrown',
            'RoyalBlue',
            'SaddleBrown',
            'Salmon',
            'SandyBrown',
            'SeaGreen',
            'SeaShell',
            'Sienna',
            'Silver',
            'SkyBlue',
            'SlateBlue',
            'SlateGray',
            'Snow',
            'SpringGreen',
            'SteelBlue',
            'Tan',
            'Teal',
            'Thistle',
            'Tomato',
            'Turquoise',
            'Violet',
            'Wheat',
            'White',
            'WhiteSmoke',
            'Yellow',
            'YellowGreen',
        ];

        $fuelTypes = [
            'Gasoline',
            'Diesel',
            'Hybrid',
            'Electric',
            'Natural Gas',
            'Propane',
            'Biodiesel',
            'Ethanol',
            'Flex Fuel',
            'Hydrogen',
            'CNG (Compressed Natural Gas)',
            'LPG (Liquefied Petroleum Gas)',
        ];

    @endphp

    <article>
        <form action="{{ route('admin.listings.update') }}" method="POST" enctype="multipart/form-data">
            <div class="container-fluid page listing-view">
                <div class="listing-buttons">
                    <a href="{{ route('admin.listings.index') }}" class="button back-button">Back</a>
                    <input type="hidden" name="id" value="{{ $single_list->id ?? '' }}">
                    @csrf
                    <button type="submit" class="button button_primary">Update</button>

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
                                    <input type="text" value="{{ $single_list->address ?? '' }}" name="address"
                                        id="pickupAddress" autocomplete="off"
                                        placeholder="Picku Block B Shop No. 28 & 54 Robinson ">
                                    <input type="text" id="pickupCity" name="city"
                                        value="{{ $single_list->city ?? '' }}">
                                </div>
                            </div>
                            <div class="pickup-box InformationInputs">
                                <div class="pickup-box-top">
                                    <h2>Car Information</h2>
                                </div>

                                <div class="pickup-box-bottom">
                                    <h3>Registration Number. </h3>
                                    <input type="text" value="{{ $single_list->vin ?? '' }}" name="reg_no"
                                        placeholder="Reg No ">
                                </div>
                                <div class="select-box mb-0 ml-4">
                                    <h3>Transmission</h3>
                                    <div class="d-flex mt-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="transmission"
                                                value="Manual"
                                                {{ $single_list->transmission == 'Manual' ? 'checked' : '' }}>
                                            <h3>Manual</h3>
                                        </div>
                                        <div class="form-check ml-4">
                                            <input class="form-check-input" type="radio" name="transmission"
                                                value="Automatic"
                                                {{ $single_list->transmission == 'Automatic' ? 'checked' : '' }}>
                                            <h3>Automatic</h3>
                                        </div>
                                    </div>
                                </div>
                                <hr class="mt-4">

                                <div class="inputBoxes">
                                    <div class="pickup-box-bottom">
                                        <h3>Make</h3>
                                        <div class="form-group">
                                            <select name="car_brand" onchange="getMake(this)" id="make">
                                                @foreach ($car_brands as $brand)
                                                    <option data-id="{{ $brand->id }}" value="{{ $brand->name }}"
                                                        {{ $single_list->car_brand == $brand->name ? 'selected' : '' }}>
                                                        {{ $brand->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="pickup-box-bottom">
                                        <h3>Model</h3>
                                        <div class="form-group">
                                            <select name="car_model" id="model">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                        <input type="hidden" id="car_model" value="{{ $single_list->car_model ?? '' }}"
                                            placeholder="Model ">
                                    </div>
                                </div>

                                <div class="inputBoxes">
                                    <div class="pickup-box-bottom">
                                        <h3>Year</h3>
                                        <div class="form-group">
                                            <select name="car_year" id="year">
                                                @for ($year = date('Y'); $year >= 2000; $year--)
                                                    <option value="{{ $year }}"
                                                        {{ intval($single_list->car_year) == $year ? 'selected' : '' }}>
                                                        {{ $year }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>
                                        {{-- <input type="text" value="{{ $single_list->car_year ?? '' }}" placeholder="2015"> --}}
                                    </div>
                                    <div class="pickup-box-bottom">
                                        <h3>Color</h3>
                                        <div class="form-group">
                                            <select name="car_color" id="color" required>
                                                @foreach ($carColors as $color)
                                                    <option value="{{ $color }}"
                                                        {{ $single_list->car_color == $color ? 'selected' : '' }}>
                                                        {{ $color }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        {{-- <input type="text" value="{{ $single_list->car_color ?? '' }}" placeholder="White"> --}}
                                    </div>
                                </div>

                                <div class="inputBoxes">
                                    <div class="pickup-box-bottom">
                                        <h3>Fuel Type</h3>
                                        <div class="form-group">
                                            <select name="fuel" id="fuel" required>
                                                <option value="">Please Select an option</option>
                                                @foreach ($fuelTypes as $f)
                                                    <option value="{{ $f }}"
                                                        {{ $single_list->fuel == $f ? 'selected' : '' }}>
                                                        {{ $f }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        {{-- <input type="text" value="{{ $single_list->fuel ?? '' }}" placeholder="Fuel"> --}}
                                    </div>
                                </div>

                                {{-- Car Features --}}
                                <div class="DescriptionBox">
                                    <div class="addDescription input">
                                        <label for="">Features</label>
                                        <textarea cols="30" rows="4" name="features" placeholder="Features...">{{ $single_list->getFeaturesText() ?? '' }}</textarea>
                                    </div>
                                </div>

                                <div class="DescriptionBox">
                                    <div class="addDescription input">
                                        <label for="">Description</label>
                                        <textarea cols="30" rows="5" name="car_description" placeholder="Description...">{!! $single_list->car_description ?? '' !!}</textarea>
                                    </div>
                                </div>

                            </div>
                            {{-- <div class="pickup-box uploadsImages">
                            <div class="pickup-box-top">
                                <h2>Car Images</h2>
                                <div class="imgs">
                                    @foreach ($images as $image)
                                        <img src="{{ $image }}" alt="">
                                    @endforeach
                                </div>
                            </div>
                        </div> --}}
                        </div>
                        <div class="content-right">
                            <div class="plans">
                                <div class="plans-top">
                                    <h2>Pricing</h2>
                                </div>
                                <div class="plansBottom">
                                    <div class="plansInputBox mt-3">
                                        <label>Daily Price </label>
                                        <input type="text" name="daily_price"
                                            value="{{ $single_list->daily_price ?? '0' }}" placeholder="49₦">
                                    </div>
                                </div>
                            </div>

                            <div class="plans payment">

                                <div class="plans-top-Main">
                                    <h1>Tracker Fee</h1>
                                </div>

                                <div class="plans-top">
                                    <h1>{{ $user->getFee('tracker') ?? '0' }}</h1>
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
                                    <div class="buttons" style="padding: 12px 25px">

                                        <input type="file" name="transaction_receipt">

                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="listing-info listingInfoBottom">
                    <div class="heading">
                        <h2>Documents Request Verification</h2>
                    </div>
                    <div class="info-content">
                        <div class="content-left">

                            <div class="pickup-box">
                                <div class="pickup-box-top">
                                    <h2>Vehicle Registration</h2>
                                </div>
                                <img src="{{ $single_list->getRegistrationFile() }}" alt="">
                                <div class="pickup-box-bottom">
                                    <h3>Expiry</h3>
                                    <input type="date" name="registration_expiry"
                                        value="{{ $single_list->registration_expiry ?? '' }}">
                                </div>

                                <div class="buttons">
                                    <input type="file" name="registration">
                                </div>

                            </div>

                            <div class="pickup-box">
                                <div class="pickup-box-top">
                                    <h2>Proof of Address</h2>
                                </div>
                                <img src="{{ $single_list->getOwnerAddressProf() }}" alt="">
                                <div class="pickup-box-bottom">

                                </div>

                                <div class="buttons">
                                    <input type="file" name="owner_address_prof">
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
                                    <h3>NIN No</h3>
                                    <input type="text" name="nin_number" maxlength="13"
                                        value="{{ $single_list->nin_number ?? '' }}">
                                </div>

                                <div class="buttons">
                                    <input type="file" class="form-contorl" name="owner_id">
                                </div>

                            </div>
                            <div class="pickup-box">
                                <div class="pickup-box-top">
                                    <h2>Proof of Ownership</h2>
                                </div>
                                <img src="{{ $single_list->getOwnerAddress() }}" alt="">
                                <div class="pickup-box-bottom">
                                </div>

                                <div class="buttons">
                                    <input type="file" class="form-contorl" name="owner_address">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </article>
@endsection

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ gmap_api_key() }}&libraries=places" async defer></script>
</script>



<script>
    $(document).ready(function() {

        $('#make').trigger('change');

        const autocomplete = new google.maps.places.Autocomplete(document.getElementById('pickupAddress'));
        autocomplete.addListener('place_changed', function() {
            console.log('Auto Complete run...');
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                window.alert("No details available for input: '" + place.name + "'");
                return;
            }

            let city = "";
            let country = "";

            for (const component of place.address_components) {
                for (const type of component.types) {
                    if (type === 'locality') {
                        city = component.long_name;
                    }
                    if (type === 'country') {
                        country = component.long_name;
                    }
                }
            }

            console.log('City:', city);
            console.log('Country:', country);

            // If city is not found but country is found, use country as the city
            if (city === "" && country !== "") {
                city = country;
            }

            // If city is found, use it
            if (city !== "") {
                document.getElementById('pickupCity').value = city;
            }
        });

    });

    function getMake(brand_id) {

        var brand_id = brand_id.options[brand_id.selectedIndex].getAttribute('data-id');
        var car_model = $('#car_model').val();

        // alert(car_model);

        $.ajax({
            type: 'GET',
            url: '{{ route('admin.get.model') }}',
            data: {
                brand_id: brand_id,
            },
            success: function(response) {
                var models = response.models;
                // console.log(models);
                populateModel(models, car_model);
            },
            error: function(xhr, status, error) {

            }
        });
    }

    function populateModel(models, car_model) {
        var modelDropdown = $('#model');
        modelDropdown.empty();

        // Add a default option
        modelDropdown.append('<option value="">Select</option>');

        // Populate the dropdown with states
        for (var i = 0; i < models.length; i++) {
            var model = models[i];
            modelDropdown.append(
                `<option value="${model.name}" ${car_model == model.name ? 'selected' : ''}>${model.name}</option>`);
        }
    }
</script>
