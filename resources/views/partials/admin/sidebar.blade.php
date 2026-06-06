<style>
	.switch-driver-dashboard {
		color: #336AEA !important;
		background: transparent!important;
		border: 2px solid #336AEA;
		border-radius: 10px;
	}
	.switch-driver-dashboard:hover{
		color: #FFF !important;
		background-color: #0b5ed7!important;
		border-color: #085ac8!important;
	}
</style>
<aside id="aside" class="big-width-aside d-flex flex-column">
	<div class="item new-item">
		<h3>Dashboard</h3>

		{{ admin_main_nav() }}
		
	</div>
	<div class="items">
		<h3>Setting</h3>

		{{ admin_secondary_nav()}}
	</div>


	{{-- Bottom --}}
	<div class="bottom d-flex justify-between px-4 mt-auto mb-4">
		<a href="#" class="terms mt-0">Terms of services</a>
		<a href="#" class="privacy">Privacy Policy</a>
	</div>
</aside>
</div>
</section>		
<script>
	const toggleCheckbox = (id)=>{
            var checkbox = document.querySelector(`.dropdownNav ul#${id}`);
            console.log(checkbox)
            checkbox.classList.add("active")
        }
</script>