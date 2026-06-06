<style>
    @media screen and (max-width : 768px) {
        .account_status {
            display: none
        }

        .page.profile .account_verification .card_head .right,
        .page.profile .account_verification .card_body {
            display: none !important;
        }

        .page.profile .account_verification .card.active .card_body {
            display: flex !important;
        }

        .page.profile .account_verification .card.active .card_head .right {
            display: flex !important;
        }

    }

    .FileSizeError {
        display: none;
        text-align: center
    }
</style>
<div class="card account_status field required m-0">
    <div class="card_head">
        Driver Account Status
    </div>
    <div class="card_body">
        <div class="faint_text">
            Step 1 complete: You are under Review!
        </div>
        {{ tm_stepper($step) }}
    </div>
</div>

{{-- Driver Liscence --}}
<div class="card driver_liscence field required mx-0">
    <div class="card_head no_border">
        <div class="text">Upload Driving license</div>
        <div class="right">
            <label for="liscence_number">Enter license Number</label>
            <input type="text" id="liscence_number" name="liscence_number" placeholder="XXXXXXXXXXX"
                value="{{ $user->getMetaValue('d_liscence_number') }}">
        </div>
    </div>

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
                    Browse and choose the files you want to upload from your Device
                </div>
                <button class="button" type="button" data-target="driver_liscence">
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
                    <div class="title">{{ $d_driver_liscence_name }}</div>

                    <div class="progress"></div>
                    <div class="cancel_button">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="#BBC3CF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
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
            <input type="file" class="d-none" name="driver_liscence" id="driver_liscence">
            <p class="FileSizeError" id="driver_liscence_Error"
                style="    margin-top: 10px;
                color: red;">Error! File size must be less than 4mb</p>
        </div>
        {{-- <div class="upload_box {{ $d_driver_liscence ? 'uploading' : '' }}">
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
                    Browse and choose the files you want to upload from your Device
                </div>
                <button class="button" type="button" data-target="driver_liscence">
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
                    <div class="title">{{ $d_driver_liscence_name }}</div>

                    <div class="progress"></div>
                    <div class="cancel_button">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="#BBC3CF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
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
            <input type="file"  class="d-none {{ $d_driver_liscence ? 'prefilled' : '' }}" name="driver_liscence"
                id="driver_liscence">
                <p class="FileSizeError" id="driver_liscence_Error" style="    margin-top: 10px;
                color: red;">Error! File size must be less than 4mb</p>
        </div> --}}
    </div>
</div>

{{-- House Address Verification --}}
<div class="card house_address_verification  field required mx-0">
    <div class="card_head no_border">
        <div class="text">Proof of Address</div>
        <div class="right">

        </div>
    </div>

    <div class="card_body">
        <div class="upload_box {{ $d_address_verification ? 'uploading' : '' }}">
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
                    Browse and chose the files you want to upload from your Device
                </div>
                <button class="button" type="button" data-target="address_verification">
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
                    <div class="title">{{ $d_address_verification_name }}</div>

                    <div class="progress"></div>
                    <div class="cancel_button">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                stroke="#BBC3CF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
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
            <input type="file" class="d-none {{ $d_address_verification ? 'prefilled' : '' }}"
                name="address_verification" id="address_verification">
            <p class="FileSizeError" id="address_verification_Error"
                style="    margin-top: 10px;
                color: red;">Error! File size must be less than 2mb</p>
        </div>
    </div>
</div>

