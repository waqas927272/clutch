<style>
    html .select-box select{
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
    html .select-box::after{
        display: none!important;
    }
    textarea{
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
            <h1>Listing Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(3, $edit) }}
        </div>
    </div>


    <div class="rentals-main-listing2 responsive-screen pricing-responsive" id="listing_pricing">
        <div class="rental-title-listing">
            <h1>Pricing</h1>
        </div>
        <div class="box-content p-0">
            <div class="_form">
                <input type="hidden" name="id" id="listing_id" value="{{ (isset($listing) && $listing) ? $listing->id : 0 }}">
                <input type="hidden" name="step" id="listing_step" autocomplete="off" value="3">

                <div class="car-info-box border-0">
                    <p>We've made some suggestions based on the median price in Lagos. A competitive
                    price will make your listing stand out in the marketplace.</p>
                    <label for="daily-price">Daily Price <span>*</span></label>
                    <input type="hidden" value="{{tm_curr()}}" id="currency">
                    <input type="text" class="mb-0" placeholder="{{tm_curr()}} 49" name="daily_price" value="{{ isset($listing) && $listing ? $listing->daily_price : '' }}" id="daily-price" autocomplete="off" onkeypress="return isNumberKey(event)" onchange="dailyPrice()" required>
                    <span class="earn-txt daily-text">Earn {{tm_curr()}} {{isset($listing) && $listing ? $listing->daily_price : 0}} daily</span>
                    
                    <div class="d-flex justify-content-between">
                        <div class="select-box pricing">
                            <label for="weekly-discount">Weekly Discount</label>
                            <select name="weekly_discount" id="weekly-discount" >
                                <option value="">Please Select an option</option>
                                @foreach(range(5,95,5) as $x)
                                <option value="{{$x}}" {{ (isset($listing) && $listing && $listing->weekly_discount == $x) ? 'selected' : '' }}>{{$x}}%</option>
                                @endforeach
                            </select>
                            <span class="earn-txt week-text">Earn {{tm_curr()}} {{isset($listing) && $listing ? $listing->daily_price * 7 : 0}} weekly</span>
                        </div>
                        <div class="select-box pricing">
                            <label for="monthly-discount">Monthly Discount </label>
                            <select name="monthly_discount" id="monthly-discount">
                                <option value="">Please Select an option</option>
                                @foreach(range(5,95,5) as $x)
                                <option value="{{$x}}" {{ (isset($listing) && $listing && $listing->monthly_discount == $x) ? 'selected' : '' }}>{{$x}}%</option>
                                @endforeach
                            </select>
                            <span class="earn-txt month-text">Earn {{tm_curr()}} {{isset($listing) && $listing ? $listing->daily_price * 30 : 0}} monthly</span>
                        </div>
                    </div>

                    <!-- <div>
                        <div class="select-box w-100">
                            <label for="daily-allowed-miles">Daily Allowed Miles <span>*</span></label>
                            <select name="allowed_mileage" id="daily-allowed-miles">
                             <option value="">Please Select an option</option>
                             @foreach(range(50,1000,50) as $x)
                             <option value="{{$x}}" {{ (isset($listing) && $listing && $listing->allowed_mileage == $x) ? 'selected' : '' }}>{{$x}} miles/day</option>
                             @endforeach
                         </select>
                     </div>
                 </div> -->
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


<div class="rentals-main-listing3 pb-0" id="listing_helpful">
    <div class="rental-title-listing">
        <h1>Helpful Tips</h1>
    </div>
    <div class="helpful-content">
        <div class="helpful-box pricing-help">
            <h1>Daily Price</h1>
            <!-- <p>Cars in your area have a median listed price of ₦{{ $user->getFee('tracker') }}.</p> -->
            <p>Cars in your area have a median listed price of ₦40,000.</p>
        </div>
        <div class="helpful-box pricing-help">
            <h1>Discounts</h1>
            <p>Long Rental Discounts are optional, but we suggest offering them to encourage drivers
            to rent for longer periods.</p>
        </div>
        <div class="helpful-box pricing-help">
            <h1>Daily Allowed Miles</h1>
            <p>Cars with greater allowed miles have a greater chance of booking.</p>
        </div>
        <div class="helpful-box pricing-help">
            <h1>How to Calculate your Net Earnings</h1>
            <ul class="m-0">
                <!-- <li>Your Net Daily Earnings depend on your Protection Plan:</li>
                <li>Premium: You earn 75% of the Daily Listed Price</li>
                <li>Standard: You earn 80% of the Daily Listed Price</li>
                <li>Basic: You earn 85 % of the Daily Listed Price</li>
                <li>Net Weekly = 7 x (Daily Price - %Discount) x (%Protection Plan)</li>
                <li>Net Monthly = 30 x (Daily Price - %Discount) x (%Protection Plan)</li> -->
            </ul>
        </div>
    </div>
</div>

</div>
