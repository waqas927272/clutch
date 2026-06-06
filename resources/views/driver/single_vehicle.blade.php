@extends('layouts.driver')

@section('content')
<div class="page single_vehicle dashboard">
	<div class="left">
		<div class="main">

			<div class="top">
				<div class="tm_carousel">
					<img src="{{asset('img/c1.jpg')}}" alt="">
					<img src="{{asset('img/c2.jpg')}}" alt="">
					<img src="{{asset('img/c3.jpg')}}" alt="">
					<img src="{{asset('img/c4.jpg')}}" alt="">
					<img src="{{asset('img/c5.jpg')}}" alt="">
				</div>
			</div>
			<div class="bottom meta">
				<div class="title_row">
					<div class="title">
						2013 PRIUS Toyota
					</div>
					<div class="title_right">
						<div class="label">Price: </div>
						<div class="price">$31</div>
						<div class="duration">/Day</div>
					</div>
				</div>

				<form action="#" method="post" class="request_box">
					@csrf
					<div class="top_row">

						<div class="input-group">
							<label for="start_date">When would you like to start? <span class="reqstar"></span></label>
							<div class="input">
								<input type="text" name="start_date" id="start_date" placeholder="March 14, 2023">
								<div class="append">
									<svg width="84" height="46" viewBox="0 0 84 46" fill="none"
										xmlns="http://www.w3.org/2000/svg">
										<path d="M0 0H74C79.5228 0 84 4.47715 84 10V36C84 41.5228 79.5229 46 74 46H0V0Z"
											fill="#336AEA" fill-opacity="0.16" />
										<path
											d="M49.889 14.3444H47.5082V12.6147C47.5082 12.2929 47.2257 11.9858 46.894 12.0005C46.732 12.0034 46.5774 12.069 46.4628 12.1836C46.3482 12.2981 46.2826 12.4527 46.2797 12.6147V14.3444H37.6804V12.6147C37.6804 12.2929 37.3979 11.9858 37.0662 12.0005C36.9042 12.0034 36.7496 12.069 36.635 12.1836C36.5204 12.2981 36.4548 12.4527 36.452 12.6147V14.3444H34.0712C33.257 14.3454 32.4764 14.6693 31.9006 15.245C31.3249 15.8208 31.001 16.6014 31 17.4156V30.9288C31 32.6229 32.3783 34 34.0712 34H49.8878C51.5818 34 52.959 32.6229 52.959 30.9288V17.4156C52.9583 16.6015 52.6347 15.8209 52.0591 15.2451C51.4836 14.6693 50.7031 14.3454 49.889 14.3444ZM34.0712 15.5729H36.452V16.3002C36.452 16.622 36.7345 16.9291 37.0662 16.9144C37.3991 16.8997 37.6804 16.6441 37.6804 16.3002V15.5729H46.2797V16.3002C46.2797 16.622 46.5623 16.9291 46.894 16.9144C47.2269 16.8997 47.5082 16.6441 47.5082 16.3002V15.5729H49.8878C50.9037 15.5729 51.7305 16.3997 51.7305 17.4156V19.3615H32.2285V17.4156C32.2285 16.3997 33.0552 15.5729 34.0712 15.5729ZM49.889 32.7715H34.0712C33.0552 32.7715 32.2285 31.9448 32.2285 30.9288V20.59H51.7305V30.9288C51.7305 31.4173 51.5365 31.8858 51.1912 32.2314C50.8459 32.5769 50.3775 32.7712 49.889 32.7715Z"
											fill="#141F2B" stroke="#141F2B" />
									</svg>
								</div>
							</div>
						</div>

						<div class="input-group">
							<label for="duration">How many days will you be driving? <span
									class="reqstar"></span></label>
							<input type="number" name="duration" id="duration" value="2" class="no_arrows">
						</div>

					</div>


					<div class="bottom_row">
						<div class="title">Rental Price</div>

						<div class="input base_price">
							<input type="text" value="$31.00 * 2 Days" disabled>
							<div class="append">$62.00</div>
						</div>

						<div class="input transaction_fee">
							<input type="text" value="Transaction Fee (15%)" disabled>
							<div class="append">$62.00</div>
						</div>

						<div class="input insurance_fee">
							<input type="text" value="Insurance Fee ($21.27*2Days)" disabled>
							<div class="append">$9.3</div>
						</div>

						<div class="group">
							<div class="label">Total:</div>
							<div class="value"> $ 126.54</div>
						</div>

					</div>

					<div class="submit_row">
						<a href="javascript:void(0)" class="submit">Submit Request</a>
					</div>

					<div class="subtext">You will not be charged for the car until rental is approved</div>

				</form>
			</div>
			{{-- end of Main --}}
		</div>


		<div class="description_section">
			{{-- Sub Description --}}
			<div class="subsection description">
				<div class="title_row">
					<div class="title">
						Car Description
					</div>
					<div class="right share">
						Share
						<svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M17.696 7.46667L13.6536 3.42422C13.3386 3.10924 12.8 3.33232 12.8 3.77777V4.76457C12.8 5.01185 12.6192 5.22199 12.3747 5.25895L11.8827 5.33333C8.0236 5.87951 5.20924 7.66582 3.35127 10.4083C3.0617 10.8358 3.58624 11.3238 4.04802 11.0929C6.20152 10.0161 8.74244 9.49333 11.7333 9.49333H12.3C12.5761 9.49333 12.8 9.71719 12.8 9.99333V12.3627M10.6667 10.5813C6.79439 10.7633 3.8156 11.9301 1.50177 14.2248C1.11928 14.6041 0.41963 14.2608 0.586775 13.7487C2.02406 9.34523 5.17585 5.36667 11.3025 4.33372C11.5478 4.29235 11.7333 4.08184 11.7333 3.83302V1.20711C11.7333 0.761654 12.2719 0.538571 12.5869 0.853553L18.8464 7.11311C19.0417 7.30838 19.0417 7.62496 18.8464 7.82022L12.5869 14.0798C12.2719 14.3948 11.7333 14.1717 11.7333 13.7262V11.06C11.7333 10.7839 11.5095 10.56 11.2334 10.566C11.0464 10.5701 10.858 10.5757 10.6667 10.5813Z"
								fill="#336AEA" />
							<path
								d="M17.696 7.46667L13.6536 3.42422C13.3386 3.10924 12.8 3.33232 12.8 3.77777V4.76457C12.8 5.01185 12.6192 5.22199 12.3747 5.25895L11.8827 5.33333C8.0236 5.87951 5.20924 7.66582 3.35127 10.4083C3.0617 10.8358 3.58624 11.3238 4.04802 11.0929C6.20152 10.0161 8.74244 9.49333 11.7333 9.49333H12.3C12.5761 9.49333 12.8 9.71719 12.8 9.99333V12.3627M10.6667 10.56V10.5813M10.6667 10.5813C6.79439 10.7633 3.8156 11.9301 1.50177 14.2248C1.11928 14.6041 0.41963 14.2608 0.586775 13.7487C2.02406 9.34523 5.17585 5.36667 11.3025 4.33372C11.5478 4.29235 11.7333 4.08184 11.7333 3.83302V1.20711C11.7333 0.761654 12.2719 0.538571 12.5869 0.853553L18.8464 7.11311C19.0417 7.30838 19.0417 7.62496 18.8464 7.82022L12.5869 14.0798C12.2719 14.3948 11.7333 14.1717 11.7333 13.7262V11.06C11.7333 10.7839 11.5095 10.56 11.2334 10.566C11.0464 10.5701 10.858 10.5757 10.6667 10.5813Z"
								stroke="#336AEA" stroke-width="0.5" />
						</svg>
					</div>
				</div>
				<div class="description inner">
					How the adventure ended will be seen anon. Aouda was anxious, though she said nothing. As for
					Passepartout, he thought Mr. Fogg’s manoeuvre simply glorious. The captain had said “between eleven
					and twelve knots,” and the Henrietta confirmed his prediction.During the first days, they went along
					smoothly enough. Aouda was anxious though she said nothing. As for Passepartout thought Mr. Fogg’s
					manovre simply glorious. The captain had said “betwen eleven and twve knots,” and the Henrietta said
					the confirmed his she said nothing prediction. There are many variations of passages of Lorem Ipsum
					available, but the majority have suffered alteration in some form, by injected.
				</div>
				<div class="mileage_meta">
					<div class="car_mileage row">
						<div class="icon">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path
									d="M4.5 2.84211C4.31156 2.84211 4.13083 2.91696 3.99758 3.05021C3.86433 3.18346 3.78947 3.36419 3.78947 3.55263V7.81579C3.78947 8.208 4.10779 8.52632 4.5 8.52632H9.71053C9.89897 8.52632 10.0797 8.45146 10.2129 8.31821C10.3462 8.18496 10.4211 8.00423 10.4211 7.81579V3.55263C10.4211 3.36419 10.3462 3.18346 10.2129 3.05021C10.0797 2.91696 9.89897 2.84211 9.71053 2.84211H4.5ZM5.21053 7.10526V4.26316H9V7.10526H5.21053ZM3.55263 0C2.86167 0 2.19901 0.274482 1.71043 0.763064C1.22185 1.25165 0.947368 1.9143 0.947368 2.60526V16.5789H0.710526C0.522083 16.5789 0.341358 16.6538 0.208108 16.7871C0.0748587 16.9203 0 17.101 0 17.2895C0 17.4779 0.0748587 17.6586 0.208108 17.7919C0.341358 17.9251 0.522083 18 0.710526 18H13.5C13.6884 18 13.8692 17.9251 14.0024 17.7919C14.1357 17.6586 14.2105 17.4779 14.2105 17.2895C14.2105 17.101 14.1357 16.9203 14.0024 16.7871C13.8692 16.6538 13.6884 16.5789 13.5 16.5789H13.2632V14.8708C13.6596 15.0747 14.1019 15.1731 14.5473 15.1568C14.9928 15.1405 15.4267 15.0099 15.8072 14.7776C16.1877 14.5453 16.502 14.2191 16.7201 13.8303C16.9383 13.4415 17.0527 13.0032 17.0526 12.5574V7.02663C17.0526 6.46293 16.8698 5.91443 16.5316 5.46347L15.4895 4.07368C15.3764 3.92293 15.2081 3.82326 15.0215 3.79661C14.835 3.76996 14.6455 3.81851 14.4947 3.93158C14.344 4.04465 14.2443 4.21297 14.2177 4.39952C14.191 4.58607 14.2396 4.77556 14.3526 4.92632L15.3947 6.31611C15.5482 6.52074 15.6316 6.77084 15.6316 7.02663V12.5574C15.6316 12.7123 15.6011 12.8656 15.5418 13.0087C15.4825 13.1518 15.3956 13.2819 15.2861 13.3914C15.1766 13.5009 15.0466 13.5878 14.9035 13.6471C14.7604 13.7063 14.607 13.7368 14.4521 13.7368C14.2972 13.7368 14.1438 13.7063 14.0007 13.6471C13.8576 13.5878 13.7276 13.5009 13.6181 13.3914C13.5086 13.2819 13.4217 13.1518 13.3624 13.0087C13.3031 12.8656 13.2726 12.7123 13.2726 12.5574V10.8947C13.2725 10.8563 13.2694 10.818 13.2632 10.7801V2.60526C13.2632 2.26314 13.1958 1.92436 13.0648 1.60827C12.9339 1.29219 12.742 1.00498 12.5001 0.763064C12.2582 0.521143 11.971 0.329241 11.6549 0.198314C11.3388 0.0673871 11 0 10.6579 0H3.55263ZM11.8421 16.5789H2.36842V2.60526C2.36842 1.95158 2.89895 1.42105 3.55263 1.42105H10.6579C11.3116 1.42105 11.8421 1.95158 11.8421 2.60526V16.5789Z"
									fill="#336AEA" />
							</svg>
						</div>
						<div class="text">Great gas mileage. Very clean.</div>
					</div>

					<div class="mileage_allowed row">
						<div class="icon">
							<svg width="17" height="18" viewBox="0 0 17 18" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path
									d="M13.2339 2.94814C13.1146 2.82819 12.9728 2.73312 12.8165 2.66845C12.6602 2.60378 12.4927 2.5708 12.3236 2.57143H7.71429V0H6.42857V2.57143H1.28571C0.944826 2.57177 0.617998 2.70734 0.376953 2.94838C0.135909 3.18943 0.000340378 3.51625 0 3.85714V7.71429C0.000340378 8.05517 0.135909 8.382 0.376953 8.62305C0.617998 8.86409 0.944826 8.99966 1.28571 9H6.42857V18H7.71429V9H12.3242C12.4932 9.00054 12.6607 8.96752 12.8168 8.90286C12.973 8.83819 13.1147 8.74316 13.2339 8.62329L16.0714 5.78571L13.2339 2.94814ZM12.3236 7.71429H1.28571V3.85714H12.3249L14.2534 5.78571L12.3236 7.71429Z"
									fill="#336AEA" />
							</svg>
						</div>
						<div class="text">Mileage Allowed: <div class="highlighted">550 mi/day</div>
						</div>
					</div>

					<div class="location row">
						<div class="icon">
							<svg width="15" height="18" viewBox="0 0 15 18" fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path
									d="M12.8571 7.07143C12.8571 5.53696 12.2476 4.06534 11.1625 2.98031C10.0775 1.89528 8.6059 1.28571 7.07143 1.28571C5.53696 1.28571 4.06534 1.89528 2.98031 2.98031C1.89528 4.06534 1.28571 5.53696 1.28571 7.07143C1.28571 9.44486 3.18471 12.5383 7.07143 16.2437C10.9581 12.5383 12.8571 9.44486 12.8571 7.07143ZM7.07143 18C2.35671 13.7147 0 10.071 0 7.07143C0 5.19597 0.745024 3.39732 2.07117 2.07117C3.39732 0.745024 5.19597 0 7.07143 0C8.94689 0 10.7455 0.745024 12.0717 2.07117C13.3978 3.39732 14.1429 5.19597 14.1429 7.07143C14.1429 10.071 11.7861 13.7147 7.07143 18Z"
									fill="#336AEA" />
								<path
									d="M7.07122 8.99979C7.58271 8.99979 8.07325 8.7966 8.43493 8.43493C8.7966 8.07325 8.99979 7.58271 8.99979 7.07122C8.99979 6.55973 8.7966 6.06919 8.43493 5.70751C8.07325 5.34584 7.58271 5.14265 7.07122 5.14265C6.55973 5.14265 6.06919 5.34584 5.70751 5.70751C5.34584 6.06919 5.14265 6.55973 5.14265 7.07122C5.14265 7.58271 5.34584 8.07325 5.70751 8.43493C6.06919 8.7966 6.55973 8.99979 7.07122 8.99979ZM7.07122 10.2855C6.21874 10.2855 5.40117 9.94686 4.79838 9.34406C4.19558 8.74127 3.85693 7.9237 3.85693 7.07122C3.85693 6.21874 4.19558 5.40117 4.79838 4.79838C5.40117 4.19558 6.21874 3.85693 7.07122 3.85693C7.9237 3.85693 8.74127 4.19558 9.34406 4.79838C9.94686 5.40117 10.2855 6.21874 10.2855 7.07122C10.2855 7.9237 9.94686 8.74127 9.34406 9.34406C8.74127 9.94686 7.9237 10.2855 7.07122 10.2855Z"
									fill="#336AEA" />
							</svg>
						</div>
						<div class="text">Location: <div class="highlighted">15 min</div> away for you</div>
					</div>
				</div>
			</div>

			{{-- Sub Features --}}
			<div class="subsection features">
				<div class="title_row">
					<div class="title">
						Features
					</div>
				</div>
				<div class="features inner">
					<ul>
						<li>Smart Keyless Start</li>
						<li>Advanced Power Steering</li>
						<li>Dual-zone Climate Control</li>
						<li>High-Resolution Touchscreen Infotainment System</li>
						<li>Premium Leather Upholstery</li>
						<li>Panoramic Sunroof</li>
						<li>Adaptive Cruise Control</li>
						<li>360-degree Surround View Camera</li>
						<li>Hybrid Engine Technology</li>
						<li>Wireless Phone Charging Pad</li>
						<li>Intelligent Voice Command System</li>
						<li>Sport-tuned Suspension</li>
						<li>LED Matrix Headlights</li>
						<li>Driver Assistance Package</li>
						<li>Enhanced Sound System with Subwoofer</li>
						<li>Hands-free Power Tailgate</li>
						<li>Eco Mode for Improved Fuel Efficiency</li>
						<li>Blind Spot Monitoring System</li>
						<li>Lane-Keeping Assist</li>
						<li>High-Performance Braking System</li>
					</ul>
				</div>
			</div>

			{{-- Sub Owner --}}
			<div class="subsection owner">
				<div class="title_row">
					<div class="title">
						Car Owner
					</div>
				</div>
				<div class="owner inner">
					<div class="profile left">
						<div class="part part_image">
							<div class="image" style="background-image: url({{asset('img/dp.png')}});"></div>
						</div>
						<div class="part part_text">
							<div class="name">Matthew Stetter </div>
							<div class="rating">
								<svg width="61" height="10" viewBox="0 0 61 10" fill="none"
									xmlns="http://www.w3.org/2000/svg">
									<path
										d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
										fill="#FFD748" />
									<path
										d="M17.7895 8.03684L21.0422 10L20.179 6.3L23.0527 3.81053L19.2685 3.48947L17.7895 0L16.3106 3.48947L12.5264 3.81053L15.4001 6.3L14.5369 10L17.7895 8.03684Z"
										fill="#FFD748" />
									<path
										d="M30.3159 8.03684L33.5685 10L32.7054 6.3L35.579 3.81053L31.7948 3.48947L30.3159 0L28.8369 3.48947L25.0527 3.81053L27.9264 6.3L27.0633 10L30.3159 8.03684Z"
										fill="#FFD748" />
									<path
										d="M42.8423 8.03684L46.0949 10L45.2317 6.3L48.1054 3.81053L44.3212 3.48947L42.8423 0L41.3633 3.48947L37.5791 3.81053L40.4528 6.3L39.5896 10L42.8423 8.03684Z"
										fill="#FFD748" />
									<path
										d="M55.3686 8.03684L58.6213 10L57.7581 6.3L60.6318 3.81053L56.8476 3.48947L55.3686 0L53.8897 3.48947L50.1055 3.81053L52.9792 6.3L52.116 10L55.3686 8.03684Z"
										fill="#FFD748" />
								</svg>
							</div>
						</div>
					</div>
					<div class="right message">
						Message
						<svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path
								d="M3.678 11.894C3.7818 11.9982 3.86133 12.124 3.91094 12.2625C3.96055 12.4009 3.97901 12.5486 3.965 12.695C3.89472 13.3726 3.76148 14.0421 3.567 14.695C4.962 14.372 5.814 13.998 6.201 13.802C6.4205 13.6908 6.67329 13.6645 6.911 13.728C7.59243 13.9097 8.29477 14.0011 9 14C12.996 14 16 11.193 16 8C16 4.808 12.996 2 9 2C5.004 2 2 4.808 2 8C2 9.468 2.617 10.83 3.678 11.894ZM3.185 15.799C2.94807 15.846 2.71037 15.889 2.472 15.928C2.272 15.96 2.12 15.752 2.199 15.566C2.28779 15.3566 2.36918 15.1441 2.443 14.929L2.446 14.919C2.694 14.199 2.896 13.371 2.97 12.6C1.743 11.37 1 9.76 1 8C1 4.134 4.582 1 9 1C13.418 1 17 4.134 17 8C17 11.866 13.418 15 9 15C8.20765 15.0011 7.41859 14.8982 6.653 14.694C6.133 14.957 5.014 15.436 3.185 15.799Z"
								fill="#336AEA" stroke="#336AEA" stroke-width="0.5" />
						</svg>
					</div>
				</div>
			</div>


			{{-- Sub reviews --}}
			<div class="subsection reviews">
				<div class="title_row">
					<div class="title">
						Reviews
					</div>
				</div>
				<div class="inner reviews">

					@for($i=0;$i<5;$i++) <div class="review">
						<div class="image" style="background-image: url({{asset('img/dp.png')}});"></div>
						<div class="rows">
							<div class="row title_row">
								<div class="name">
									John Doe
								</div>
								<div class="time">
									7 days ago
								</div>
							</div>
							<div class="row rating_row">
								<svg width="61" height="10" viewBox="0 0 61 10" fill="none"
									xmlns="http://www.w3.org/2000/svg">
									<path
										d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
										fill="#FFD748" />
									<path
										d="M17.7895 8.03684L21.0422 10L20.179 6.3L23.0527 3.81053L19.2685 3.48947L17.7895 0L16.3106 3.48947L12.5264 3.81053L15.4001 6.3L14.5369 10L17.7895 8.03684Z"
										fill="#FFD748" />
									<path
										d="M30.3159 8.03684L33.5685 10L32.7054 6.3L35.579 3.81053L31.7948 3.48947L30.3159 0L28.8369 3.48947L25.0527 3.81053L27.9264 6.3L27.0633 10L30.3159 8.03684Z"
										fill="#FFD748" />
									<path
										d="M42.8423 8.03684L46.0949 10L45.2317 6.3L48.1054 3.81053L44.3212 3.48947L42.8423 0L41.3633 3.48947L37.5791 3.81053L40.4528 6.3L39.5896 10L42.8423 8.03684Z"
										fill="#E3E3E3" />
									<path
										d="M55.3686 8.03684L58.6213 10L57.7581 6.3L60.6318 3.81053L56.8476 3.48947L55.3686 0L53.8897 3.48947L50.1055 3.81053L52.9792 6.3L52.116 10L55.3686 8.03684Z"
										fill="#E3E3E3" />
								</svg>
							</div>
							<div class="row text_row">
								“Porem ipsum dolor sit amet, consectetur adipiscing elit. Etiam eu turpis moles tie,
								dictum est a, mattis tellus. Sed dignissim, metus nec fringilla accumsan, ris us sem
								sollicitudin lacus, ut interdum tellus elit sed risus.”
							</div>
						</div>
				</div>
				@endfor


			</div>
		</div>


		{{-- Sub Write Review --}}
		<div class="subsection write_review">
			<div class="title_row">
				<div class="title">
					Write a Review
				</div>
			</div>
			<div class="inner write_review">

				<form action="#">
					@csrf

					<div class="input-group">
						<label for="name">Full Name <span class="reqstar"></span></label>
						<input type="text" name="name" id="name" placeholder="Full name (Required)">
					</div>

					<div class="input-group">
						<label for="email">Email <span class="reqstar"></span></label>
						<input type="email" name="email" id="email" placeholder="Email address (Required)">
					</div>

					<div class="input-group full_width">
						<label for="review">Review <span class="reqstar"></span></label>
						<textarea name="review" id="review" cols="30" rows="10"></textarea>
					</div>

					<div class="bottom_row">
						<div class="left">
							<div class="label">Give a rating</div>
							<div class="rating">
								<svg width="110" height="18" viewBox="0 0 110 18" fill="none"
									xmlns="http://www.w3.org/2000/svg">
									<path
										d="M9.47368 14.4663L15.3284 18L13.7747 11.34L18.9474 6.85895L12.1358 6.28105L9.47368 0L6.81158 6.28105L0 6.85895L5.17263 11.34L3.61895 18L9.47368 14.4663Z"
										fill="#FFD748" />
									<path
										d="M32.021 14.4663L37.8758 18L36.3221 11.34L41.4947 6.85895L34.6832 6.28105L32.021 0L29.3589 6.28105L22.5474 6.85895L27.72 11.34L26.1663 18L32.021 14.4663Z"
										fill="#FFD748" />
									<path
										d="M54.5689 14.4663L60.4236 18L58.87 11.34L64.0426 6.85895L57.231 6.28105L54.5689 0L51.9068 6.28105L45.0952 6.85895L50.2678 11.34L48.7142 18L54.5689 14.4663Z"
										fill="#FFD748" />
									<path
										d="M77.1158 14.4663L82.9705 18L81.4168 11.34L86.5895 6.85895L79.7779 6.28105L77.1158 0L74.4537 6.28105L67.6421 6.85895L72.8147 11.34L71.261 18L77.1158 14.4663Z"
										fill="#E3E3E3" />
									<path
										d="M99.6631 14.4663L105.518 18L103.964 11.34L109.137 6.85895L102.325 6.28105L99.6631 0L97.001 6.28105L90.1895 6.85895L95.3621 11.34L93.8084 18L99.6631 14.4663Z"
										fill="#E3E3E3" />
								</svg>
							</div>
						</div>
						<div class="right">
							<a href="javascript:void(0)" class="submit">Submit Review</a>
						</div>
					</div>


				</form>


			</div>
		</div>

		{{-- End of Description Section --}}
	</div>

	<div class="similar_section">
		{{-- Similar Cars Sub --}}
		<div class="subsection similar_cars">
			<div class="title_row">
				<div class="title">
					Similar cars that you might like
				</div>
			</div>
			<div class="inner similar_cars">
				<div class="listing">
					@for($i=0;$i<4;$i++) {{-- Listing Item --}} <div class="item">
						<div class="left" style="background-image: url(<?= asset('img/car2.png') ?>);"></div>
						<div class="right">
							<div class="top">
								<div class="top_left">
									<h3 class="title">2013 PRIUS Toyota</h3>
								</div>
								<div class="top_right">
									<div class="label">Price: </div>
									<div class="price">$31</div>
									<div class="duration">/Day</div>
								</div>
							</div>
							<div class="bottom">
								<div class="sub_left">

									<div class="car_mileage row">
										<div class="icon">
											<svg width="18" height="18" viewBox="0 0 18 18" fill="none"
												xmlns="http://www.w3.org/2000/svg">
												<path
													d="M4.5 2.84211C4.31156 2.84211 4.13083 2.91696 3.99758 3.05021C3.86433 3.18346 3.78947 3.36419 3.78947 3.55263V7.81579C3.78947 8.208 4.10779 8.52632 4.5 8.52632H9.71053C9.89897 8.52632 10.0797 8.45146 10.2129 8.31821C10.3462 8.18496 10.4211 8.00423 10.4211 7.81579V3.55263C10.4211 3.36419 10.3462 3.18346 10.2129 3.05021C10.0797 2.91696 9.89897 2.84211 9.71053 2.84211H4.5ZM5.21053 7.10526V4.26316H9V7.10526H5.21053ZM3.55263 0C2.86167 0 2.19901 0.274482 1.71043 0.763064C1.22185 1.25165 0.947368 1.9143 0.947368 2.60526V16.5789H0.710526C0.522083 16.5789 0.341358 16.6538 0.208108 16.7871C0.0748587 16.9203 0 17.101 0 17.2895C0 17.4779 0.0748587 17.6586 0.208108 17.7919C0.341358 17.9251 0.522083 18 0.710526 18H13.5C13.6884 18 13.8692 17.9251 14.0024 17.7919C14.1357 17.6586 14.2105 17.4779 14.2105 17.2895C14.2105 17.101 14.1357 16.9203 14.0024 16.7871C13.8692 16.6538 13.6884 16.5789 13.5 16.5789H13.2632V14.8708C13.6596 15.0747 14.1019 15.1731 14.5473 15.1568C14.9928 15.1405 15.4267 15.0099 15.8072 14.7776C16.1877 14.5453 16.502 14.2191 16.7201 13.8303C16.9383 13.4415 17.0527 13.0032 17.0526 12.5574V7.02663C17.0526 6.46293 16.8698 5.91443 16.5316 5.46347L15.4895 4.07368C15.3764 3.92293 15.2081 3.82326 15.0215 3.79661C14.835 3.76996 14.6455 3.81851 14.4947 3.93158C14.344 4.04465 14.2443 4.21297 14.2177 4.39952C14.191 4.58607 14.2396 4.77556 14.3526 4.92632L15.3947 6.31611C15.5482 6.52074 15.6316 6.77084 15.6316 7.02663V12.5574C15.6316 12.7123 15.6011 12.8656 15.5418 13.0087C15.4825 13.1518 15.3956 13.2819 15.2861 13.3914C15.1766 13.5009 15.0466 13.5878 14.9035 13.6471C14.7604 13.7063 14.607 13.7368 14.4521 13.7368C14.2972 13.7368 14.1438 13.7063 14.0007 13.6471C13.8576 13.5878 13.7276 13.5009 13.6181 13.3914C13.5086 13.2819 13.4217 13.1518 13.3624 13.0087C13.3031 12.8656 13.2726 12.7123 13.2726 12.5574V10.8947C13.2725 10.8563 13.2694 10.818 13.2632 10.7801V2.60526C13.2632 2.26314 13.1958 1.92436 13.0648 1.60827C12.9339 1.29219 12.742 1.00498 12.5001 0.763064C12.2582 0.521143 11.971 0.329241 11.6549 0.198314C11.3388 0.0673871 11 0 10.6579 0H3.55263ZM11.8421 16.5789H2.36842V2.60526C2.36842 1.95158 2.89895 1.42105 3.55263 1.42105H10.6579C11.3116 1.42105 11.8421 1.95158 11.8421 2.60526V16.5789Z"
													fill="#336AEA" />
											</svg>
										</div>
										<div class="text">Great gas mileage. Very clean.</div>
									</div>

									<div class="mileage_allowed row">
										<div class="icon">
											<svg width="17" height="18" viewBox="0 0 17 18" fill="none"
												xmlns="http://www.w3.org/2000/svg">
												<path
													d="M13.2339 2.94814C13.1146 2.82819 12.9728 2.73312 12.8165 2.66845C12.6602 2.60378 12.4927 2.5708 12.3236 2.57143H7.71429V0H6.42857V2.57143H1.28571C0.944826 2.57177 0.617998 2.70734 0.376953 2.94838C0.135909 3.18943 0.000340378 3.51625 0 3.85714V7.71429C0.000340378 8.05517 0.135909 8.382 0.376953 8.62305C0.617998 8.86409 0.944826 8.99966 1.28571 9H6.42857V18H7.71429V9H12.3242C12.4932 9.00054 12.6607 8.96752 12.8168 8.90286C12.973 8.83819 13.1147 8.74316 13.2339 8.62329L16.0714 5.78571L13.2339 2.94814ZM12.3236 7.71429H1.28571V3.85714H12.3249L14.2534 5.78571L12.3236 7.71429Z"
													fill="#336AEA" />
											</svg>
										</div>
										<div class="text">Mileage Allowed: <div class="highlighted">550 mi/day</div>
										</div>
									</div>

									<div class="location row">
										<div class="icon">
											<svg width="15" height="18" viewBox="0 0 15 18" fill="none"
												xmlns="http://www.w3.org/2000/svg">
												<path
													d="M12.8571 7.07143C12.8571 5.53696 12.2476 4.06534 11.1625 2.98031C10.0775 1.89528 8.6059 1.28571 7.07143 1.28571C5.53696 1.28571 4.06534 1.89528 2.98031 2.98031C1.89528 4.06534 1.28571 5.53696 1.28571 7.07143C1.28571 9.44486 3.18471 12.5383 7.07143 16.2437C10.9581 12.5383 12.8571 9.44486 12.8571 7.07143ZM7.07143 18C2.35671 13.7147 0 10.071 0 7.07143C0 5.19597 0.745024 3.39732 2.07117 2.07117C3.39732 0.745024 5.19597 0 7.07143 0C8.94689 0 10.7455 0.745024 12.0717 2.07117C13.3978 3.39732 14.1429 5.19597 14.1429 7.07143C14.1429 10.071 11.7861 13.7147 7.07143 18Z"
													fill="#336AEA" />
												<path
													d="M7.07122 8.99979C7.58271 8.99979 8.07325 8.7966 8.43493 8.43493C8.7966 8.07325 8.99979 7.58271 8.99979 7.07122C8.99979 6.55973 8.7966 6.06919 8.43493 5.70751C8.07325 5.34584 7.58271 5.14265 7.07122 5.14265C6.55973 5.14265 6.06919 5.34584 5.70751 5.70751C5.34584 6.06919 5.14265 6.55973 5.14265 7.07122C5.14265 7.58271 5.34584 8.07325 5.70751 8.43493C6.06919 8.7966 6.55973 8.99979 7.07122 8.99979ZM7.07122 10.2855C6.21874 10.2855 5.40117 9.94686 4.79838 9.34406C4.19558 8.74127 3.85693 7.9237 3.85693 7.07122C3.85693 6.21874 4.19558 5.40117 4.79838 4.79838C5.40117 4.19558 6.21874 3.85693 7.07122 3.85693C7.9237 3.85693 8.74127 4.19558 9.34406 4.79838C9.94686 5.40117 10.2855 6.21874 10.2855 7.07122C10.2855 7.9237 9.94686 8.74127 9.34406 9.34406C8.74127 9.94686 7.9237 10.2855 7.07122 10.2855Z"
													fill="#336AEA" />
											</svg>
										</div>
										<div class="text">Location: <div class="highlighted">15 min</div> away for you
										</div>
									</div>
								</div>
								<div class="sub_right">
									<div class="label">Owner</div>
									<div class="owner">
										<div class="image" style="background-image: url({{asset('img/dp.png')}});">
										</div>
										<div class="name">Matthew Stetter </div>
									</div>
									<div class="rating">
										<svg width="61" height="10" viewBox="0 0 61 10" fill="none"
											xmlns="http://www.w3.org/2000/svg">
											<path
												d="M5.26316 8.03684L8.51579 10L7.65263 6.3L10.5263 3.81053L6.74211 3.48947L5.26316 0L3.78421 3.48947L0 3.81053L2.87368 6.3L2.01053 10L5.26316 8.03684Z"
												fill="#FFD748" />
											<path
												d="M17.7895 8.03684L21.0422 10L20.179 6.3L23.0527 3.81053L19.2685 3.48947L17.7895 0L16.3106 3.48947L12.5264 3.81053L15.4001 6.3L14.5369 10L17.7895 8.03684Z"
												fill="#FFD748" />
											<path
												d="M30.3159 8.03684L33.5685 10L32.7054 6.3L35.579 3.81053L31.7948 3.48947L30.3159 0L28.8369 3.48947L25.0527 3.81053L27.9264 6.3L27.0633 10L30.3159 8.03684Z"
												fill="#FFD748" />
											<path
												d="M42.8423 8.03684L46.0949 10L45.2317 6.3L48.1054 3.81053L44.3212 3.48947L42.8423 0L41.3633 3.48947L37.5791 3.81053L40.4528 6.3L39.5896 10L42.8423 8.03684Z"
												fill="#FFD748" />
											<path
												d="M55.3686 8.03684L58.6213 10L57.7581 6.3L60.6318 3.81053L56.8476 3.48947L55.3686 0L53.8897 3.48947L50.1055 3.81053L52.9792 6.3L52.116 10L55.3686 8.03684Z"
												fill="#FFD748" />
										</svg>
									</div>
								</div>
							</div>
						</div>
				</div>
				{{-- --}}
				@endfor
			</div>
		</div>

	</div>
	<div class="right map">
		<div id="map"></div>
	</div>
</div>


@endsection