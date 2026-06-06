@extends('layouts.admin')
@section('content')
    <article class="page dashboard chats article-container chat-article-container">
        <div class="left card contacts left-chat-container" id="chat_left">
            <div class="card_head">
                Inbox
            </div>
            <div class="card_body" id="chat_roomsff">
                {{-- {{ chat_rooms($chats) }} --}}

                <div class="contact" data-id="">
                    <div class="image_left">
                        <div class="img" style="background-image: url();"></div>
                    </div>
                    <div class="right_main">
                        <div class="title_row">
                            <div class="title"></div>
                            <div class="online_icon"> <svg width="8" height="8" viewBox="0 0 8 8" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect width="8" height="8" rx="4" fill="#2DB82D" />
                                </svg></div>
                            <div class="time"></div>
                        </div>
                        <div class="summ_row">
                            <div class="pill"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="right card chat right-chat-container" id="chat_right">
            <div class="card_head">
                <div class="chat_head">
                    <div class="image_left">
                        <div class="img" style="background-image: url({{ asset('img/dp.png') }});" id="chat_dp"></div>
                    </div>
                    <div class="head_main">
                        <div class="title" id="chat_name"></div>
                        <div class="time" id="chat_time"></div>
                    </div>
                </div>
                <div class="chat_close" onclick="reset_messages()"></div>
            </div>
            <div class="card_body">
                <div class="texts_area" id="texts_area">
                    {{-- Will be populated using AJAX --}}
                </div>
                {{-- input area --}}
                <div class="input_area">
                    <div class="input-group">
                        <input type="text" placeholder="Type your message" name="text" id="chat_text">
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
        var chat_rooms = document.getElementById("chat_rooms");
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
        }

        function send_message() {
            var text = chat_text.value;
            if (!text || !cur_chat) {
                return;
            }
            chat_text.value = '';

            var tmp_id = Math.round(Math.random() * 9999);
            html = `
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

            var data = {
                id: cur_chat,
                text: text
            };
            var headers = new Headers();
            headers.append('Content-Type', 'application/json');
            headers.append('X-CSRF-Token', '{{ csrf_token() }}');
            fetch('{{ route('chat.post') }}', {
                    method: 'POST',
                    headers: headers,
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    // texts_area.innerHTML = data.html;
                    chat_time.innerHTML = data.time;
                    // document.getElementById('chat_tmp_' + tmp_id + ' .time .icon').innerHTML = "sent";
                    scrollToBottom();
                })
                .catch(error => {
                    console.error('Error fetching new messages:', error);
                });
        }

        function load_new_chat(id) {
            cur_chat = id;
            getChatData(id, cur_chat);
            chat_text.focus();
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
                chat_text.focus();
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
        function getChatData(userId, curMsgId, mark_seen = false) {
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
                        update_chat_mobile(false);
                    }

                    // Update chat room list
                    updateChatRooms(data.chat_rooms);

                    updateData(data)


                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        }

        function updateData(data) {
            chat_name.innerHTML = data.name;
            chat_time.innerHTML = data.time;
            chat_dp.style.backgroundImage = `url(${data.dp})`;
            cur_msg = data.cur_msg;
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
                html = html +
                    (`<div class="text ${chat.is_sender ? 'send' : 'receive'}" id="chat_${chat.id}">
                <div class="text_area">
                <span>${chat.text}</span>
                <div class="time">
                <div class="icon">
                ${chat.is_sender ? ('('+chat.status+')') : ''}
                </div>
                <span>${chat.date}</span>
                </div>
                <div class="triangle_icon"><svg width="13" height="10" viewBox="0 0 13 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 0H13L3 10L0 0Z" fill="${chat.is_sender ? '#141F2B' : '#eaf0fd'}"/></svg></div>
                </div>
                <div class="img" style="background-image: url(${chat.is_sender ? chat.profile_pic : chat.user_profile_pic});"></div>
                </div>`);

            });
            $('#texts_area').html(html);
            scrollToBottom();

        }

        function updateChatRooms(chatRooms) {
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
        }

        function update_chat_mobile(update = undefined) {
            if (window.screen.availWidth > 1440) {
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
            } else {
                chat_left.classList.remove('d-none');
                chat_right.classList.add('d-none');
            }
        }
        window.addEventListener('load', function() {
            scrollToBottom();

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

            // @if ($chat_id)
            //     load_new_chat({{ $chat_id }});
            // @endif
        });
        window.addEventListener('resize', function() {
            console.log('resize')
            update_chat_mobile();
        });
    </script>
@endsection
