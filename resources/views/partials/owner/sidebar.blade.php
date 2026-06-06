<style>
	.switch-driver-dashboard {
		color: #336AEA !important;
		background: transparent !important;
		border: 2px solid #336AEA;
		border-radius: 10px;
	}

	.switch-driver-dashboard:hover {
		color: #FFF !important;
		background-color: #0b5ed7 !important;
		border-color: #085ac8 !important;
	}
</style>
<aside id="aside" class="big-width-aside d-flex flex-column">
	<button type="button" class="btn btn-primary add-btn"
	onclick="window.location = '{{ route('owner.listing.create') }}';"><span class="plus">+</span>Add New
	Listing</button>
	<div class="item new-item">
		<h3>Dashboard</h3>

		{{ owner_main_nav() }}
	</div>
	<div class="items">
		<!-- <h3>Setting</h3> -->

		{{ owner_secondary_nav()}}
	</div>
	
	<button type="button" class="btn btn-primary add-btn switch-driver-dashboard"
	onclick="window.location = '{{route('driver.dashboard')}}';">
	Switch to Driver Dashboard
	</button>
	{{-- Bottom --}}
	<div class="bottom d-flex justify-between px-4 mt-auto mb-4">
		<a href="{{ route('get.terms') }}" class="terms mt-0">Terms of services</a>
		<a href="{{ route('get.privacy') }}" class="privacy">Privacy Policy</a>
	</div>
	</div>
</aside>
</section>