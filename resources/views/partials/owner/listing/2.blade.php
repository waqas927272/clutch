@php
    // $carBrands = [
    //     "Toyota", "Honda", "Ford", "Chevrolet", "Nissan",
    //     "BMW", "Mercedes-Benz", "Volkswagen", "Audi", "Hyundai",
    //     "Mazda", "Subaru", "Lexus", "Kia", "Jeep",
    //     "Volvo", "Porsche", "Tesla", "Ferrari", "Lamborghini",
    //     "Land Rover", "Jaguar", "Chrysler", "Dodge", "Acura",
    //     "Mini", "Mitsubishi", "Buick", "Cadillac", "GMC",
    //     "Infiniti", "Lincoln", "Ram", "Alfa Romeo", "Maserati",
    //     "Genesis", "Smart", "Bentley", "Bugatti", "McLaren",
    //     "Rolls-Royce", "Koenigsegg", "Lotus", "Maybach", "Pagani",
    //     "Spyker", "Zenvo", "Aston Martin", "Bugatti", "Hennessey"
    // ];

    // $carModels = [
    //     "Civic", "Corolla", "Focus", "Camry", "Sentra",
    //     "3 Series", "A4", "Golf", "C-Class", "Elantra",
    //     "Mazda3", "Impreza", "IS", "Optima", "Wrangler",
    //     "S60", "911", "Model S", "488", "Aventador",
    //     "Range Rover", "F-Type", "300", "Challenger", "MDX",
    //     "Cooper", "Outlander", "Enclave", "Escalade", "Sierra",
    //     "Q50", "Navigator", "1500", "Giulia", "GranTurismo",
    //     "G80", "ForTwo", "Continental", "Chiron", "P1",
    //     "Phantom", "Regera", "Evora", "Exelero", "Veyron",
    //     "C8", "One-77", "Chiron", "Venom GT", "Zonda"
    // ];
    $fuelTypes = ['Gasoline', 'Diesel', 'Hybrid', 'Electric', 'Natural Gas', 'Propane', 'Biodiesel', 'Ethanol', 'Flex Fuel', 'Hydrogen', 'CNG (Compressed Natural Gas)', 'LPG (Liquefied Petroleum Gas)'];
    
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

    if (isset($listing) && $listing) {
        $vin = $listing->vin;
        $car_brand = $listing->car_brand;
        $car_model = $listing->car_model;
        $car_year = $listing->car_year;
        $car_color = $listing->car_color;
        $car_description = $listing->car_description;
        $fuel = $listing->fuel;
    } else {
        $vin = '';
        $car_brand = '';
        $car_model = '';
        $car_year = '';
        $car_color = '';
        $car_description = '';
        $fuel = '';
    }
@endphp

<style>
    html .select-box select {
        width: 100%;
        height: 46px;
        display: flex;
        align-items: center;
        border-radius: 10px;
        border: 1px solid #B3B6DA;
        color: #8F92A1;
        font-family: Rubik;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-size: 16px;
        outline: none;
        padding: 0px 18px;
        appearance: none;
        background: white;
        margin-top: 4px;
    }

    html .select-box::after {
        display: none !important;
    }

    textarea {
        width: 100%;
        height: 98px;
        padding: 18px;
        border-radius: 10px;
        border: 1px solid #B3B6DA;
        background: #FFF;
        margin-top: 6px;
    }
