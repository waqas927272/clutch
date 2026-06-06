@extends('layouts.admin')

@section('content')
<style>
	.card{
		position: relative;
	}
</style>
<article class="page owner profile">
	<div class="card fat edit_profile">
		<div class="card_head">
			Profile
		</div>
		<div class="card_body">
			<div class="top_section">
				<div class="img profile_pic" style="background-image: url({{ $user->getProfilePic() }});"></div>
				<a href="javascript:void(0)" class="button change_dp" onclick="dp_el.click()">Change Profile Picture</a>
			</div>

			<form action="{{route('owner.profile.update.basic')}}" class="form" method="post" enctype="multipart/form-data">
				@csrf
				
				<input type="file" class="d-none" id="profile_pic" name="profile_pic">
				<div class="form-group">
					<label for="firstname">First name</label>
					<input type="text" id="firstname" name="firstname" placeholder="Enter your first name" value="{{ $user->firstname }}" required autocomplete="off">
				</div>
				<div class="form-group">
					<label for="lastname">Last name</label>
					<input type="text" id="lastname" name="lastname" placeholder="Enter your last name" value="{{ $user->lastname }}" required autocomplete="off">
				</div>
				<div class="form-group">
					<label for="username">Username</label>
					<input type="text" id="username" name="username" placeholder="Enter Username" value="{{ $user->username }}" required autocomplete="off">
				</div>
				

				<div class="form-group">
					<label for="email">Email Address</label>
					<input type="email" id="email" name="email" placeholder="Enter email address" value="{{$user->email}}" required autocomplete="off">
				</div>

				<div class="form-group">
					<label for="language">Language</label>
					<div class="subtext">Enter your Preferred language</div>
					<select name="language" id="language" autocomplete="off">
						<option value="">Select a language</option>
						@foreach(get_languages() as $l)
						<option value="{{ $l }}" {{ $user->getMetaValue('d_language') == $l ? 'selected' : '' }} >{{$l}}</option>
						@endforeach
					</select>
				</div>

				<div class="form-group">
					<label for="address">Home Address</label>
					<input type="text" id="address" name="address" placeholder="Enter home address" value="{{ $user->getMetaValue('d_address') }}" autocomplete="off">
				</div>

				<div class="form-group">
					<label for="password">New password</label>
					<input type="password" id="password" name="password" placeholder="Enter new password">
				</div>

				<div class="form-group">
					<label for="password_confirmation">Re-enter New password</label>
					<input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter new password">
				</div>
				<div class="form-group">
					<a href="#" class="link">Change Password</a>
				</div>
				<div class="form-group">
					<a href="javascript:void(0)" class="button" onclick="this.validate(['required', 'email', 'password', 'confirm_password'])">Update Profile</a>
				</div>
			</form>
		</div>
	</div>
	<form class="account_verification" action="{{ route('owner.profile.verification') }}" enctype="multipart/form-data" method="post">
		@csrf
		@include('partials.owner.account_status_' . $step)

	</form>
</article>
<script>
	var dp_el = document.querySelector('#profile_pic');
	window.addEventListener('load', ()=>{
		var i = document.querySelector('.img.profile_pic');
		dp_el.onchange = (e)=>{
			getBase64(e.target.files[0]).then(
				data => {
					i.style.backgroundImage = `url(${data})`;
				});
		}
	})
</script>
@endsection