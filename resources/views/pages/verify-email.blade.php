@extends('layouts.auth')

@section('content')
<div class="page login auth">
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

				
				<h3 class="title">Almost There</h3>
				<div class="subtitle">Check your email for verification link.</div>
				<form action="javascript:void(0)">
					<div class="bottom_row">
						<a href="javascript:void(0)" class="button" onclick="document.querySelector('#resend_form').submit()">Resend</a>
						<div class="text">
							 <a href="{{ route('logout') }}">logout?</a>
						</div>
					</div>
				</form>

				<div class="mt-4 hidden items-center justify-between">
					<form method="POST" id="resend_form" action="{{ route('verification.send') }}">
						@csrf

						<div>
							<x-primary-button>
								{{ __('Resend Verification Email') }}
							</x-primary-button>
						</div>
					</form>
				</div>
			</div>
		</div>


	</div> 
</div>
@endsection