{{-- Upload Photos --}}
<div class="card driver_photos field required mx-0">
    <div class="card_head no_border">
        <div class="text">Upload Photos</div>
        <div class="right">

        </div>
    </div>

    <div class="card_body">
        <div class="front_photo">
            <div class="upload_photo" style="background-image:url({{ $d_front_photo }});">
                <div class="icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6127 10.28L14.666 7.21336V20C14.666 20.3536 14.8065 20.6928 15.0565 20.9428C15.3066 21.1929 15.6457 21.3334 15.9993 21.3334C16.353 21.3334 16.6921 21.1929 16.9422 20.9428C17.1922 20.6928 17.3327 20.3536 17.3327 20V7.21336L20.386 10.28C20.51 10.405 20.6574 10.5042 20.8199 10.5719C20.9824 10.6396 21.1567 10.6744 21.3327 10.6744C21.5087 10.6744 21.683 10.6396 21.8455 10.5719C22.0079 10.5042 22.1554 10.405 22.2793 10.28C22.4043 10.1561 22.5035 10.0086 22.5712 9.84613C22.6389 9.68365 22.6737 9.50937 22.6737 9.33336C22.6737 9.15734 22.6389 8.98307 22.5712 8.82059C22.5035 8.65811 22.4043 8.51064 22.2793 8.38669L16.946 3.05336C16.8192 2.93197 16.6697 2.83682 16.506 2.77336C16.1814 2.64 15.8173 2.64 15.4927 2.77336C15.329 2.83682 15.1795 2.93197 15.0527 3.05336L9.71935 8.38669C9.59503 8.51101 9.49642 8.6586 9.42914 8.82103C9.36186 8.98346 9.32723 9.15755 9.32723 9.33336C9.32723 9.50917 9.36186 9.68326 9.42914 9.84569C9.49642 10.0081 9.59503 10.1557 9.71935 10.28C9.84367 10.4043 9.99125 10.503 10.1537 10.5702C10.3161 10.6375 10.4902 10.6721 10.666 10.6721C10.8418 10.6721 11.0159 10.6375 11.1783 10.5702C11.3408 10.503 11.4884 10.4043 11.6127 10.28ZM27.9993 16C27.6457 16 27.3066 16.1405 27.0565 16.3905C26.8065 16.6406 26.666 16.9797 26.666 17.3334V25.3334C26.666 25.687 26.5255 26.0261 26.2755 26.2762C26.0254 26.5262 25.6863 26.6667 25.3327 26.6667H6.66602C6.31239 26.6667 5.97326 26.5262 5.72321 26.2762C5.47316 26.0261 5.33268 25.687 5.33268 25.3334V17.3334C5.33268 16.9797 5.19221 16.6406 4.94216 16.3905C4.69211 16.1405 4.35297 16 3.99935 16C3.64573 16 3.30659 16.1405 3.05654 16.3905C2.80649 16.6406 2.66602 16.9797 2.66602 17.3334V25.3334C2.66602 26.3942 3.08744 27.4116 3.83759 28.1618C4.58773 28.9119 5.60515 29.3334 6.66602 29.3334H25.3327C26.3935 29.3334 27.411 28.9119 28.1611 28.1618C28.9113 27.4116 29.3327 26.3942 29.3327 25.3334V17.3334C29.3327 16.9797 29.1922 16.6406 28.9422 16.3905C28.6921 16.1405 28.353 16 27.9993 16Z"
                            fill="white" />
                    </svg>
                </div>
                <div class="label">Upload Photo</div>
                <a href="javascript:void(0)" class="button">Browse
                    <input type="file" name="front_photo" id="front_photo"
                        class="d-none {{ $d_has_front ? 'prefilled' : '' }}"></a>
                <p class="FileSizeError" id="front_photo_Error"
                    style="    margin-top: 10px;
                        color: red;">Error! File size must be less
                    than 2mb</p>
            </div>
        </div>

        <div class="side_photo">
            <div class="upload_photo" style="background-image:url({{ $d_side_photo }});">
                <div class="icon">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M11.6127 10.28L14.666 7.21336V20C14.666 20.3536 14.8065 20.6928 15.0565 20.9428C15.3066 21.1929 15.6457 21.3334 15.9993 21.3334C16.353 21.3334 16.6921 21.1929 16.9422 20.9428C17.1922 20.6928 17.3327 20.3536 17.3327 20V7.21336L20.386 10.28C20.51 10.405 20.6574 10.5042 20.8199 10.5719C20.9824 10.6396 21.1567 10.6744 21.3327 10.6744C21.5087 10.6744 21.683 10.6396 21.8455 10.5719C22.0079 10.5042 22.1554 10.405 22.2793 10.28C22.4043 10.1561 22.5035 10.0086 22.5712 9.84613C22.6389 9.68365 22.6737 9.50937 22.6737 9.33336C22.6737 9.15734 22.6389 8.98307 22.5712 8.82059C22.5035 8.65811 22.4043 8.51064 22.2793 8.38669L16.946 3.05336C16.8192 2.93197 16.6697 2.83682 16.506 2.77336C16.1814 2.64 15.8173 2.64 15.4927 2.77336C15.329 2.83682 15.1795 2.93197 15.0527 3.05336L9.71935 8.38669C9.59503 8.51101 9.49642 8.6586 9.42914 8.82103C9.36186 8.98346 9.32723 9.15755 9.32723 9.33336C9.32723 9.50917 9.36186 9.68326 9.42914 9.84569C9.49642 10.0081 9.59503 10.1557 9.71935 10.28C9.84367 10.4043 9.99125 10.503 10.1537 10.5702C10.3161 10.6375 10.4902 10.6721 10.666 10.6721C10.8418 10.6721 11.0159 10.6375 11.1783 10.5702C11.3408 10.503 11.4884 10.4043 11.6127 10.28ZM27.9993 16C27.6457 16 27.3066 16.1405 27.0565 16.3905C26.8065 16.6406 26.666 16.9797 26.666 17.3334V25.3334C26.666 25.687 26.5255 26.0261 26.2755 26.2762C26.0254 26.5262 25.6863 26.6667 25.3327 26.6667H6.66602C6.31239 26.6667 5.97326 26.5262 5.72321 26.2762C5.47316 26.0261 5.33268 25.687 5.33268 25.3334V17.3334C5.33268 16.9797 5.19221 16.6406 4.94216 16.3905C4.69211 16.1405 4.35297 16 3.99935 16C3.64573 16 3.30659 16.1405 3.05654 16.3905C2.80649 16.6406 2.66602 16.9797 2.66602 17.3334V25.3334C2.66602 26.3942 3.08744 27.4116 3.83759 28.1618C4.58773 28.9119 5.60515 29.3334 6.66602 29.3334H25.3327C26.3935 29.3334 27.411 28.9119 28.1611 28.1618C28.9113 27.4116 29.3327 26.3942 29.3327 25.3334V17.3334C29.3327 16.9797 29.1922 16.6406 28.9422 16.3905C28.6921 16.1405 28.353 16 27.9993 16Z"
                            fill="white" />
                    </svg>
                </div>
                <div class="label">Upload Photo</div>
                <a href="javascript:void(0)" class="button">Browse
                    <input type="file" name="side_photo" id="side_photo"
                        class="d-none {{ $d_has_side ? 'prefilled' : '' }}"></a>
                <p class="FileSizeError" id="side_photo_Error"
                    style="    margin-top: 10px;
                        color: red;">Error! File size must be less
                    than 2mb</p>
            </div>
        </div>
    </div>