</style>
<div class="row align-items-start" style="gap: 16px;">
    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Car Owner Account Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(2, $edit) }}

        </div>
    </div>

    <div class="rentals-main-listing2 responsive-screen" id="listing_car_info">
        <div class="rental-title-listing">
            <h1>Car Information</h1>
        </div>
        <div class="box-content p-0">
            <div>
                <input type="hidden" name="id" id="listing_id"
                    value="{{ isset($listing) && $listing ? $listing->id : 0 }}">
                <input type="hidden" name="step" id="listing_step" autocomplete="off" value="2">

                <div class="car-info-box">


                    <div class="d-flex justify-content-between">
                        {{-- <div class="select-box mb-0">
                            <label for="plate_number">Plate Number <span>*</span></label>
                            <input name="car_plate_number" id="plate_number"
                                value="{{ isset($listing) && $listing ? $listing->car_plate_number : '' }}"
                                class="mb-0" required>
                        </div> --}}
                        <div class="select-box mb-0 w-full">
                            <label for="vin">Plate Number.<span>*</span></label>
                            <input type="text" name="reg_no" id="reg_no" class="mb-0" value="{{ $vin }}"
                                autocomplete="off">
                                <span id="reg_error" style="color: red;"></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div class="select-box">
                            <label for="make">Make <span>*</span></label>
                            <select name="car_brand" id="make" required onchange="get_models()">
                                <option value="">Please Select an option</option>
                                @foreach ($carBrands as $b)
                                    <option value="{{ $b->name }}" {{ $car_brand == $b->name ? 'selected' : '' }}>
                                        {{ $b->name }}</option>
                                @endforeach
                            </select>
                            <span id="make_error" style="color: red;"></span>
                        </div>
                        <div class="select-box">
                            <label for="model">Model <span>*</span></label>
                            <select name="car_model" id="model" required>
                                <option value="">Please Select an option</option>
                                @foreach ($carModels as $model)
                                    <option value="{{ $model->name }}"
                                        {{ $car_model == $model->name ? 'selected' : '' }}>{{ $model->name }}</option>
                                @endforeach
                            </select>
                            <span id="model_error" style="color: red;"></span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <div class="select-box">
                            <label for="year">Year <span>*</span></label>

                            <select name="car_year" id="year" required>
                                <option value="">Please Select an option</option>
                                @for ($year = date('Y'); $year >= 2000; $year--)
                                    <option value="{{ $year }}"
                                        {{ intval($car_year) == $year ? 'selected' : '' }}>{{ $year }}
                                    </option>
                                @endfor
                            </select>
                            <span id="year_error" style="color: red;"></span>

                        </div>
                        <div class="select-box">
                            <label for="color">Color <span>*</span></label>

                            <select name="car_color" id="color" required>
                                <option value="">Please Select an option</option>
                                @foreach ($carColors as $color)
                                    <option value="{{ $color }}" {{ $car_color == $color ? 'selected' : '' }}>
                                        {{ $color }}</option>
                                @endforeach
                            </select>
                            <span id="color_error" style="color: red;"></span>
                        </div>
                    </div>

                    <!-- <div class="d-flex justify-content-between">
                        <div class="select-box mb-0">
                            <label for="odometer">Odometer <span>*</span></label>
                            <input name="car_odometer" id="odometer" value="{{ isset($listing) && $listing ? $listing->car_odometer : '' }}" onkeypress="return isNumberKey(event)" required>
                        </div>
                         <div class="select-box mb-0">
                           </div>
                    </div> -->
                    <div class="d-flex justify-content-between mb-4">
                        <div class="select-box mb-0 w-full">
                            <label for="fuel">Fuel Type <span>*</span></label>
                            <select name="fuel" id="fuel" required>
                                <option value="">Please Select an option</option>
                                @foreach ($fuelTypes as $f)
                                    <option value="{{ $f }}" {{ $fuel == $f ? 'selected' : '' }}>
                                        {{ $f }}</option>
                                @endforeach
                            </select>
                            <span id="fuel_error" style="color: red;"></span>
                        </div>
                        {{-- <div class="select-box mb-0">
                            <label for="mileage">Car Mileage (miles/litre) <span>*</span></label>
                            <input name="mileage" id="mileage"
                                value="{{ isset($listing) && $listing ? $listing->mileage : '' }}"
                                onkeypress="return isNumberKey(event)" required>
                        </div> --}}
                    </div>

                    <div class="select-box mb-0" style="display: flex;">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="transmission" value="Manual"
                            {{ isset($listing) || $listing->transmission == 'Manual' ? 'checked' : '' }}>
                            <h1>Manual</h1>
                        </div>
                        <div class="form-check ml-4">
                            <input class="form-check-input" type="radio" name="transmission" value="Automatic"
                            {{ isset($listing) || $listing->transmission == 'Automatic' ? 'checked' : '' }}>
                            <h1>Automatic</h1>
                        </div>
                    </div>


                    <div class="d-flex justify-content-between w-full">
                        <div class="select-box mb-0 w-full">
                            <label for="features">Features (Optional)</label>
                            <textarea class="w-full" name="features" id="features">{{ isset($listing) && $listing ? $listing->getFeaturesText() : '' }}</textarea>
                            <span class="earn-txt">Add features in this format - "AC, Hybrid fuel, 7 inch display</span>

                        </div>
                    </div>
                </div>
                <div class="description-box">
                    <h3>Description (Optional)</h3>
                    <p>Tell guest why they should rent your car. Owners who add descriptions tend to
                        have a higher occupancy rates than those who don't.</p>
                    <label for="description">Add a Description</label>
                    <textarea name="car_description" id="description" cols="30">{{ $car_description }}</textarea>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between">
                <button class="exit" onclick="update_form(-1)">
                    <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
                </button>
                <button class="start" onclick="update_form()">
                    <a href="javascript:void(0)" style="color: white; text-decoration: none;">Continue</a>
                </button>
            </div>
        </div>

    </div>


    <div class="rentals-main-listing3 responsive-screen pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box">
                <h1>Where do I find my Registration Number?</h1>
                <p>
                    <!-- The easiest way to find your Registration Number is to stand outside your vehicle on the driver's
                    side and look at the corner of the dashboard where it meets the windshield.
                    <br>
                    <br>
                    You can also find your Registration number on your vehicle title, registration card, or insurance
                    document. -->
                    To find your car registration number, check the front and/or rear license plate of your vehicle or consult your vehicle's registration certificate. Your car insurance documents may also display the number, and some vehicles show it near the windshield. If you can't find it, contact your local Department of Motor Vehicles or registration authority for help.
                </p>
            </div>
            <div class="helpful-box">
                <h1>Optional Fields</h1>
                <p>
                    Car Description is optional, but we highly recommend completing this if you can. The
                    more information you provide, the more likely guest are to trust your listing and book
                    your car.
                </p>
            </div>
        </div>
    </div>
