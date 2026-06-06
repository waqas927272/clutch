@extends('layouts.admin')
@section('content')
    <article class="page dashboard chats article-container chat-article-container">

        <style>
            .page.chats>.left .card_body .contact .image_left .img {
                display: flex;
                width: 35px;
                height: 35px;
                border-radius: 100%;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                margin-right: 9px;
            }
        </style>


        @if (count($chat_see) > 0)
            <div class="left card contacts left-chat-container" id="chat_left">
                <div class="card_head">
                    Inbox
                </div>
                <div class="card_body" id="chat_rooms">
                    @foreach ($chat_see as $user)
                        <a href="javascript:void(0);"
                            onclick="get_chat_see({{ $user->sender_id }}, {{ $user->receiver_id }})">

                            <div class="contact">

                                <div class="d-flex">
                                    <div class="image_left">
                                        <div class="img"
                                            style="background-image: url({{ $user->sender->getProfilePic() ?? '' }});">
                                        </div>
                                    </div>
                                    <div class="right_main">
                                        <div class="title_row">
                                            <div class="title">
                                                {{ $user->sender->getFullName() ?? '' }} &nbsp;
                                                {{-- {{ $user->receiver->getFullName() ?? '' }} --}}
                                            </div>
                                            <div class="online_icon">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <rect width="8" height="8" rx="4" fill="#2DB82D" />
                                                </svg>
                                            </div>
                                            <div class="time"></div>
                                        </div>
                                        <div class="summ_row">
                                            <h2>{{ $user->sender->role ?? '' }}</h2>
                                        </div>
                                    </div>
                                    <div class="image_left">
                                        <div class="img"
                                            style="background-image: url({{ $user->receiver->getProfilePic() ?? '' }});">
                                        </div>
                                    </div>
                                    <div class="right_main">
                                        <div class="title_row">
                                            <div class="title">
                                                {{ $user->receiver->getFullName() ?? '' }}
                                            </div>
                                            <div class="online_icon">
                                                <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <rect width="8" height="8" rx="4" fill="#2DB82D" />
                                                </svg>
                                            </div>
                                            <div class="time"></div>
                                        </div>
                                        <div class="summ_row">
                                            <div class="summ_row">
                                                <h2>{{ $user->receiver->role ?? '' }}</h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
            <div class="right card chat right-chat-container" id="chat_right">
                <div class="card_head" id="group_chat_users">

                </div>
                <div class="card_body">
                    <input type="hidden" value="{{ $chat_id }}" name="receiver_id" id="receiver_id">
                    <div class="texts_area" id="see_chat">

                    </div>
                </div>
            </div>
        @else
            <h1 class="text-center w-100 mt-3">You have no message</h1>
        @endif

    </article>
    <script>
        var receiver_id = document.getElementById("receiver_id");

        function get_chat_see(senderId, receiverId) {

            $.ajax({
                type: 'POST',
                url: '{{ route('get.chat.see') }}',
                data: {
                    sender_id: senderId,
                    receiver_id: receiverId
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);
                    var see_chat = response.see_chat;
                    var html = '';

                    for (var c = 0; c < see_chat.length; c++) {

                        var displayStyle = see_chat[c].is_sender != "{{ auth()->user()->id }}" ? 'none' :
                            'block';

                        var profilePic = see_chat[c].is_sender ? see_chat[c].user_profile_pic : see_chat[c]
                            .user_profile_pic;


                        html += `<div class="text ${see_chat[c].is_sender ? 'receive' : 'send'}" id="">
                        <div class="text_area">
                            <span>${see_chat[c].text}</span>
                            <div class="time">
                                <div class="icon">
                                </div>
                                <span>${see_chat[c].date}</span>
                            </div>
                            <div class="triangle_icon">
                                <svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 0H13L3 10L0 0Z" fill="#eaf0fd" />
                                </svg>
                            </div>
                            </div>
                            <div class="img" style="background-image: url(${profilePic});">
                            </div>
                    </div>`;
                    }

                    $('#see_chat').html(html);
                    scrollChat();
                },
                error: function(xhr, status, error) {
                    console.log('Something went wrong!');
                }
            });
        }



        function scrollChat() {
            $('#see_chat').animate({
                scrollTop: $('#see_chat').offset().top + $('#see_chat')[0].scrollHeight
            }, 0);

        }
    </script>
@endsection
