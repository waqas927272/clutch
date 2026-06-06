<style>
	.page .account_verification .card_body,
	.account_status{
		display : block !important;
	}
	.page.profile .account_verification .account_status .card_head,
	.page.profile .account_verification .account_status .stepper,

	.page.profile .account_verification .account_status .faint_text{
		display : none
	}
</style>
<div class="card account_status">
	<div class="card_head">
		Owner Account Status
	</div>
	<div class="card_body">
		<div class="faint_text">
			Step 4 complete: Account verification!
		</div>
		{{ tm_stepper_owner($step) }}

		<section class="verification_pending">
			<div class="icon">
				<svg width="90" height="90" viewBox="0 0 90 90" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M38.4113 61.1773L22.5 45.2623L27.8025 39.9598L38.4113 50.5648L59.6213 29.3511L64.9275 34.6573L38.4113 61.1698V61.1773Z" fill="#336AEA"/><path fill-rule="evenodd" clip-rule="evenodd" d="M3.75 45C3.75 22.2188 22.2188 3.75 45 3.75C67.7812 3.75 86.25 22.2188 86.25 45C86.25 67.7812 67.7812 86.25 45 86.25C22.2188 86.25 3.75 67.7812 3.75 45ZM45 78.75C40.5679 78.75 36.1792 77.877 32.0844 76.1809C27.9897 74.4848 24.2691 71.9988 21.1351 68.8649C18.0012 65.7309 15.5152 62.0103 13.8191 57.9156C12.123 53.8208 11.25 49.4321 11.25 45C11.25 40.5679 12.123 36.1792 13.8191 32.0844C15.5152 27.9897 18.0012 24.2691 21.1351 21.1351C24.2691 18.0012 27.9897 15.5152 32.0844 13.8191C36.1792 12.123 40.5679 11.25 45 11.25C53.9511 11.25 62.5355 14.8058 68.8649 21.1351C75.1942 27.4645 78.75 36.0489 78.75 45C78.75 53.9511 75.1942 62.5355 68.8649 68.8649C62.5355 75.1942 53.9511 78.75 45 78.75Z" fill="#336AEA"/></svg>
			</div>
			<div class="title">
				Congratulations!
			</div>
			<div class="text">
				Your documents have been successfully verified, <br>
			</div>
		</section>

		{{-- end of Card Body --}}
	</div>
</div>