</div>


{{-- NIN --}}
<div class="card driver_nin field required mx-0">
    <div class="card_head ">
        <div class="text">
            National Identification Number
        </div>
    </div>

    <div class="card_body">
        <div class="wrapper">

            <label for="nin">Enter NIN Number:</label>
            <input type="text" name="nin" id="nin" placeholder="0000 - 000 - 0000"
                value="{{ $user->getMetaValue('d_nin') }}">

        </div>
    </div>
</div>


{{-- BVN --}}
<div class="card driver_bvn field required mx-0">
    <div class="card_head">
        <div class="text">
            BVN
        </div>
    </div>

    <div class="card_body">
        <div class="wrapper">

            <label for="bvn">Enter BVN Number:</label>
            <input type="text" name="bvn" id="bvn" placeholder="0000 - 000 - 0000"
                value="{{ $user->getMetaValue('d_bvn') }}">
        </div>
    </div>
</div>

{{-- E-Hailing Driver --}}
<div class="card ehailing_driver field required mx-0">

    <div class="card_head no_border">
        <div class="text">Are you an E-Hailing Driver</div>
        <div class="right">
            <input type="radio" id="ehailing_driver_1" name="ehailing_driver" value="yes"
                onchange="toggleValidation(this)" @if ($user->getMetaValue('d_ehailing_driver') == 'yes') checked @endif>
            <label for="ehailing_driver_1">Yes</label>
            <input type="radio" id="ehailing_driver_2" name="ehailing_driver" value="no"
                onchange="toggleValidation(this)" @if ($user->getMetaValue('d_ehailing_driver') == 'no') checked @endif>
            <label for="ehailing_driver_2">No</label>
        </div>
    </div>

    <div class="card_body">
        <div class="wrapper">
            <div class="screenshot_photo ehailing_driver_input @if ($d_ehailing_driver != 'yes') disabled @endif">

                <label>Please upload the screenshot of the ride-hailing app dashboard:</label>
                <a href="javascript:void(0)" class="button disabled ehailing_driver_input"
                    onclick=" if(!this.parentElement.classList.contains('disabled')){document.querySelector('#ehailing_driver_photo').click()}">
                    Browse
                </a>
                &nbsp;
                <span id="ehailing_driver_photo_filename">{{ $d_ehailing_driver_photo_name }}</span>

                {{-- hidden file input --}}
                <input type="file"
                    class="d-none ehailing_driver_input {{ $d_ehailing_driver_photo ? 'prefilled' : '' }}"
                    name="ehailing_driver_photo" id="ehailing_driver_photo"
                    onchange="document.querySelector('#ehailing_driver_photo_filename').innerHTML=this.files[0].name">
                <p class="FileSizeError" id="ehailing_driver_photo_Error"
                    style="    margin-top: 10px;
                color: red;">Error! File size must be less than 2mb
                </p>
            </div>
        </div>
    </div>
