@extends('layouts.admin')

@section('content')
    <style>
        .card {
            position: relative;
        }

        .card img {
            width: 100%;
            height: 100%;
        }

        .input[disabled] {
            background: #EFEFEF;
            color: #8F92A1;
            cursor: not-allowed;
        }

        input[type="file"] {
            display: block;
        }

        .heading {
            position: relative;
            color: #141F2B;
            font-family: 'Rubik', sans-serif;
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: 26px;
            letter-spacing: -0.2px;
        }
    </style>
    <article class="page owner settings">
        <div class="tab_switcher d-flex w-100">
            <div class="switch profile active" onclick="switch_tab('profile')">
                Edit User
            </div>
        </div>
        <div class="tabs">
            {{-- Profile Tab --}}
            <div class="tab profile active">

                <div class="card fat settings_profile w-100">
                    <div class="card_head">
                        Edit User {{ $user_edit->getFullName() ?? '' }}
                    </div>
                    <form action="{{ route('admin.update.user') }}" method="POST" enctype="multipart/form-data">
                        <div class="card_body">

                            {{-- <hr class="w-100 my-8"> --}}

                            @csrf

                            <input type="hidden" name="id" value="{{ $user_edit->id ?? '' }}">

                            <div class="form-group">
                                <label for="bankname">First Name</label>
                                <input type="text" id="firstname" name="firstname" placeholder="Enter First Name"
                                    value="{{ $user_edit->firstname ?? '' }}" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="accountnumber">Last Name</label>
                                <input type="text" id="lastname" name="lastname" placeholder="Enter Last Name"
                                    value="{{ $user_edit->lastname ?? '' }}" autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="accountnumber">Email</label>
                                <input type="text" id="email" name="email" placeholder="Enter Email"
                                    value="{{ $user_edit->email ?? '' }}" required autocomplete="off">
                            </div>

                            <div class="form-group">
                                <label for="accountnumber">Phone</label>
                                <input type="text" id="phone" name="phone" placeholder="Enter Phone"
                                    value="{{ $user_edit->phone ?? '' }}" autocomplete="off">
                            </div>


                            @if ($data['d_driver_liscence'])
                                <hr class="w-100 my-6">
                                <h3 class="heading w-100">Driver Document and Details</h3>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mt-3">
                                            <label>Driver Liscence Number</label>
                                            <input type="text" name="d_liscence_number" class="form-control"
                                                value="{{ $data['d_liscence_number'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mt-3">
                                            <label>Driver NIN</label>
                                            <input type="text" name="d_nin" class="form-control"
                                                value="{{ $data['d_nin'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mt-3">
                                            <label>Driver BVN</label>
                                            <input type="text" name="d_bvn" class="form-control"
                                                value="{{ $data['d_bvn'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mt-3">
                                            <label>Ref Name 1:</label>
                                            <input type="text" name="d_ref1_fullname" class="form-control"
                                                value="{{ $data['d_ref1_fullname'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mt-3">
                                            <label>Ref Phone 1:</label>
                                            <input type="text" name="d_ref1_phone" class="form-control"
                                                value="{{ $data['d_ref1_phone'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mt-3">
                                            <label>Ref Name 2:</label>
                                            <input type="text" name="d_ref2_fullname" class="form-control"
                                                value="{{ $data['d_ref2_fullname'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group mt-3">
                                            <label>Ref Phone 2:</label>
                                            <input type="text" name="d_ref2_phone" class="form-control"
                                                value="{{ $data['d_ref2_phone'] }}" class="mt-2">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mt-3">
                                            <label>Driver's Liscence</label>
                                            <img src="{{ $data['d_driver_liscence'] }}" alt="">
                                            <input type="file" name="d_driver_liscence" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-3">
                                            <label>House Address Verification</label>
                                            <img src="{{ $data['d_address_verification'] }}" alt="">
                                            <input type="file" name="d_address_verification" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mt-3">
                                            <label>Front Photo</label>
                                            <img src="{{ $data['d_front_photo'] }}" alt="">
                                            <input type="file" name="d_front_photo" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group mt-3">
                                            <label>Side Photo</label>
                                            <img src="{{ $data['d_side_photo'] }}" class="mt-4" alt="">
                                            <input type="file" name="d_side_photo" class="mt-2">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($data['o_identity'])
                                <hr class="w-100 my-6">
                                <h3 class="heading w-100">Owner Document and Details</h3>


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mt-3">
                                            <label>NIN Number</label>
                                            <input type="text" name="o_bvn" class="form-control"
                                                value="{{ $data['o_bvn'] }}" class="mt-2">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-3">
                                            <label>Proof of Identity ID</label>
                                            <input type="text" name="o_nin" class="form-control"
                                                value="{{ $data['o_nin'] }}" class="mt-2">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group mt-3">
                                        <label>Proof of Identity</label>
                                        <img src="{{ $data['o_identity'] }}" alt="">
                                        <input type="file" name="o_identity" class="mt-2">
                                    </div>

                                    <div class="form-group mt-3">
                                        <label>National Identification</label>
                                        <img src="{{ $data['o_front_photo'] }}" alt="">
                                        <input type="file" name="o_front_photo" class="mt-2">
                                        <img src="{{ $data['o_side_photo'] }}" class="mt-4" alt="">
                                        <input type="file" name="o_side_photo" class="mt-2">
                                    </div>
                                </div>
                            @endif

                            <div class="form-group w-100 mt-4" style="float: right;">
                                <button type="submit" class="button" id="bank">Update Details</button>
                            </div>


                        </div>
                    </form>
                </div>
            </div>

        </div>
    </article>
    <script></script>
@endsection
