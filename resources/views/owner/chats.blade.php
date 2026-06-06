@extends('layouts.owner')
@section('content')
    <style>
        article {
            padding-top: 125px;
            padding-left: 360px;
        }

        .page.dashboard {
            height: 100vh
        }

        .page.chats>.right {}

        .searchResults {
            display: none !important;
        }

        .searchBar {
            position: relative;
        }

        .searchBar input {
            width: calc(100% - 40px);
            margin: 20px 20px;
        }

        .searchBar svg {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            right: 40px;
        }

        body .main-container .mobileBottomNav.z-index {
            z-index: 100 !important;
        }

        .summ_row {
            max-width: 200px;
            overflow: hidden
        }

        div#chat_right {
            transition: .5s all;
            left: 0 !important;
            transform: translateX(0);
        }

        div#chat_right.d-none {
            /* display: flex !important; */
            transform: translateX(-100%);
        }

        .input_area {
            position: absolute;
            bottom: 0;
            width: 100%;
            left: 0;
            padding: 10px;
            background: white;
        }

        @media screen and (max-width : 1169px) {
            .page.chats.dashboard {
                padding-top: 150px !important;
            }

            .page.chats.dashboard {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media screen and (max-width : 768px) {
            .noMessage {
                margin-top: 20px;
            }

            div#chat_right {
                transition: .5s all;
                height: 100vh !important;

                left: 0 !important;
                transform: translateX(0);
            }

            div#chat_right.d-none {
                /* display: flex !important; */
                transform: translateX(-100%);
            }

            .input_area {
                position: absolute;
                bottom: 0;
                width: 100%;
                left: 0;
                padding: 10px;
                background: #fff;
            }

            .page.chats>.right .card_body .input_area .input-group textarea {
                border-radius: 0px !important;
            }

            .searchBar svg {
                right: 21px;
            }

            .page.chats>.left .searchBar input {
                margin-left: 0;
                margin-right: 0;
                padding-left: 0;
            }
        }

        @media screen and (max-width : 500px) {
            .page.chats>.right .card_body .input_area .input-group textarea#chat_text {
                padding: 4px 65px 6px 42px !important;
            }

        }

        @media screen and (max-width : 450px) {
            .send_button svg {
                width: 16px;
                height: 16px;
                margin-left: 20px !important;
            }

            .searchBar svg {
                width: 17px;
                height: 17px;
            }

            .page.chats>.right .card_body .texts_area {
                /* min-height: auto !important; */
                /* max-height: calc(100vh - 131px) !important */
            }

            .page.dashboard.chats.chat-article-container {
                /* height: 100vh !important; */
            }
        }

        @media screen and (min-width : 450px) {

            #chat_text {
                resize: none;
                /* Prevent resizing by user */
                max-height: 80px;
                padding-left: 40px;
                min-height: 58px;
                height: 58px;
                outline: none;
                font-size: 13px;
            }

        }


        .preview-image {
            max-width: 100px;
            max-height: 100px;
            margin-right: 10px;
            margin-bottom: 10px;
        }
    </style>
    <article class="page dashboard chats chat-article-container">

        <div class="left card contacts left-chat-container" id="chat_left">
            <div class="card_head">
                Inbox
            </div>
            <div class="searchBar">
                <input type="text" placeholder="Type to Search" class="search-input" onkeyup="SearchInput(event)">
                <div class="searchResults">
                </div>
                <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M13.0846 13.0994L18 18M15.1667 8.08333C15.1667 11.9953 11.9953 15.1667 8.08333 15.1667C4.17131 15.1667 1 11.9953 1 8.08333C1 4.17131 4.17131 1 8.08333 1C11.9953 1 15.1667 4.17131 15.1667 8.08333Z"
                        stroke="#8F92A1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            @if (count($chats) > 0 || $chat_id > 0)
                <div class="card_body" id="chat_rooms">
                    {{ chat_rooms($chats) }}
                </div>
            @else
                <h1 class="text-center w-100 noMessage">You have no message</h1>
            @endif
        </div>
        <div class="right card chat right-chat-container " id="chat_right" style="height: auto">
            <div class="card_head">
                <a id="link_add" onclick="redirect()">
                    <div class="chat_head">
                        <div class="image_left">
                            <div class="img" style="background-image: url({{ asset('img/dp.png') }});" id="chat_dp">
                            </div>
                        </div>
                        <div class="head_main">
                            <div class="title" id="chat_name"></div>
                            <div class="time" id="chat_time"></div>
                        </div>
                    </div>
                </a>
                <div class="chat_close" onclick="reset_messages()"></div>
            </div>
            <div class="card_body">
                <div class="texts_area" id="texts_area">
                    {{-- Will be populated using AJAX --}}
                </div>
                {{-- input area --}}
                <div class="input_area">
                    <div class="input-group">
                        <span
                            style="z-index: 1;
                                position: absolute;
                                left: 15px;
                                top: 20px;"
                            id="svgContainer">

                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M17 8.5008L9.43558 15.635C8.50889 16.509 7.25199 17 5.94144 17C4.63089 17 3.37401 16.509 2.44731 15.635C1.52061 14.761 1 13.5756 1 12.3396C1 11.1036 1.52061 9.91821 2.44731 9.04424L10.0118 1.91C10.6296 1.32733 11.4675 1 12.3412 1C13.2149 1 14.0528 1.32733 14.6706 1.91C15.2884 2.49266 15.6355 3.28292 15.6355 4.10693C15.6355 4.93094 15.2884 5.7212 14.6706 6.30386L7.09792 13.438C6.78902 13.7294 6.37006 13.8931 5.93321 13.8931C5.49636 13.8931 5.0774 13.7294 4.7685 13.438C4.4596 13.1467 4.28606 12.7516 4.28606 12.3396C4.28606 11.9276 4.4596 11.5324 4.7685 11.2411L11.7567 4.65811"
                                    stroke="#8F92A1" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                        </span>
                        <div id="preview" style="display: flex;border: 1px solid grey"></div>
                        <input type="file" name="images" id="fileInput" multiple accept="image/*,.doc,.docx,.csv,.pdf"
                            style="display: none;">

                        <!-- <input type="text" placeholder="Type your message" name="text" id="chat_text"> -->
                        <textarea style="max-height: 80px;" type="text" placeholder="Type your message" name="text" id="chat_text"
                            onkeyup="autoResize(event)"></textarea>

                        <span class="append send_button" onclick="send_message()">
                            <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.6398 2L11.498 13" stroke="#336AEA" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M22.6385 2L15.5484 22L11.4968 13L2.38086 9L22.6385 2Z" stroke="#336AEA"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </article>
    <script>
        const searchInput = document.querySelector('.search-input');
        const body = document.body; // Capture all document clicks

        //For image get or preiview
        document.addEventListener("DOMContentLoaded", function() {
            const svgContainer = document.getElementById("svgContainer");
            const preview = document.getElementById("preview");

            // Attach click event to SVG container
            svgContainer.addEventListener("click", function() {
                // Trigger click on file input when SVG is clicked
                document.getElementById("fileInput").click();
            });

            // Listen for file input changes
            document.getElementById("fileInput").addEventListener("change", function(event) {
                // Clear previous previews
                // console.log(event.target.files)
                preview.innerHTML = "";

                // Loop through selected files
                for (const file of event.target.files) {
                    // Create image element for preview
                    const extName = file.name.split(".")[1]
                    const img = document.createElement("img");
                    img.classList.add("preview-image");
                    if (extName == 'doc' || extName == 'docx') {
                        console.log(extName)
                        img.src = "{{ asset('img/doc.webp') }}"
                    } else if (extName == 'xls' || extName == 'xlsx') {
                        img.src = "{{ asset('img/xls.png') }}"
                    } else if (extName == 'pdf') {
                        img.src = "{{ asset('img/pdf.png') }}"
                    } else if (extName == 'csv') {
                        img.src = "{{ asset('img/csv.png') }}"
                    } else {
                        img.file = file;
                        const reader = new FileReader();
                        reader.onload = (function(aImg) {
                            return function(e) {
                                // Set image source to data URL
                                aImg.src = e.target.result;
                            };
                        })(img);

                        // Read file as data URL
                        reader.readAsDataURL(file);

                        // Append image to preview container
                    }
                    preview.appendChild(img);

                    // Create FileReader instance to read file
                }
            });
        });

        // Add "active" class on click and prevent default behavior for buttons
        searchInput.addEventListener('click', (event) => {
            event.preventDefault(); // Prevent buttons from submitting the form
            searchInput.classList.add('active');
        });

        // Remove "active" class and blur (lose focus) on click outside the input
        body.addEventListener('click', (event) => {
            if (!event.target.classList.contains('search-input') && searchInput.classList.contains('active')) {
                searchInput.classList.remove('active');
                searchInput.blur(); // Explicitly remove focus
            }
        });

        // Handle additional input focus logic if needed
        searchInput.addEventListener('focus', () => {
            // Your custom focus logic here, e.g., focusing other inputs based on conditions
        });

        var chat_rooms = document.getElementById("chat_rooms");
        var firstContact = document.querySelector('#chat_rooms .contact:nth-child(1)');
        var texts_area = document.getElementById("texts_area");
        var chat_name = document.getElementById("chat_name");
        var chat_text = document.getElementById("chat_text");
        var chat_time = document.getElementById("chat_time");
        var chat_dp = document.getElementById("chat_dp");
        var cur_chat = 0;
        var cur_el = false;
        var cur_msg = 0;

        var chat_opened = false;
        var chat_left = document.getElementById("chat_left");
        var chat_right = document.getElementById("chat_right");

        var chat_data = [];

        function scrollToBottom() {
            texts_area.scrollTop = texts_area.scrollHeight;
            console.log("first")
        }

        // function send_message() {
        //     var text = chat_text.value;
        //     if (!text || !cur_chat) {
        //         return;
        //     }
        //     chat_text.value = '';

        //     var tmp_id = Math.round(Math.random() * 9999);
        //     html = `
    //         <div class="text send" id="chat_tmp_${tmp_id}">
    //         <div class="text_area">
    //         <span>${text}</span>
    //         <div class="time">
    //         <div class="icon"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3.25V6.75C7 6.82292 6.97656 6.88281 6.92969 6.92969C6.88281 6.97656 6.82292 7 6.75 7H4.25C4.17708 7 4.11719 6.97656 4.07031 6.92969C4.02344 6.88281 4 6.82292 4 6.75V6.25C4 6.17708 4.02344 6.11719 4.07031 6.07031C4.11719 6.02344 4.17708 6 4.25 6H6V3.25C6 3.17708 6.02344 3.11719 6.07031 3.07031C6.11719 3.02344 6.17708 3 6.25 3H6.75C6.82292 3 6.88281 3.02344 6.92969 3.07031C6.97656 3.11719 7 3.17708 7 3.25ZM9.67969 8.13281C9.67969 8.13281 9.77474 7.97005 9.96484 7.64453C10.1549 7.31901 10.25 6.77083 10.25 6C10.25 5.22917 10.0599 4.51823 9.67969 3.86719C9.29948 3.21615 8.78385 2.70052 8.13281 2.32031C7.48177 1.9401 6.77083 1.75 6 1.75C5.22917 1.75 4.51823 1.9401 3.86719 2.32031C3.21615 2.70052 2.70052 3.21615 2.32031 3.86719C1.9401 4.51823 1.75 5.22917 1.75 6C1.75 6.77083 1.9401 7.48177 2.32031 8.13281C2.70052 8.78385 3.21615 9.29948 3.86719 9.67969C4.51823 10.0599 5.22917 10.25 6 10.25C6.77083 10.25 7.48177 10.0599 8.13281 9.67969C8.78385 9.29948 9.29948 8.78385 9.67969 8.13281ZM11.1953 2.98828C11.1953 2.98828 11.3294 3.2181 11.5977 3.67773C11.8659 4.13737 12 4.91146 12 6C12 7.08854 11.7318 8.09245 11.1953 9.01172C10.6589 9.93099 9.93099 10.6589 9.01172 11.1953C8.09245 11.7318 7.08854 12 6 12C4.91146 12 3.90755 11.7318 2.98828 11.1953C2.06901 10.6589 1.34115 9.93099 0.804688 9.01172C0.268229 8.09245 0 7.08854 0 6C0 4.91146 0.268229 3.90755 0.804688 2.98828C1.34115 2.06901 2.06901 1.34115 2.98828 0.804688C3.90755 0.268229 4.91146 0 6 0C7.08854 0 8.09245 0.268229 9.01172 0.804688C9.93099 1.34115 10.6589 2.06901 11.1953 2.98828Z" fill="#8F92A1"/></svg></div>
    //         <span>just now</span>
    //         </div>
    //         <div class="triangle_icon"><svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0H13L3 10L0 0Z" fill="#141F2B"/></svg></div>
    //         </div>
    //         <div class="img" style="background-image: url(<?= auth()->user()->getProfilePic() ?>);"></div>
    //         </div>
    //         `;
        //     texts_area.insertAdjacentHTML('beforeend', html);

        //     var data = {
        //         id: cur_chat,
        //         text: text
        //     };
        //     var headers = new Headers();
        //     headers.append('Content-Type', 'application/json');
        //     headers.append('X-CSRF-Token', '{{ csrf_token() }}');
        //     fetch('{{ route('chat.post') }}', {
        //             method: 'POST',
        //             headers: headers,
        //             body: JSON.stringify(data)
        //         })
        //         .then(response => response.json())
        //         .then(data => {
        //             // texts_area.innerHTML = data.html;
        //             chat_time.innerHTML = data.time;
        //             // document.getElementById('chat_tmp_' + tmp_id + ' .time .icon').innerHTML = "sent";
        //             scrollToBottom();
        //         })
        //         .catch(error => {
        //             console.error('Error fetching new messages:', error);
        //         });
        // }

        function send_message() {
            var text = chat_text.value;
            var fileInput = document.getElementById('fileInput');
            var preview = document.getElementById("preview");
            var files = fileInput.files;

            // Clear input fields
            chat_text.value = '';

            if (text || (files && files.length > 0)) {
                var formData = new FormData();
                formData.append('text', text);
                formData.append('id', cur_chat);

                if (files) {
                    for (var i = 0; i < files.length; i++) {
                        formData.append('images[]', files[i]);
                    }

                    preview.innerHTML = "";
                }

                var headers = new Headers();
                headers.append('X-CSRF-Token', '{{ csrf_token() }}');

                fetch('{{ route('chat.post') }}', {
                        method: 'POST',
                        headers: headers,
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        chat_time.innerHTML = data.time;
                        if (text) {
                            displayMessage(text);
                        }
                        if (files) {
                            for (var i = 0; i < files.length; i++) {
                                displayImage(files[i]);
                            }
                        }
                        scrollToBottom();
                    })
                    .catch(error => {
                        console.error('Error fetching new messages:', error);
                    });
            }
        }

        function displayMessage(text) {
            var tmp_id = Math.round(Math.random() * 9999);
            var html = `
                <div class="text send" id="chat_tmp_${tmp_id}">
                    <div class="text_area">
                        <span>${text}</span>
                        <div class="time">
                            <div class="icon"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3.25V6.75C7 6.82292 6.97656 6.88281 6.92969 6.92969C6.88281 6.97656 6.82292 7 6.75 7H4.25C4.17708 7 4.11719 6.97656 4.07031 6.92969C4.02344 6.88281 4 6.82292 4 6.75V6.25C4 6.17708 4.02344 6.11719 4.07031 6.07031C4.11719 6.02344 4.17708 6 4.25 6H6V3.25C6 3.17708 6.02344 3.11719 6.07031 3.07031C6.11719 3.02344 6.17708 3 6.25 3H6.75C6.82292 3 6.88281 3.02344 6.92969 3.07031C6.97656 3.11719 7 3.17708 7 3.25ZM9.67969 8.13281C9.67969 8.13281 9.77474 7.97005 9.96484 7.64453C10.1549 7.31901 10.25 6.77083 10.25 6C10.25 5.22917 10.0599 4.51823 9.67969 3.86719C9.29948 3.21615 8.78385 2.70052 8.13281 2.32031C7.48177 1.9401 6.77083 1.75 6 1.75C5.22917 1.75 4.51823 1.9401 3.86719 2.32031C3.21615 2.70052 2.70052 3.21615 2.32031 3.86719C1.9401 4.51823 1.75 5.22917 1.75 6C1.75 6.77083 1.9401 7.48177 2.32031 8.13281C2.70052 8.78385 3.21615 9.29948 3.86719 9.67969C4.51823 10.0599 5.22917 10.25 6 10.25C6.77083 10.25 7.48177 10.0599 8.13281 9.67969C8.78385 9.29948 9.29948 8.78385 9.67969 8.13281ZM11.1953 2.98828C11.1953 2.98828 11.3294 3.2181 11.5977 3.67773C11.8659 4.13737 12 4.91146 12 6C12 7.08854 11.7318 8.09245 11.1953 9.01172C10.6589 9.93099 9.93099 10.6589 9.01172 11.1953C8.09245 11.7318 7.08854 12 6 12C4.91146 12 3.90755 11.7318 2.98828 11.1953C2.06901 10.6589 1.34115 9.93099 0.804688 9.01172C0.268229 8.09245 0 7.08854 0 6C0 4.91146 0.268229 3.90755 0.804688 2.98828C1.34115 2.06901 2.06901 1.34115 2.98828 0.804688C3.90755 0.268229 4.91146 0 6 0C7.08854 0 8.09245 0.268229 9.01172 0.804688C9.93099 1.34115 10.6589 2.06901 11.1953 2.98828Z" fill="#8F92A1"/></svg></div>
                            <span>just now</span>
                        </div>
                        <div class="triangle_icon"><svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0H13L3 10L0 0Z" fill="#141F2B"/></svg></div>
                    </div>
                    <div class="img" style="background-image: url(<?= auth()->user()->getProfilePic() ?>);"></div>
                </div>
            `;
            texts_area.insertAdjacentHTML('beforeend', html);
        }

        function displayImage(file) {
            var tmp_id = Math.round(Math.random() * 9999);
            var html = `
                    <div class="text send" id="chat_tmp_${tmp_id}">
                        <div class="text_area">
                            <img src="${URL.createObjectURL(file)}" alt="Image" style="width: 100%;height: 18vh">
                            <div class="time">
                                <div class="icon"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3.25V6.75C7 6.82292 6.97656 6.88281 6.92969 6.92969C6.88281 6.97656 6.82292 7 6.75 7H4.25C4.17708 7 4.11719 6.97656 4.07031 6.92969C4.02344 6.88281 4 6.82292 4 6.75V6.25C4 6.17708 4.02344 6.11719 4.07031 6.07031C4.11719 6.02344 4.17708 6 4.25 6H6V3.25C6 3.17708 6.02344 3.11719 6.07031 3.07031C6.11719 3.02344 6.17708 3 6.25 3H6.75C6.82292 3 6.88281 3.02344 6.92969 3.07031C6.97656 3.11719 7 3.17708 7 3.25ZM9.67969 8.13281C9.67969 8.13281 9.77474 7.97005 9.96484 7.64453C10.1549 7.31901 10.25 6.77083 10.25 6C10.25 5.22917 10.0599 4.51823 9.67969 3.86719C9.29948 3.21615 8.78385 2.70052 8.13281 2.32031C7.48177 1.9401 6.77083 1.75 6 1.75C5.22917 1.75 4.51823 1.9401 3.86719 2.32031C3.21615 2.70052 2.70052 3.21615 2.32031 3.86719C1.9401 4.51823 1.75 5.22917 1.75 6C1.75 6.77083 1.9401 7.48177 2.32031 8.13281C2.70052 8.78385 3.21615 9.29948 3.86719 9.67969C4.51823 10.0599 5.22917 10.25 6 10.25C6.77083 10.25 7.48177 10.0599 8.13281 9.67969C8.78385 9.29948 9.29948 8.78385 9.67969 8.13281ZM11.1953 2.98828C11.1953 2.98828 11.3294 3.2181 11.5977 3.67773C11.8659 4.13737 12 4.91146 12 6C12 7.08854 11.7318 8.09245 11.1953 9.01172C10.6589 9.93099 9.93099 10.6589 9.01172 11.1953C8.09245 11.7318 7.08854 12 6 12C4.91146 12 3.90755 11.7318 2.98828 11.1953C2.06901 10.6589 1.34115 9.93099 0.804688 9.01172C0.268229 8.09245 0 7.08854 0 6C0 4.91146 0.268229 3.90755 0.804688 2.98828C1.34115 2.06901 2.06901 1.34115 2.98828 0.804688C3.90755 0.268229 4.91146 0 6 0C7.08854 0 8.09245 0.268229 9.01172 0.804688C9.93099 1.34115 10.6589 2.06901 11.1953 2.98828Z" fill="#8F92A1"/></svg></div>
                                <span>just now</span>
                            </div>
                            <div class="triangle_icon"><svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0H13L3 10L0 0Z" fill="#141F2B"/></svg></div>
                        </div>
                        <div class="img" style="background-image: url(<?= auth()->user()->getProfilePic() ?>);"></div>
                    </div>
                `;
            texts_area.insertAdjacentHTML('beforeend', html);
        }

        function load_new_chat(id) {
            cur_chat = id;
            getChatData(id, cur_chat);
        }

        function load_messages(el, id, mark_seen = false) {
            cur_chat = id;
            cur_el = el;
            getChatData(id, cur_chat, mark_seen);
            if (el !== 0) {
                for (let i of document.querySelectorAll('.contacts .contact')) {
                    if (el.dataset && i.dataset.id != el.dataset.id) {
                        i.classList.remove('active');
                    }
                }
                if (el) {
                    el.classList.add('active');
                }
            } else {
                console.log('resetting');
                texts_area.innerHTML = '';
                chat_name.innerHTML = '';
                chat_time.innerHTML = '';
            }

            // use some animation here if needed
            //texts_area.innerHTML = ''; 
        }
        /******************** New Chats Code ************************/
        const NavbarBottom = document.querySelector('.mobileBottomNav');
        const closeBtn = document.querySelector('.chat_close');
        const ChatContact = document.querySelectorAll('.contact');

        ChatContact.forEach(function(chat) {
            chat.addEventListener('click', function() {
                NavbarBottom.classList.add('z-index');
            })
        })

        closeBtn.addEventListener('click', () => {
            NavbarBottom.classList.remove('z-index');
        })
        const searchUsersArr = []
        const AddSearchUsers = (data) => {
            searchUsersArr.push({
                name: data.full_name.toLowerCase(),
                full_name: data.full_name,
                img: data.profile_pic,
                profile_pic: data.profile_pic,
                id: data.id,
                is_online: data.is_online,
                is_active: data.is_active,
                latest_text_date: data.latest_text_date,
                unseen_count: data.unseen_count,
                latest_text: data.latest_text
            })
        }


        function getChatData(userId, curMsgId, mark_seen = false) {
            redirectProfile(userId);
            var data = {
                id: userId,
                cur_msg: curMsgId,
                mark_seen: mark_seen
            };
            // console.log(data);
            $.ajax({
                type: 'POST',
                url: '{{ route('chat.get') }}',
                data: data,
                headers: {
                    'X-CSRF-Token': "{{ csrf_token() }}"
                },
                success: function(response) {

                    var data = response;

                    // Render chat data (AND scroll to bottom)
                    renderChats(data.chats);
                    if (data.chats.length) {
                        update_chat_mobile(true);

                    } else {
                        // update_chat_mobile(false);
                    }

                    // Update chat room list
                    updateChatRooms(data.chat_rooms);
                    data.chat_rooms.forEach(element => {
                        if (searchUsersArr.filter(el => el.name.toLowerCase() == element.full_name
                                .toLowerCase()).length > 0) {} else {
                            AddSearchUsers(element)
                        }
                    });

                    updateData(data, userId);

                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function redirectProfile(userId) {
            var link = document.getElementById('link_add');
            // Assuming you have a named route in Laravel
            var href = "{{ route('owner.driver.get', ['id' => ':userId']) }}";
            href = href.replace(':userId', userId);
            link.setAttribute('href', href);
        }



        function updateData(data, userId) {
            chat_name.innerHTML = data.name;
            chat_time.innerHTML = data.time;
            cur_msg = data.cur_msg;
            chat_dp.style.backgroundImage = `url(${data.dp})`;
        }

        function renderChats(chats, force = false) {
            // We have this check to only update when needed (otherwise use can't scroll through old chats easily)
            if (!force && chats.length == chat_data.length) {
                // only updating the seen status
                for (let c of chats) {
                    if (c.is_sender) {

                        document.querySelector(`#chat_${c.id} .icon`).innerHTML = `(${c.status})`;

                    }
                }
                return;
            }

            // pass in empty chats for refreshing the html (for updating date, seen status etc)
            if (!chats) {
                chats = chat_data;
            }
            chat_data = chats;
            var html = '';
            chats.forEach(function(chat) {

                var displayStyle = chat.receiver_id != "{{ auth()->user()->id }}" ? 'none' :
                    'block';


                html += `<div class="text ${chat.is_sender ? 'send' : 'receive'}" id="chat_${chat.id}">
                        <div class="text_area">
                            ${chat.type === 'image' ?
                                `<img src="${chat.image}" alt="Image" style="width: 100%;height: auto">
                                                                    <div class="time">
                                                                        <span>${chat.date}</span>
                                                                    </div>`
                                :
                    chat.type === 'doc' || chat.type === 'csv' ?
                        `<a href="${chat.file}" download="${chat.file}" style="display : flex; align-items : center; gap : 10px; color : white">
                                                                <div class="file-icon">
                                                                    ${chat.type == "doc" || chat.type == 'docx' ? 
                                                                    `
                                    <img src='{{ asset('img/doc.webp') }}' style="width: 40px;">
                                    ` : `
                                    <img src='{{ asset('img/csv.png') }}' style="width: 40px;">
                                    `
                                                                }
                                                                    </div>
                                                                <div class="file-details">
                                                                    <span>${chat.type} File</span>
                                                                </div>
                                                            </a>
                                                            `
                        :
                        `<span>${chat.text}</span>
                                                            <div class="time">
                                                                <div class="icon">
                                                                    ${chat.is_sender ? '(' + chat.status + ')' : ''}
                                                                </div>
                                                                <span>${chat.date}</span>
                                                            </div>`
                        }
                        <div class="triangle_icon">
                            <svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0H13L3 10L0 0Z" fill="${chat.is_sender ? '#141F2B' : '#eaf0fd'}"/>
                            </svg>
                        </div>
                    </div>

                    <div class="img" style="background-image: url(${chat.is_sender ? chat.profile_pic : chat.user_profile_pic}); display: ${displayStyle};"></div>
                </div>`;

            });

            $('#texts_area').html(html);
            scrollToBottom();
        }

        function updateChatRooms(chatRooms) {
            const searchBar = document.querySelector(".searchBar input")
            if (searchBar.classList.contains("active") && searchBar.value != "") {
                chatRooms = searchUsersArr.filter(item => item.name.toLowerCase().startsWith(searchBar.value.toLowerCase()))
            }
            var html = '';
            chatRooms.forEach(function(cr) {
                html = html + (
                    `<div class="contact ${cr.is_online ? 'online' : ''} ${cr.is_active ? 'active' : ''}" data-id="${cr.id}" onclick="load_messages(this, ${cr.id}, true)">
                <div class="image_left">
                <div class="img" style="background-image: url(${cr.profile_pic});"></div>
                </div>
                <div class="right_main">
                <div class="title_row">
                <div class="title">${cr.full_name}</div>
                <div class="online_icon"> <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="8" height="8" rx="4" fill="#2DB82D"/></svg></div>
                <div class="time">${cr.latest_text_date}</div>
                </div>
                <div class="summ_row ${cr.unseen_count ? 'unread' : ''}">
                ${cr.latest_text}
                <div class="pill">${ cr.unseen_count }</div>
                </div>
                </div>
                </div>`
                );
            });
            $('#chat_rooms').html(html);
        }
        /******************** End of New Chats Code *****************/
        function update_chat() {
            load_messages(cur_el, cur_chat);
        }

        function reset_messages() {
            load_messages(0, 0);
            if (window.innerWidth < 1200) {
                document.querySelector("#chat_left").classList.remove("d-none")
                document.querySelector("#chat_right").classList.add("d-none")
            }
        }

        function update_chat_mobile(update = undefined) {
            if (window.screen.availWidth > 1200) {
                chat_right.classList.remove('d-none');
                chat_left.classList.remove('d-none');
                return;
            }
            if (update != undefined) {
                chat_opened = update;
            }

            if (chat_opened) {
                chat_right.classList.remove('d-none');
                chat_left.classList.add('d-none');
                console.log("first")
            } else {
                chat_left.classList.remove('d-none');
                chat_right.classList.add('d-none');
            }
        }




        window.addEventListener('load', function() {
            scrollToBottom();


            if (chat_rooms && chat_rooms.children.length > 0 && window.innerWidth > 1200) {
                firstContact.click();
            }


            // Enter key sends text
            // chat_text.addEventListener('keyup', function(event) {
            //     if (event.keyCode === 13) {
            //         send_message();
            //     }
            // });
            // document.querySelector('#chat_rooms .contact:nth-child(1)').click();
            // Enter key sends text
            chat_text.addEventListener('keyup', function(event) {
                if (event.keyCode === 13) {
                    send_message();
                }

            });

            // Periodically updating the chat history each second
            setInterval(update_chat, 1000);
            setInterval(() => {
                renderChats(false, true);
            }, 30000);

            document.addEventListener("keydown", function(event) {
                // Check if the pressed key is the "Esc" key (key code 27)
                if (event.keyCode === 27) {
                    reset_messages()
                }
            });
            update_chat_mobile()

            @if ($chat_id)
                load_new_chat({{ $chat_id }});
            @endif
            if (window.location.href.split("chats/")[1] && window.innerWidth < 1200) {
                console.log(window.location.href.split("chat/")[0])
                document.querySelector("#chat_left").classList.add("d-none")
                document.querySelector("#chat_right").classList.remove("d-none")
            } else {
                update_chat_mobile();
            }
        });
        window.addEventListener('resize', function() {
            console.log('resize')
            update_chat_mobile();
        });

        function autoResize(e) {

            var textarea = document.getElementById("chat_text");
            var messagesBox = document.querySelector(".page.chats>.right .card_body .texts_area");
            textarea.style.height = "auto"; // Reset height to auto to calculate the correct height based on content
            if (e.target.value == "") {
                textarea.style.height = '36px'
                if (window.innerWidth < 768) {

                    messagesBox.setAttribute('style', 'min-height : 90% !important')
                }
            } else {
                textarea.style.height = Math.min(textarea.scrollHeight, 200) +
                    "px";
                if (window.innerWidth < 768) {
                    messagesBox.setAttribute('style', 'min-height : calc(100vh - 182px) !important')
                }
            }
        }

        const SearchInput = (e) => {
            const template = document.createElement("template")
            const searchedResults = document.querySelector(".searchResults")
            searchedResults.innerHTML = ""
            const searchedValue = searchUsersArr.filter(item => item.name.toLowerCase().startsWith(e.target.value
                .toLowerCase()));
            searchedValue.forEach(element => {
                console.log(element)
                template.innerHTML = `
            <div class="user" onclick="load_messages(this, ${element.id}, true)">
            <img src="${element.img}" alt="">
            <h2>${element.name}</h2>
            </div>
            `
                searchedResults.append(template.content.firstElementChild)
            });

            if (e.target.value == "") {
                searchedResults.innerHTML = ""
            }
        }
    </script>
@endsection
