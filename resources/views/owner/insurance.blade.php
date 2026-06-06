@extends('layouts.owner')
@section('content')
    <style>
        .button {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 30px;
            min-width: 130px;
            background: #336AEA;
            border-radius: 10px;
            color: #FFF;
            text-align: center;
            font-family: Rubik;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: 26.709px;
        }

        .card_body {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .OR {
            text-align: center;
            width: 50%;
            margin: auto;
            color: #141F2B;
            font-size: 20px;
            font-weight: 600;
            line-height: 27.2px;
            letter-spacing: -0.2px;
            padding: 10px 0px;
            position: relative;
        }

        .card {
            position: relative;
            width: 50%;
            margin: 20px auto;
        }

        .card_body h2 {
            color: #141F2B;
            text-align: left;
            font-size: 20px;
            font-weight: 600;
            line-height: 27.2px;
            letter-spacing: -0.2px;
            padding: 10px 0px;
            position: relative;
            display: flex;
            justify-content: space-between;
        }

        .upload_box,
        select {
            width: 80%;
        }

        .option {
            width: 100%;
        }

        .card_head.no_border {
            flex-direction: inherit;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            text-align: left !important;
        }

        .card_head.no_border p {
            font-size: 18px;
            font-weight: 400;
        }

        .card_head.no_border h2 {
            color: #141F2B;
            text-align: left;
            font-size: 20px;
            font-weight: 600;
            line-height: 27.2px;
            letter-spacing: -0.2px;
            padding: 10px 0px;
            position: relative;
            display: flex;
            justify-content: space-between;
        }

        #identity_Error {
            display: none;
        }

        @media screen and (max-width: 1440px) {
            .card {
                position: relative;
                width: 70%;
                margin: 20px auto;
            }
        }

        @media screen and (max-width: 1169px) {
            .card {
                position: relative;
                width: 80%;
                margin: 20px auto;
            }
        }

        @media screen and (max-width: 768px) {
            .card {
                position: relative;
                width: 100%;
                margin: 20px auto;
                border-radius: 0px;
            }

            select,
            button {
                border-radius: 0px !important;
            }
        }

        @media screen and (max-width: 500px) {

            .upload_box,
            select {
                width: 100%;
            }
        }
    </style>

    <article>
        <div class="container-fluid">
            <div class="card driver_liscence field required">



                <div class="card_head no_border">
                    {{-- @if (session('success')) --}}
                    <div id="alert" class="alert alert-warning">
                        {{-- {{ session('success') }} --}}
                        Thank you for listing your car on Clutch. To finalize the listing, please complete the insurance
                        process
                        by following the steps below.
                    </div>
                    {{-- @endif --}}
                    <h2>Upload Proof of Insurance</h2>
                    <p>If you have already insured your car, please upload the insurance document here.</p>
                </div>

                <form action="{{ route('owner.insurance.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $user->id ?? '' }}">
                    <div class="card_body">
                        <div class="upload_box">
                            <div class="before_upload">
                                <div class="icon">
                                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M11.6127 10.28L14.666 7.21336V20C14.666 20.3536 14.8065 20.6928 15.0565 20.9428C15.3066 21.1929 15.6457 21.3334 15.9993 21.3334C16.353 21.3334 16.6921 21.1929 16.9422 20.9428C17.1922 20.6928 17.3327 20.3536 17.3327 20V7.21336L20.386 10.28C20.51 10.405 20.6574 10.5042 20.8199 10.5719C20.9824 10.6396 21.1567 10.6744 21.3327 10.6744C21.5087 10.6744 21.683 10.6396 21.8455 10.5719C22.0079 10.5042 22.1554 10.405 22.2793 10.28C22.4043 10.1561 22.5035 10.0086 22.5712 9.84613C22.6389 9.68365 22.6737 9.50937 22.6737 9.33336C22.6737 9.15734 22.6389 8.98307 22.5712 8.82059C22.5035 8.65811 22.4043 8.51064 22.2793 8.38669L16.946 3.05336C16.8192 2.93197 16.6697 2.83682 16.506 2.77336C16.1814 2.64 15.8173 2.64 15.4927 2.77336C15.329 2.83682 15.1795 2.93197 15.0527 3.05336L9.71935 8.38669C9.59503 8.51101 9.49642 8.6586 9.42914 8.82103C9.36186 8.98346 9.32723 9.15755 9.32723 9.33336C9.32723 9.50917 9.36186 9.68326 9.42914 9.84569C9.49642 10.0081 9.59503 10.1557 9.71935 10.28C9.84367 10.4043 9.99125 10.503 10.1537 10.5702C10.3161 10.6375 10.4902 10.6721 10.666 10.6721C10.8418 10.6721 11.0159 10.6375 11.1783 10.5702C11.3408 10.503 11.4884 10.4043 11.6127 10.28ZM27.9993 16C27.6457 16 27.3066 16.1405 27.0565 16.3905C26.8065 16.6406 26.666 16.9797 26.666 17.3334V25.3334C26.666 25.687 26.5255 26.0261 26.2755 26.2762C26.0254 26.5262 25.6863 26.6667 25.3327 26.6667H6.66602C6.31239 26.6667 5.97326 26.5262 5.72321 26.2762C5.47316 26.0261 5.33268 25.687 5.33268 25.3334V17.3334C5.33268 16.9797 5.19221 16.6406 4.94216 16.3905C4.69211 16.1405 4.35297 16 3.99935 16C3.64573 16 3.30659 16.1405 3.05654 16.3905C2.80649 16.6406 2.66602 16.9797 2.66602 17.3334V25.3334C2.66602 26.3942 3.08744 27.4116 3.83759 28.1618C4.58773 28.9119 5.60515 29.3334 6.66602 29.3334H25.3327C26.3935 29.3334 27.411 28.9119 28.1611 28.1618C28.9113 27.4116 29.3327 26.3942 29.3327 25.3334V17.3334C29.3327 16.9797 29.1922 16.6406 28.9422 16.3905C28.6921 16.1405 28.353 16 27.9993 16Z"
                                            fill="#336AEA" />
                                    </svg>
                                </div>
                                <div class="text">
                                    Browse and chose the files you want to upload from your computer
                                </div>
                                <button class="button" type="button" data-target="identity">
                                    Browse
                                </button>
                            </div>
                            <div class="upload_progress">

                                <div class="top_row">
                                    <div class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M20 8.94C19.9896 8.84813 19.9695 8.75763 19.94 8.67V8.58C19.8919 8.47718 19.8278 8.38267 19.75 8.3L13.75 2.3C13.6673 2.22222 13.5728 2.15808 13.47 2.11H13.38C13.2784 2.05174 13.1662 2.01434 13.05 2H7C6.20435 2 5.44129 2.31607 4.87868 2.87868C4.31607 3.44129 4 4.20435 4 5V19C4 19.7956 4.31607 20.5587 4.87868 21.1213C5.44129 21.6839 6.20435 22 7 22H17C17.7956 22 18.5587 21.6839 19.1213 21.1213C19.6839 20.5587 20 19.7956 20 19V9C20 9 20 9 20 8.94ZM14 5.41L16.59 8H15C14.7348 8 14.4804 7.89464 14.2929 7.70711C14.1054 7.51957 14 7.26522 14 7V5.41ZM18 19C18 19.2652 17.8946 19.5196 17.7071 19.7071C17.5196 19.8946 17.2652 20 17 20H7C6.73478 20 6.48043 19.8946 6.29289 19.7071C6.10536 19.5196 6 19.2652 6 19V5C6 4.73478 6.10536 4.48043 6.29289 4.29289C6.48043 4.10536 6.73478 4 7 4H12V7C12 7.79565 12.3161 8.55871 12.8787 9.12132C13.4413 9.68393 14.2044 10 15 10H18V19Z"
                                                fill="#336AEA" />
                                        </svg>
                                    </div>
                                    <div class="title"></div>

                                    <div class="progress"></div>
                                    <div class="cancel_button">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                                stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M15 9L9 15" stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M9 9L15 15" stroke="#BBC3CF" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>

                                </div>
                                <div class="progressbar">
                                    <div class="progress" style="width:42%;"></div>
                                </div>
                            </div>
                            <input type="file" class="d-none" name="identity" id="identity" accept="image/*, .pdf">
                            <p class="FileSizeError" id="identity_Error"
                                style="margin-top: 10px;
                            color: red;">Error! File size must be
                                less
                                than 4mb</p>
                        </div>
                        <h2>Please Select your Vehicle:</h2>
                        <select name="listing_id" id="cars" required>
                            <option value="">Select</option>
                            @isset($listings)
                                @foreach ($listings as $list)
                                    <option value="{{ $list->id ?? '' }}">{{ $list->getFullName() }}</option>
                                @endforeach
                            @endisset
                        </select>
                        <button type="submit" class="button">
                            Submit
                        </button>
                    </div>
                </form>

            </div>

            <h2 class="OR">OR</h2>
            <h2 class="OR">Buy a Flexible Insurance</h2>
            <div class="card driver_liscence field required">
                <div class="card_body">
                    <div class="option">
                        <ul>
                            <h2>Micro Insurance for your vehicle protection</h2>
                            <li>Offers limited protection up to 1Million for Accident & Theft and 3Million Naira for 3rd
                                Party damages.</li>
                            <li><b>Cost: N3,000/Monthly</b> (Clutch offers additional 50% discount on this package)</li>
                        </ul>
                        <!-- <h2>Buy a Flexible Insurance</h2>
                                                            <h4>Micro Insurance for your vehicle protection</h4>
                                                            <p>Offers limited protection up to 1Million for Accident & Theft and 3Million Naira for 3rd Party damages.</p>
                                                            <p><b>Cost: N3,000/Monthly</b> (Clutch offers additional 50% discount on this package)</p> -->
                    </div>
                    <a href="https://mycover.ai/purchase?q=eyJwayI6Ik1DQVBVQkt8NjQ2YzUzOWQtMzhmNC00YTA5LWFlNmEtM2FkZjQ5OTQ4MjdlIiwibWNhX3Byb21vX2NvZGUiOiIiLCJwaWQiOlsiYjBkMGY0YWQtMGI4YS00NTJmLWE4NzYtNzhiZWY4ZGUzODczIl19"
                        class="button" target="_blank">
                        Buy Now
                    </a>
                </div>
            </div>
            <div class="card driver_liscence field required">
                <div class="card_body">
                    <div class="option">
                        <ul>
                            <h2>Full Insurance for your vehicle Protection </h2>
                            <li>Offers maximum Protection for accident & Theft on vehicle and 3rd party damages.</li>
                            <li><b>Cost: 5-6%</b> (Depending on Subscription period - Monthly/Annually)</li>
                        </ul>
                        <!-- <h2>Full Insurance for your vehicle Protection </h2>
                                                            <p>Offers maximum Protection for accident & Theft on vehicle and 3rd party damages.</p>
                                                            <p><b>Cost: 5-6%</b> (Depending on Subscription period - Monthly/Annually)</p> -->
                    </div>
                    <a href="https://mycover.ai/purchase?q=eyJwayI6Ik1DQVBVQkt8NjQ2YzUzOWQtMzhmNC00YTA5LWFlNmEtM2FkZjQ5OTQ4MjdlIiwibWNhX3Byb21vX2NvZGUiOiIiLCJwaWQiOlsiNjBhM2U2MmMtYzhhOC00OGUxLTk3YTgtYzM4NWIyOTQxOTRlIl19"
                        class="button" target="_blank">
                        Buy Now
                    </a>
                </div>
            </div>
        </div>
    </article>

    <script>
        // Get the alert element
        const alertElement = document.getElementById('alert');

        // Set a timeout to hide the alert after 1 minute (60000 milliseconds)
        setTimeout(function() {
            alertElement.style.display = 'none'; // Hide the alert
        }, 60000); // 1 minute in milliseconds

        addEventListener("DOMContentLoaded", (event) => {
            document.querySelectorAll("input[type='file']").forEach(element => {
                element.addEventListener("change", (event) => {
                    const file = event.target.files[0]; // Get the first file from the input
                    if (file) {
                        const fileSizeInBytes = file.size; // Get the file size in bytes
                        const fileSizeInMB = fileSizeInBytes / (1024 *
                            1024); // Convert bytes to megabytes

                        if (fileSizeInMB > 4) {
                            document.getElementById("identity_Error").style.display = "flex"
                        } else {
                            // You can proceed with the file
                            document.getElementById("identity_Error").style.display = "none"
                        }
                    }
                })
            });

        });
    </script>
@endsection
