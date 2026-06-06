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
					<h3 class="title">Forgot Password</h3>
					<div class="subtitle"></div>

					<form action="{{ route('password.email') }}" class="flex_form" method="post">
						@csrf

						<div class="form-group">
							<label for="email">Email <span class="reqstar"></span></label>
							<input type="text" name="email" id="email" placeholder="Enter your email" :value="old('email')" required autofocus>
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
@if (session('status'))
<script>
	window.addEventListener('load', function() {
		notifier.success('{{session('status')}}')
	});

</script>
@endif
@endsection