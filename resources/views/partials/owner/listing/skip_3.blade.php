
<div class="row align-items-start" style="gap: 16px;">

    <div class="rentals-main-listing responsive-screen" id="listing_creation_progress">
        <div class="rental-title-listing">
            <h1>Driver Account Status</h1>
        </div>
        <div class="rental-items">
            {{ tm_listing_stepper(3, $edit) }}
        </div>
    </div>

    <div class="rentals-main-listing2" id="listing_plans">
        <div class="rental-title-listing">
            <h1>Clutch Protection Plan</h1>
        </div>

        <div class="rentals-main-listing2 protection-plan">
            <div class="rental-title-listing protection-plan-title">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="protection_plan" id="protection_plan" value="1">
                </div>
                <h1>Premium Plus Protection</h1>
            </div>
            <input type="hidden" name="id" id="listing_id" value="{{ (isset($listing) && $listing) ? $listing->id : 0 }}">
            <input type="hidden" name="step" id="listing_step" autocomplete="off" value="3">

            <div class="premium-text">
                <h1 class="premium-text-title">Get The Most Coverage For Your Fleet</h1>
                <h2 class="premium-text-title">Insurance and vahicle Coverage</h2>
                <ul>
                    <li>
                        $1 Million Liability Coverage
                    </li>

                    <li>
                        $500 deductible per incident
                    </li>

                    <li>
                        up to $50,000 Physical damage Coverage
                    </li>
                </ul>
                <h2 class="premium-text-title">incident Coverage</h2>
                <ul>
                    <li>
                        up to $75 cleaning reimbursement
                    </li>

                    <li>
                        100% Gas reimbursement
                    </li>

                    <li>
                        100% mileage overage reimbursement
                    </li>

                    <li>
                        100% impound fee reimbursement
                    </li>
                    <li>
                        up to $300 last key replacement
                    </li>
                </ul>
                <div class="inner-box-footer">
                    <div class="star-img">
                        <img src="assets/images/star.png" alt="image">
                        <span>Recommend</span>
                    </div>
                    <div class="earn-text">
                        <h1>You Earn 70%</h1>
                    </div>

                </div>
            </div>
        </div>
        
        <div class="rentals-main-listing2 protection-plan bg-white">
            <div class="rental-title-listing protection-plan-title">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="protection_plan" id="protection_plan" value="2">
                </div>
                <h1>Premium Protection</h1>
            </div>
            <div class="premium-text">
                <h2 class="premium-text-title">Insurance and vahicle Coverage</h2>
                <ul>
                    <li>
                        $1 Million Liability Coverage
                    </li>

                    <li>
                        $1000 deductible per incident
                    </li>

                    <li>
                        up to $50,000 Physical damage Coverage
                    </li>
                </ul>
                <h2 class="premium-text-title">incident Coverage</h2>
                <ul>
                    <li>
                        up to $60 cleaning reimbursement
                    </li>

                    <li>
                        85% Gas reimbursement
                    </li>

                    <li>
                        85% mileage overage reimbursement
                    </li>

                    <li>
                        85% impound fee reimbursement
                    </li>
                    <li>
                        up to $250 last key replacement
                    </li>
                </ul>
                <div class="inner-box-footer justify-content-end">

                    <div class="earn-text">
                        <h1>You Earn 75%</h1>
                    </div>

                </div>
            </div>
        </div>
        <div class="rentals-main-listing2 protection-plan bg-white">
            <div class="rental-title-listing protection-plan-title">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="protection_plan" id="protection_plan" value="3">
                </div>
                <h1>Standard Protection</h1>
            </div>
            <div class="premium-text">
                <h2 class="premium-text-title">Insurance and vahicle Coverage</h2>
                <ul>
                    <li>
                        $1 Million Liability Coverage
                    </li>

                    <li>
                        $2,500 deductible per incident
                    </li>

                    <li>
                        up to $50,000 Physical damage Coverage
                    </li>
                </ul>
                <h2 class="premium-text-title">incident Coverage</h2>
                <ul>
                    <li>
                        up to $50 cleaning reimbursement
                    </li>

                    <li>
                        80% Gas reimbursement
                    </li>

                    <li>
                        80% mileage overage reimbursement
                    </li>
                </ul>
                <div class="inner-box-footer justify-content-end">
                    <div class="earn-text">
                        <h1>You Earn 80%</h1>
                    </div>

                </div>
            </div>
        </div>
        <div class="rentals-main-listing2 protection-plan bg-white">
            <div class="rental-title-listing protection-plan-title">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="protection_plan" id="protection_plan" value="4">
                </div>
                <h1>Basic Protection</h1>
            </div>
            <div class="premium-text">
                <h2 class="premium-text-title">Insurance and vahicle Coverage</h2>
                <ul>
                    <li>
                        $1 Million Liability Coverage
                    </li>

                    <li>
                        $3,000 deductible per incident
                    </li>

                    <li>
                        up to $50,000 Physical damage Coverage
                    </li>
                </ul>
                <h2 class="premium-text-title">incident Coverage</h2>
                <ul>
                    <li>
                        up to $30 cleaning reimbursement
                    </li>

                    <li>
                        65% Gas reimbursement
                    </li>

                    <li>
                        65% mileage overage reimbursement
                    </li>
                </ul>
                <div class="inner-box-footer justify-content-end">
                    <div class="earn-text">
                        <h1>You Earn 80%</h1>
                    </div>

                </div>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between mt-4">
            <button class="exit" onclick="update_form(-1)">
                <a href="javascript:void(0)" style="text-decoration: none;">Back</a>
            </button>
            <button class="start" onclick="update_form()">
                <a href="javascript:void(0)" style="color: white; text-decoration: none;">Continue</a>
            </button>
        </div>
    </div>


    <div class="rentals-main-listing3 pb-0" id="listing_helpful">
        <div class="rental-title-listing">
            <h1>Helpful Tips</h1>
        </div>
        <div class="helpful-content">
            <div class="helpful-box">
                <h1>How does HyreCar Protection work?</h1>
                <p>HyreCar Protection plans cover your vehicle while it is rented out on the HyreCar
                platform. See a more detailed description of our protection plans here</p>
            </div>
            <div class="helpful-box">
                <h1>Protection vs. Insurance</h1>
                <p>HyreCar Protection provides a variety of coverage options through its insurance
                    partner(s) to give you the flexibility to conveniently choose coverage levels you
                    would like to receive while your car(s) are rented out on the platform.
                    These plans include services like liability insurance and physical damage
                responsibility.</p>
            </div>
        </div>
    </div>


</div>

