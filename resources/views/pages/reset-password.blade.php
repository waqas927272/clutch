@extends('layouts.auth')

@section('content')
<div class="page register auth">
	<div class="inner">

		{{-- left --}}
		<div class="left">
			<div style="background-image:url({{ asset('img/car_bg.png') }})" alt="" class="bg_image"></div>
			<div class="inner_content">
				<div class="row top">
					<img src="{{ asset('img/logos/alt_white.png') }}" alt="" class="logo">
				</div>
				<div class="row text">
					<p>
						<span class="quote">“</span>
						Democratizing access to vehicles across africa. Add a vehicle or register as a driver to start earning today!
						<span class="quote">”</span>
					</p>
				</div>
			</div>
		</div>
		{{-- right --}}
		<div class="right">
			<div class="content">

				<div class="tab active">
					<h3 class="title">Reset Password</h3>
					<div class="subtitle">Enter new password.</div>

					<form method="POST" action="{{ route('password.store') }}" class="flex_form">
				        @csrf

				        <!-- Password Reset Token -->
				        <input type="hidden" name="token" value="{{ $request->route('token') }}">

						<div class="form-group">
							<label for="email">Email <span class="reqstar"></span></label>
							<input type="email" name="email" id="email" placeholder="Enter your email" value="{{$request->email}}" disabled>
							<input type="hidden" name="email" value="{{$request->email}}">
						</div>

						<div class="form-group">
							<label for="password">Password <span class="reqstar"></span></label>
							<input type="password" name="password" id="password" placeholder="Enter your password" required autofocus>
						</div>

						<div class="form-group">
							<label for="password_confirmation">Confirm Password <span class="reqstar"></span></label>
							<input type="password" name="password_confirmation" id="password_confirmation" placeholder="Enter your password again." required autofocus>
						</div>


						<div class="bottom_row">
							<a href="javascript:void(0)" class="button" onclick="validate(['basic'], this)">Send</a>
							<div class="text">
								Back to <a href="{{ route('login') }}">Login</a>
							</div>
						</div>

					</form>
				</div>

			</div>
		</div>


	</div> 
</div>
@endsection