</div>



{{-- References --}}
<div class="card references field required mx-0">
    <div class="card_head no_border">
        <div class="text">Please Provide 2 References</div>
    </div>

    <div class="card_body">
        <div class="wrapper">
            <div class="ref ref1">
                <div class="title">
                    Reference 1
                </div>
                <div class="input-group">
                    <label for="ref1_fullname">Full Name</label>
                    <input type="text" name="ref1_fullname" id="ref1_fullname" placeholder="Enter name"
                        value="{{ $user->getMetaValue('d_ref1_fullname') }}">
                </div>
                <div class="input-group">
                    <label for="ref1_phone">Phone Number</label>
                    <input type="phone" name="ref1_phone" id="ref1_phone" placeholder="Enter number"
                        value="{{ $user->getMetaValue('d_ref1_phone') }}">
                </div>

            </div>
            <div class="ref ref2">
                <div class="title">
                    Reference 2
                </div>
                <div class="input-group">
                    <label for="ref2_fullname">Full Name</label>
                    <input type="text" name="ref2_fullname" id="ref2_fullname" placeholder="Enter name"
                        value="{{ $user->getMetaValue('d_ref2_fullname') }}">
                </div>
                <div class="input-group">
                    <label for="ref2_phone">Phone Number</label>
                    <input type="phone" name="ref2_phone" id="ref2_phone" placeholder="Enter number"
                        value="{{ $user->getMetaValue('d_ref2_phone') }}">
                </div>

            </div>

        </div>
    </div>
</div>


<div class="submit_row">
    <a href="javascript:void(0)" class="submit primary_button" onclick="this.validate('profile_step_2');">Submit</a>
</div>

<script>
    function toggleValidation(element) {
        var fileInput = document.getElementById('ehailing_driver_photo');
        if (element.value === 'yes') {
            fileInput.classList.remove('disabled');
            fileInput.disabled = false;
            fileInput.parentElement.classList.remove('disabled');
        } else {
            fileInput.classList.add('disabled');
            fileInput.disabled = true;
            fileInput.parentElement.classList.add('disabled');
            document.querySelector('#ehailing_driver_photo_filename').innerHTML = ''; // Clear file name
        }
    }
    const CheckFileSize = (event, id) => {
        console.log("file")
    }

    document.querySelectorAll("input[type='file']").forEach(element => {
        element.addEventListener("change", (event) => {
            const file = event.target.files[0]; // Get the first file from the input
            if (file) {
                const fileSizeInBytes = file.size; // Get the file size in bytes
                const fileSizeInMB = fileSizeInBytes / (1024 * 1024); // Convert bytes to megabytes

                if (fileSizeInMB > 4) {
                    document.querySelector(`#${event.target.id}_Error`).style.display = "flex"
                    event.target.value = ""
                } else {
                    // You can proceed with the file
                    document.querySelector(`#${event.target.id}_Error`).style.display = "none"
                }
            }


        })
    });
</script>