</div>


@if (false)
    <div class="row align-items-start" style="gap: 16px;">
        <div class="rentals-main-listing responsive-screen">
            <div class="rental-title-listing">
                <h1>Listing Status</h1>
            </div>
            <div class="rental-items"></div>
        </div>


        <div class="rentals-main-listing2 responsive-screen">
            <div class="rental-title-listing">
                <h1>Car Information</h1>
            </div>
            <div class="box-content p-0">
                <form action="#">
                    <div class="car-info-box">
                        <label for="pickup-address">VIN <span>*</span></label>
                        <input type="text" class="mb-0">
                        <div class="d-flex justify-content-between listing-select-box-container">
                            <div class="select-box listing-select-box">
                                <label for="make">Make <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                            <div class="select-box listing-select-box">
                                <label for="make">Model <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between listing-select-box-container">
                            <div class="select-box listing-select-box">
                                <label for="make">Year <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                            <div class="select-box listing-select-box">
                                <label for="make">Color <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between listing-select-box-container">
                            <div class="select-box listing-select-box mb-0">
                                <label for="make">Odometer <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                            <div class="select-box listing-select-box mb-0">
                                <label for="make">Plate Number <span>*</span></label>
                                <select name="make" id="make">
                                    <option value="0" selected></option>
                                    <option value="1">Demo1</option>
                                    <option value="2">Demo2</option>
                                    <option value="3">Demo3</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="description-box">
                        <h3>Description (Optional)</h3>
                        <p>Tell drivers why they should rent your car. Owners who add descriptions tend to
                            have a higher occupancy rates than those who don't.</p>
                        <label for="description">Add a Description <span>*</span></label>
                        <textarea name="description" id="description" cols="30"></textarea>
                    </div>
                </form>
                <div class="d-flex align-items-center justify-content-between"
                    style="padding-left: 28px; padding-right: 29px;">
                    <button class="exit"><a href="listing-address.html"
                            style="text-decoration: none;">Back</a></button>
                    <button type="submit" class="start"><a href="listing-protection-plan.html"
                            style="color: white; text-decoration: none;">Continue</a></button>
                </div>
            </div>
        </div>


        <div class="rentals-main-listing3 responsive-screen pb-0">
            <div class="rental-title-listing">
                <h1>Helpful Tips</h1>
            </div>
            <div class="helpful-content">
                <div class="helpful-box">
                    <h1>Where do I find my VIN?</h1>
                    <p>The easiest way to find your VIN is to stand outside your vehicle on the driver's
                        side and look at the corner of the dashboard where it meets the windshield.
                        <br>
                        <br>
                        You can also find your VIN on your vehicle title, registration card, or insurance
                        document.
                    </p>
                </div>
                <div class="helpful-box">
                    <h1>Optional Fields</h1>
                    Car Description is optional, but we highly recommend completing this if you can. The
                    more information you provide, the more likely guests are to trust your listing and book
                    your car.
                </div>
            </div>
        </div>

    </div>
@endif
