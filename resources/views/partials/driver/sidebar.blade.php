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
<aside id="aside" class="big-width-aside">
	<button type="button" class="btn btn-primary add-btn switch-owner-dashboard"
		onclick="window.location = '{{route('owner.dashboard')}}';">
		Switch to Owner Dashboard
	</button>

	<div class="item new-item aside-items">
		<h3>Dashboard</h3>
		{{ driver_main_nav(auth()->user()) }}
	</div>
	<div class="items aside-items">
		<h3>Setting</h3>
		{{ driver_secondary_nav() }}
	</div>
	{{-- Bottom --}}
	<div class="bottom d-flex justify-between px-4 mt-auto mb-4">
		<a href="{{ route('get.terms') }}" class="terms mt-0">Terms of services</a>
		<a href="{{ route('get.privacy') }}" class="privacy">Privacy Policy</a>
	</div>
	</div>
</aside>