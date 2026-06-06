@extends('layouts.admin')

@section('content')
<style>
	.driver_dp{
		width: 137px;
		height:137px;
		border-radius:100%;
		object-fit:cover;
	}
	.review_dp{
		width: 84px;
		height: 84px;
		border-radius:100%;
		margin-right: 10px;
		object-fit:cover;
	}
	.btn-primary {
		background-color:#0d6efd;
	}
	.btn-primary:hover {
		color: #fff;
		background-color: #0b5ed7;
		border-color: #0a58ca;
	}
</style>
<article class="listing-article">
	<div class="container-fluid pt-8">
		<div class="">
			<div class="rental-title-listing">
				<h1>Profile Info</h1>
			</div>
			<div class="driver-upper-row">
				<div class="verify-message-row mt-6">
					<div class="verified">
						<h1>
							Verified
						</h1>
						<img src="{{ asset('owner/images/verified.png') }}" alt="#.">
					</div>
					<div class="">
						<a href="{{ route('owner.chats', $driver->id) }}" class="btn btn-primary">Message</a>
					</div>
				</div>
				<div class="driver-cards-row">
					<div class="rating driver-card">
						<div class="rating-title">
							<h2>
								Rating
							</h2>
						</div>
						<div class="rating-star">
							{{ $driver->getRatingHTML() }}
							<span>
								{{ $driver->getAverageRating() }}/5
							</span>
						</div>
					</div>
					<div class="driver-card driver-card-profile">
						<div class="driver-id text-center px-4">
							<img src="{{ $driver->getProfilePic() }}" alt="#." class="mx-auto driver_dp">
							<h1>
								{{ $driver->getFullName() }}
							</h1>
							<p>
								{{ $driver->email }}
							</p>
							{{ $driver->getRatingHTML() }}
						</div>
					</div>
					<div class="driver-card">

						<div class="vahicle">
							<div class="rating-title">
								<h2>
									Numbers Of Car Rented
								</h2>
							</div>
							<div class="rating-star car-id">
								<img class="vahicle-img" src="{{ asset('owner/images/vehicle-car-profile-.png') }}" alt="#.">
								<span>
									{{ $driver->getRentedCarsCount() }}
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- RATING COMMENTS SECTION -->
			<div class="rating-comments">
				<div class="review-title">
					<h1>
						Reviews
					</h1>
				</div>
				<div class="row align-items-center pb-4">
					<div class="col-md-12">
						@foreach($reviews as $r)
						<div class="fisrt-profile d-flex align-items-center mt-4">
							<img src="{{ $r->user->getProfilePic() }}" alt="#." class="review_dp">
							<div class="profiler-comment">
								<h1>
									{{$r->user->getFullName()}} <span>{{ $r->getDate() }}</span>
									<div class="keyless-img">
										<img src="{{ asset('owner/images/key-star.png') }}" alt="star">
									</div>
									<p>
										{{ $r->text }}
									</p>

								</h1>
							</div>
						</div>
						@endforeach
						{{$reviews->links()}}
					</div>
				</div>
			</div>
			<!-- RATING COMMENTS SECTION -->
		</div>
	</div>


</article>
@endsection