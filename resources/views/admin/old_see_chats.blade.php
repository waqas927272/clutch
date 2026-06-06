@extends('layouts.admin')
@section('content')
    <article class="page dashboard chats article-container chat-article-container">

        <style>
            /* .page.chats>.right {
                            width: 100%;
                            padding: 16px 8px;
                            margin-left: 0;
                        } */
        </style>


        <div class="left card contacts left-chat-container" id="chat_left">
            <div class="card_head">
                Inbox
            </div>
            <div class="card_body" id="chat_rooms">
                @if (count($users) > 0)
                    @foreach ($users as $key => $chat_user)
                        @php
                            if (substr(basename(request()->url()), -2) == $chat_user['receiver_id']) {
                                $active = 'active';
                            } else {
                                $active = '';
                            }

                            if ($chat_user['user_profile_pic']) {
                                $pimage = $chat_user['user_profile_pic'];
                            } else {
                                $pimage = asset('img/dp.png');
                            }

                        @endphp

                        <a href="{{ route('admin.chat.see', $chat_user['receiver_id']) }}">
                            <div class="contact {{ $active }}">
                                <div class="image_left">
                                    <div class="img" style="background-image: url({{ $pimage }});">
                                    </div>
                                </div>
                                <div class="right_main">
                                    <div class="title_row">
                                        <div class="title">{{ $chat_user['sender_name'] ?? '' }} </div>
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
            <div class="card_head" id="group_chat_users">

                {{-- <div class="chat_head">
                    <div class="image_left d-flex">
                        <div class="img" style="background-image: url('{{ $chat_user->getProfilePic() }}');" id="chat_dp">
                        </div>
                    </div>
                    <div class="head_main">
                        <div class="title" id="chat_name">{{ $chat_user->getFullName() }}</div>
                        <div class="time" id="chat_time">{{ $chat_user->role ?? '' }}</div>
                    </div>
                </div> --}}

            </div>
            <div class="card_body">
                <input type="hidden" value="{{ $see }}" name="receiver_id" id="receiver_id">
                <div class="texts_area" id="see_chat">

                </div>
            </div>
        </div>

    </article>
    <script>
        var receiver_id = document.getElementById("receiver_id");

        // setInterval(() => {
        get_chat_see();
        // }, 1000);

        function get_chat_see() {
            $.ajax({
                type: 'POST',
                url: '{{ route('get.chat.see') }}',
                data: {
                    receiver_id: receiver_id.value,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    var see_chat = response.see_chat;
                    var html = '';

                    for (var c = 0; c < see_chat.length; c++) {

                        var displayStyle = see_chat[c].is_sender != "{{ auth()->user()->id }}" ? 'none' :
                            'block';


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
                        </div>`;
                    }

                    $('#see_chat').html(html);
                    // scrollChat();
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
