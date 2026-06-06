@extends('layouts.driver')

@section('content')
<div class="page reservation dashboard">
	<div class="left">

		<div class="order">
			<div class="top_row">
				
				<div class="title">
					Orders
				</div>
				<div class="tm_tabs no_click" >
					<div class="filter {{$order->status == 'active' ? 'active' : ''}}" data="active">Active</div>
					<div class="filter {{$order->status == 'completed' ? 'active' : ''}}" data="completed">Completed</div>
				</div>
			</div>
			<div class="order_main">
				<div class="left_half images">
					<div class="tm_sync_slider">
						@foreach($images as $i)
						<img src="{{$i->getUrl()}}" alt="">
						@endforeach
					</div>
					<div class="tm_sync_nav">
						@foreach($images as $i)
						<div class="img"><img src="{{$i->getUrl()}}" alt=""></div>
						@endforeach
					</div>
				</div>
				<div class="right_half meta">
					<div class="title_row card_row">
						<div class="title">{{$listing->getFullName()}}</div>
						<div class="rating">
							<svg width="98" height="16" viewBox="0 0 98 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.42105 12.8589L13.6253 16L12.2442 10.08L16.8421 6.09684L10.7874 5.58316L8.42105 0L6.05474 5.58316L0 6.09684L4.59789 10.08L3.21684 16L8.42105 12.8589Z" fill="#FFD748"/><path d="M28.4621 12.8589L33.6663 16L32.2852 10.08L36.8831 6.09684L30.8284 5.58316L28.4621 0L26.0958 5.58316L20.041 6.09684L24.6389 10.08L23.2579 16L28.4621 12.8589Z" fill="#FFD748"/><path d="M48.506 12.8589L53.7102 16L52.3292 10.08L56.9271 6.09684L50.8723 5.58316L48.506 0L46.1397 5.58316L40.085 6.09684L44.6829 10.08L43.3018 16L48.506 12.8589Z" fill="#FFD748"/><path d="M68.547 12.8589L73.7512 16L72.3702 10.08L76.9681 6.09684L70.9133 5.58316L68.547 0L66.1807 5.58316L60.126 6.09684L64.7239 10.08L63.3428 16L68.547 12.8589Z" fill="#FFD748"/><path d="M88.588 12.8589L93.7923 16L92.4112 10.08L97.0091 6.09684L90.9544 5.58316L88.588 0L86.2217 5.58316L80.167 6.09684L84.7649 10.08L83.3838 16L88.588 12.8589Z" fill="#FFD748"/></svg>
						</div>
					</div>

					<div class="date_row card_row pickup">
						<div class="label">Pickup Date</div>
						<div class="value">{{ date('M d, Y, h:i a',strtotime($order->start_date)) }}</div>
					</div>

					<div class="date_row card_row return">
						<div class="label">Return Date</div>
						<div class="value">{{ date('M d, Y, h:i a',strtotime($order->end_date)) }}</div>
					</div>

					<div class="details_row card_row">
						<div class="label">Details</div>
					</div>

					<div class="meta_row card_row">
						<div class="row">
							<div class="label">Owner Name:</div>
							<div class="value">{{ $user->getFullName() }}</div>
						</div>
						<div class="row">
							<div class="label">Fuel type:</div>
							<div class="value">{{ $listing->fuel }}</div>
						</div>
						<div class="row">
							<div class="label">Days Of Driving:</div>
							<div class="value">{{ $order->get_remaining_days() }} / {{ $order->get_days() }} Days</div>
						</div>
						<div class="row">
							<div class="label">Status:</div>
							<div class="value"><div class="pill {{$order->status}}">{{ucfirst($order->status) }}</div></div>
						</div>
						
					</div>

					<div class="costs_row card_row">
						<div class="row">
							<div class="label">Sub Total:</div>
							<div class="value">${{ number_format($order->price) }}</div>
						</div>
						<div class="row">
							<div class="label">Transactions Fee:</div>
							<div class="value">$9.3</div>
						</div>
						<div class="row">
							<div class="label">Insurance Fee:</div>
							<div class="value">$20.00</div>
						</div>
						<div class="row">
							<div class="label">Total Price:</div>
							<div class="value">${{ number_format($order->price + 29.3) }}</div>
						</div>
						
					</div>
				</div>
			</div>
		</div>


	</div>
	<div class="right map">
		<div id="map"></div>
	</div>
	

</div>
@endsection