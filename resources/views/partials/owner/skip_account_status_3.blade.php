<div class="card account_status">
	<div class="card_head">
		Owner Account Status
	</div>
	<div class="card_body">
		<div class="faint_text">
			Step 2 complete: Background Check!
		</div>
		{{ tm_stepper_owner($step) }}

		{{-- Total Amount row --}}
		<div class="total_amount">
			<label for="amount">Total Amount:</label>
			<div id="amount">{{get_otp_amount()}}</div>
		</div>

		{{-- Payment information section --}}
		<section class="payment_information">
			<div class="section_title">Payment Information</div>
			<hr class="section_separator">
			{{-- option 1 --}}
			<div class="payment_option payment_option_1">
				<div class="option_title"><div class="radio default" data-radio-id="1" data-radio-value="card" data-callback="payment_option"></div> <div class="text">Card Information</div></div>
				<hr class="section_separator">
				<div class="option">
					<div class="block card_number">
						<label for="card_number">Card Number</label>
						<div class="subtext">Enter the 16-digit card number on the card  </div>
						<input type="text" name="card_number" value="{{$o_card_number}}" id="card_number" placeholder="1234 - 1234 - 1234 - 1234">
					</div>
					<div class="block card_name">
						<label for="card_name">Card Holder Name</label>
						<div class="subtext">Enter the name on card  </div>
						<input type="text" name="card_name" value="{{$o_card_name}}" id="card_name" placeholder="Olivia Rhye">
					</div>

					<div class="block cvv">
						<div class="left">
							<label for="cvv">CVV Number</label>
							<div class="subtext">Enter the 3-digit number on card  </div>
						</div>
						<div class="right">
							<input type="text" name="cvv" value="{{$o_cvv}}" id="cvv" placeholder="327">
						</div>
					</div>

					<div class="block expiry">
						<div class="left">
							<label for="expiry">Expiry Date</label>
							<div class="subtext">Enter the 3-digit number on card  </div>
						</div>
						<div class="input_wrapper right">
							<input type="text" name="expiry_month" value="{{$o_expiry_month}}" id="expiry_month" placeholder="02">
							/
							<input type="text" name="expiry_year" value="{{$o_expiry_year}}" id="expiry_year" placeholder="22">
						</div>
					</div>

				</div>
			</div>

			{{-- option 2 --}}
			<div class="payment_option payment_option_2">
				<div class="option_title"><div class="radio" data-radio-id="1" data-radio-value="bank" data-callback="payment_option"></div><div class="text">Bank Transfer</div></div>
				<hr class="section_separator">
				<div class="option">
					<div class="block bank_name">
						<label for="bank_name">Bank Name</label>
						<div class="subtext">Enter the bank name</div>
						<input type="text" name="bank_name" value="{{$o_bank_name}}" id="bank_name" placeholder="1234 - 1234 - 1234 - 1234">
					</div>
					<div class="block account_number">
						<label for="account_number">Account Number</label>
						<div class="subtext">Enter the 16-digit card number on the card </div>
						<input type="text" name="account_number" value="{{$o_account_number}}" id="account_number" placeholder="Olivia Rhye">
					</div>

					<div class="block account_name">
						<label for="account_name">Account Name</label>
						<div class="subtext">Enter the account name</div>
						<input type="text" name="account_name" value="{{$o_account_name}}" id="account_name" placeholder="Olivia Rhye">
					</div>

					<div class="block bsb">
						<label for="expiry">BSB</label>
						<div class="subtext">Enter the bsb number</div>
						<input type="text" name="bsb" value="{{$o_bsb}}" id="bsb" placeholder="000000">
					</div>

					<div class="block receipt">
						<div class="left">
							<label for="bank_receipt">Upload Receipt</label>
							<div class="subtext">Browse to select receipt/invoice</div>
							<input type="file" name="bank_receipt" id="bank_receipt" class="d-none" onchange="this.files[0] ? document.querySelector('#bank_receipt_file_name').innerHTML = this.files[0].name : void(0)">
						</div>
						<div class="right">
							<a href="javascript:void(0)" onclick="document.querySelector('#bank_receipt').click()" class="button primary_button radio_status">Choose File</a>
						</div>
						<span id="bank_receipt_file_name" class="w-100"></span>
					</div>

				</div>
			</div>
			
		</section>



		<div class="submit_row">
			<div class="left">
				{{-- form-check and form-check-input class basically disables bootstrap styling on this element --}}
				<div class="check_wrap form-check">
					<input type="checkbox" name="terms" id="terms" class="form-check-input" required>
					<label for="terms">I agree to <a href="#">Clutch Terms of Service</a></label>
				</div>
			</div>
			<div class="right">
				<a href="{{ route('driver.profile', ['step' => 2]) }}" class="submit secondary_button mr-5">Back</a>
				<a href="javascript:void(0)" class="submit primary_button" onclick="this.validate('profile_step_3')">Submit</a>
				
			</div>
		</div>
		<input type="hidden" name="payment_option" id="payment_option" value="{{ $o_payment_option == 'bank' ? 'bank' : 'card'}}">
		{{-- end of Card Body --}}
	</div>
</div>
<script>
	function payment_option(el, status, value) {
		while(!el.classList.contains('payment_option')){
			el = el.parentElement;
		}
		for(let i of el.querySelectorAll('input')){
			i.disabled = !status;
		}
		for(let i of el.querySelectorAll('.radio_status')){
			if(status){ 
				i.classList.remove('disabled');
			}else{
				i.classList.add('disabled');
			}
		}
		document.querySelector('#payment_option').value = el.querySelector('.radio').dataset.radioValue;
	}

</script>
