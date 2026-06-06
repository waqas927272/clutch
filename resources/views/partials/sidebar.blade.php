{{-- 
** Note:
	This extra file ensures we can simply include the topbar or sidebar anywhere 
	without needing to conditionally check every time, since the conditional
	logic is already applied here. Same for topbar.blade.php
 --}}
@if(auth()->user()->role == 'driver')
	@include('partials.driver.sidebar')
@else
	@include('partials.owner.sidebar')
@endif