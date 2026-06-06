@extends('layouts.owner')
@section('content')
<style>
        .page.chat-article-container .input-group input {
            width: 100%;
            border-radius: 18px !important
        }

        .group_chat_users {
            width: 100%;
            display: flex;
            align-items: center;
            height: 100%;
            margin-left: 10px;
            justify-content: flex-start !important;
    font-weight: 700 !important;
        }
        .page.chats{
            height: 100vh !important;
        }
        .page.chats>.left,
        .page.chats>.right{
            height: 95%;
        }
        .page.chats>.right .card_body{
            height: 100%;
        }
        @media screen and (max-width: 1600px) {
            .article-container {
    padding-left: 300px;
    padding-top: 90px;
    padding-bottom: 30px;
}
        }
        @media screen and (max-width: 1169px) {
            .article-container {
                padding-left: 0px;
                padding: 1rem;
                padding-top: 90px !important;
            }
            .page.chats>.left,
            .page.chats>.right{
                margin-top: 3rem !important; 
            }
        }
        @media screen and (max-width: 768px) {
            .page.chats>.right {
                margin: 0rem 0 !important;
            }

            div#group_chat_users {
                margin-left: 30px !important
            }

            .page.chat-article-container .input-group input {
                border-radius: 0px !important
            }

            .page.chats>.right .card_head h2 {
                color: #fff !important;
            }

            .page.chats>.right .card_head .chat_close {
                height: 25px;
                position: absolute;
                background: url('data:image/svg+xml,<svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.96867 18.7373L1.27637 10.4614L8.96867 2.18555" fill="%23336AEA"/><path d="M8.96867 18.7373L1.27637 10.4614L8.96867 2.18555" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>');
                background-repeat: no-repeat;
                background-position: center;
                background-size: contain;
            }

            .group_chat_users {

                width: 100%;
                height: 100%;
                font-weight: 700;
                justify-content: flex-start;
                display: flex;
                align-items: center;
                margin-left: 30px;
            }

            .group_chat_users h2 {
                width: auto;
                white-space: nowrap;
            }

            div#chat_right {
                transition: .5s all;
                left: 0 !important;
                transform: translateX(0);
            }

            div#chat_right.d-none {
                display: flex !important;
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
            .page.dashboard.chats.chat-article-container{
                    height: 100vh !important;
                }
                .page.chats>.left, .page.chats>.right{
                height :  100%;
            }
        }
        @media screen and (max-width : 500px) {
            .page.chats>.right .card_head {
                padding: 10px !important;
            }
            div#group_chat_users{
                font-size: 16px;
                }
                
                #group_chat_text {min-height: 58px;padding: 7px 65px 6px 15px;}
            
        }

        @media screen and (max-width : 450px) {
            .page.chats>.right .card_body .texts_area {
    height: calc(100vh - 149px) !important;}
        }
        @media screen and (min-width : 450px) {

#group_chat_text {
resize: none; /* Prevent resizing by user */
max-height: 80px; /* Set maximum height */
min-height : 58px;
    height: 58px;
    outline : none;
font-size : 13px;
} }
    </style>
    <article class="page dashboard chats article-container chat-article-container">

        <div class="left card contacts left-chat-container" id="chat_left">
            <div class="card_head">
                Inbox
            </div>
            <div class="card_body" id="chat_rooms">
                @if (count($refunds) > 0)
                    @foreach ($refunds as $key => $refund)
                        @php
                            if (substr(basename(request()->url()), -2) == $refund->id) {
                                $active = 'active';
                            } else {
                                $active = '';
                            }

                            if ($refund->image) {
                                $pimage = asset($refund->image);
                            } else {
                                $pimage = asset('img/dp.png');
                            }

                        @endphp

                        <a href="{{ route('owner.chat.group', $refund->id) }}">
                            <div class="contact {{ $active }}">
                                <div class="image_left">
                                    <div class="img" style="background-image: url({{ asset($pimage) }});"></div>
                                </div>
                                <div class="right_main">
                                    <div class="title_row">
                                        <div class="title">{{ $refund->order->listing->car_brand ?? '' }} </div>
                                        <div class="online_icon"> <svg width="8" height="8" viewBox="0 0 8 8"
                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="8" height="8" rx="4" fill="#2DB82D" />
                                            </svg></div>
                                        <div class="time"></div>
                                    </div>
                                    <div class="summ_row">
                                        <div class="pill"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                @endif

            </div>
        </div>

        <div class="right card chat right-chat-container" id="chat_right">
            <div class="card_head">
                <a href="{{ route('owner.chat.group') }}" class="chat_close" >

                </a>
                <div id="group_chat_users" class="group_chat_users">

                </div>
            </div>
            <div class="card_body">
                <input type="hidden" value="{{ $refund_id }}" name="refund_id" id="refund_id">
                <div class="texts_area" id="group_chat_area">

                </div>
                {{-- input area --}}
                <div class="input_area">
                    <div class="input-group">
                        <textarea type="text" placeholder="Type your message" name="message" id="group_chat_text" onkeyup="autoResize(event)"></textarea>
                        <span class="append send_button" onclick="send_group_message()">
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
        var group_chat_text = document.getElementById("group_chat_text");
        var refund_id = document.getElementById("refund_id");
        window.addEventListener("load", ()=>{

let isActive = false
if(window.innerWidth <= 1200){

    const Chats = document.querySelectorAll("#chat_rooms a .contact")
    Chats.forEach(element => {
        if(!isActive){

            if(element.classList.contains("active")){
                isActive = !isActive    
                document.querySelector("#chat_left").style.display = "none"
                document.querySelector("#chat_right").style.display = "flex"
            }else{
                document.querySelector("#chat_left").style.display = "flex"
                document.querySelector("#chat_right").style.display = "none"
                
            }
        }
    });
}
})
        setInterval(() => {
            get_group_chat();
        }, 2000);

        function get_group_chat() {

            $.ajax({
                type: 'POST',
                url: '{{ route('get.group.chat') }}',
                data: {
                    refund_id: refund_id.value,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    var group_chat = response.group_chat;
                    var html = '';

                    for (var c = 0; c < group_chat.length; c++) {

                        var messageClass = group_chat[c].user_id == "{{ auth()->user()->id }}" ? 'send' :
                            'receive';

                        var profilePic = group_chat[c].profile_pic ? group_chat[c].profile_pic :
                            asset('img/dp.png');

                        var displayStyle = group_chat[c].user_id == "{{ auth()->user()->id }}" ? 'none' :
                            'block';


                        html += `<div class="text ${messageClass}" id="">
                <div class="text_area">
                    <span>${group_chat[c].message}</span>
                    <div class="time">
                        <div class="icon">
                        </div>
                        <span>${group_chat[c].date}</span> <!-- Adjust this to show the message time -->
                    </div>
                    <div class="triangle_icon">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 0H13L3 10L0 0Z" fill="#eaf0fd" />
                        </svg>
                    </div>
                </div>
                <div class="img" style="background-image: url(${profilePic}); display: ${displayStyle};">
                </div>
            </div>`;
                    }

                    $('#group_chat_area').html(html);
                    get_group_chat_users();
                    // scrollChat();
                },
                error: function(xhr, status, error) {
                    console.log('Something went wrong!');
                }
            });

        }

        function get_group_chat_users() {

            $.ajax({
                type: 'POST',
                url: '{{ route('get.group.chat.users') }}',
                data: {
                    refund_id: refund_id.value,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    var group_chat_users = response.group_chat_users;
                    var html_users = '';

                    for (var u = 0; u < group_chat_users.length; u++) {
                        var user = group_chat_users[u];

                        // console.log(user.profile_pic.file);

                        var dp = group_chat_users[u].profile_pic ? group_chat_users[u].profile_pic :
                            asset('img/dp.png');

            //             html_users += `<div class="chat_head">
            //     <div class="image_left d-flex">
            //         <div class="img" style="background-image: url('${dp}');"
            //             id="chat_dp">
            //         </div>
            //     </div>
            //     <div class="head_main">
            //         <div class="title" id="chat_name">${group_chat_users[u].name}</div>
            //         <div class="time" id="chat_time">${group_chat_users[u].role}</div>
            //     </div>
            // </div>`;
            html_users += `<h2>${group_chat_users[u].name} <span>,</span> </h2>`;

                    }


                    $('#group_chat_users').html(html_users);
                },
                error: function(xhr, status, error) {
                    console.log('Something went wrong!');
                }
            });

        }

        function send_group_message() {

            var message = group_chat_text.value;
            if (!message) {
                return;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route('group.chat.store') }}',
                data: {
                    message: message,
                    refund_id: refund_id.value,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success == true) {
                        get_group_chat();
                        scrollChat();
                        group_chat_text.value = '';
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Somting went wrong!');
                }
            });

        }

        document.getElementById("group_chat_text").addEventListener("keydown", function(event) {
            if (event.keyCode === 13) {
                event.preventDefault();
                send_group_message();
            }
        });

        function scrollChat() {
            $('#group_chat_area').animate({
                scrollTop: $('#group_chat_area').offset().top + $('#group_chat_area')[0].scrollHeight
            }, 0);

        }
        function autoResize(e) {
        
        var textarea = document.getElementById("group_chat_text");
        textarea.style.height = "auto"; // Reset height to auto to calculate the correct height based on content
        if(e.target.value == ""){
        textarea.style.height ='36px' // Set height to scroll height, but no more than 200px
        }else{
        textarea.style.height = Math.min(textarea.scrollHeight, 200) + "px"; // Set height to scroll height, but no more than 200px
        }
    }

    </script>
@endsection
