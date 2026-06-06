@extends('layouts.driver')

@section('content')

<div class="page wallet dashboard article-container mr-4">
	<div class="left left-top dashboard-left-full static">
		<div class="main_title_row wallet-main-title">
			<div class="title_left wallet-title-left">
				My Wallet
			</div>
			<div class="buttons_right">
				<a href="javascript:void(0)" class="button blue" onclick="toggle_withdraw()">Withdraw</a>
			</div>
		</div>
		<div class="balance_row wallet-card-row">
			<div class="card wallet-card avail">
				<div class="card_title">Available Balance</div>
				<div class="value">{{$user->getBalance()}}</div>
			</div>
			<div class="card wallet-card total_trans">
				<div class="card_title">Total Transactions</div>
				<div class="value">{{number_format(count($transactions))}}</div>
			</div>
			<div class="card wallet-card referral">
				<div class="card_title">Total Referral Bonus</div>
				<div class="value">{{tm_curr()}}298</div>
			</div>
			<div class="card wallet-card tot_orders">
				<div class="card_title">Total Orders</div>
				<div class="value">{{number_format(count($orders))}}</div>
			</div>
		</div>
		<div class="orders">
			<div class="top_row card_top_row">
				<div class="title">
					Transactions
				</div>
			</div>
			<table class="orders_table main_table tm_table" id="tm_datatable">
				<thead class="table_head">
					<th>Transaction ID</th>
					<th class="face_row">Amount</th>
					<th>Description</th>
					<th>Owner Name</th>
					<th>Date</th>
					<th>Actions</th>
				</thead>
				<tbody>
					@foreach($transactions as $t)

					@php
					$amount = $t->amount;
					$p = ($amount >= 0);
					$c = $p ? 'green' : 'red';
					@endphp
					<tr class="{{$c}}">
						<td>{{ $t->id }}</td>
						<td data-col_val="{{$amount}}" class="{{ $c }} face_row">{{$p ? '+' : '-'}}${{ number_format(abs($amount)) }}</td>
						<td>{{ Str::limit($t->description, 30, '...') }}</td>
						<td>{{ $t->user->getFullName() }}</td>
						<td>{{ $t->getDate('F d, Y') }}</td>
						<td class="actions_column">
							<a href="#" class="view">
								<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_791_6396)"><path d="M0.833984 10.0002C0.833984 10.0002 4.16732 3.3335 10.0007 3.3335C15.834 3.3335 19.1673 10.0002 19.1673 10.0002C19.1673 10.0002 15.834 16.6668 10.0007 16.6668C4.16732 16.6668 0.833984 10.0002 0.833984 10.0002Z" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 12.5C11.3807 12.5 12.5 11.3807 12.5 10C12.5 8.61929 11.3807 7.5 10 7.5C8.61929 7.5 7.5 8.61929 7.5 10C7.5 11.3807 8.61929 12.5 10 12.5Z" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0_791_6396"><rect width="20" height="20" fill="white"/></clipPath></defs></svg>
							</a>
						</td>
					</tr>
					@endforeach

				</tbody>
			</table>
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
			if(el.classList.contains('disabled')){
				return;
			}
			var amount = document.querySelector('#withdraw_form #amount').value;
			if(amount > {{$user->balance}}){
				notifier.alert('You do not have sufficient funds.');
				return;
			}
			if(!amount || amount == 0){
				notifier.alert('Please enter an amount.');
				return;
			}
			// document.querySelector('#withdraw_form').submit();
			el.classList.add('disabled');
			notifier.info('Please wait....');
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': "{{csrf_token()}}"
				}
			});
			$.ajax({
				type: "POST",
				url: '{{ route('paystack.withdraw') }}',
				data: {'amount': amount,},
				success: function (response) {
					json = JSON.parse(response);
					console.log(json);
					toggle_withdraw();
					el.classList.remove('disabled');
					if(json.status){
						notifier.info(json.message);
						toggle_otp();
						transfer_code = json.data.transfer_code;
					}else{
						notifier.alert(json.message);
					}
					if(json.redirect){
						setTimeout(()=>{
							window.location = json.redirect;
						}, 5000);
					}
				},
				error: function (error) {
					console.error(error);
				},
			});
		}
		function finalize_withdraw(el) {
			if(el.classList.contains('disabled')){
				return;
			}
			var otp = document.querySelector('#otp_form #otp').value;
			if(!otp){
				notifier.alert('Please enter the OTP.');
				return;
			}
			
			el.classList.add('disabled');
			notifier.info('Please wait....');
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': "{{csrf_token()}}"
				}
			});
			$.ajax({
				type: "POST",
				url: '{{ route('paystack.withdraw.otp') }}',
				data: {
					otp: otp,
					transfer_code:transfer_code
				},
				success: function (response) {
					json = JSON.parse(response);
					console.log(json);
					toggle_otp();
					el.classList.remove('disabled');
					if(json.status){
						notifier.info(json.message);
						// do whatever else necessary
					}else{
						notifier.alert(json.message);
					}
				},
				error: function (error) {
					console.error(error);
				},
			});
		}
	</script>
</div>
<style>
	.popup:not(.active){
		display: none;
	}
	.popup .overlay{
		position: fixed;
		z-index: 14;
		width: 100%;
		height:100%;
		top:0;
		left:0;
		background: #0000005e;
	}
	.popup .content{
		position: fixed;
		z-index: 15;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		background: white;
		padding: 2rem;
		border-radius: 10px;
	}
	.popup .content .title{
		color: #141F2B;
		font-size: 20px;
		font-weight: 600;
		padding-bottom: 12px;
		border-bottom: 1px solid #E0E0E0;
		margin-bottom: 14px;
	}
	.popup .content .submit{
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
	.popup .content .submit.disabled{
		background: #ccc;
		cursor: not-allowed;
	}
</style>
{{-- Withdraw Popup --}}
<div class="popup withdraw_popup">
	<div class="overlay" onclick="toggle_withdraw()"></div>
	<div class="content">
		
		<h3 class="title">Withdraw</h3>
		<form action="javascript:void(0)" method="post" id="withdraw_form">
			@csrf
			<div class="form-group">
				<label for="amount">Enter amount</label>
				<input type="number" id="amount" name="amount" onkeypress="return isNumberKey(event)" min=0 max="{{$user->balance}}" placeholder="Enter amount in {{tm_curr()}}">
			</div>
			<button type="button" class="submit" onclick="validate_withdraw(this)">Withdraw</button>
		</form>
	</div>
</div>
{{-- OTP Popup --}}
<div class="popup otp_popup">
	<div class="overlay" onclick=""></div>
	<div class="content">
		
		<h3 class="title">Withdraw OTP</h3>
		<form action="javascript:void(0)" method="post" id="otp_form">
			@csrf
			<div class="form-group">
				<label for="otp">Enter OTP</label>
				<input type="text" id="otp" name="otp" placeholder="Enter the OTP received on your phone.">
			</div>
			<button type="button" class="submit" onclick="finalize_withdraw(this)">Submit</button>
		</form>
	</div>
</div>

@endsection
