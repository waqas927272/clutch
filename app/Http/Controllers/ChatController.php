<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonInterface;

use App\Models\Chat;
use App\Models\ChatAttachment;
use App\Models\User;

class ChatController extends Controller
{
    public function getChat($id)
    {
        $user1 = auth()->user();
        $user2 = User::find($id);

        $chats = Chat::where(function ($query) use ($user1, $user2) {
            $query->where('sender_id', $user1->id)
                ->where('receiver_id', $user2->id);
        })
            ->orWhere(function ($query) use ($user1, $user2) {
                $query->where('sender_id', $user2->id)
                    ->where('receiver_id', $user1->id);
            })
            ->oldest()->get();
    }
    // POST request to get CHAT data (history of one chat AND the html for chat list)
    public function get(Request $request)
    {
        $user1 = auth()->user();
        $me = $user1;
        $user = User::find($request->id);
        $cur_msg = $request->cur_msg;
        $mark_seen = $request->mark_seen;

        $update_chat = true;
        if ($user) {

            $user2ID = $user->id;
            $chats = Chat::where(function ($query) use ($user1, $user2ID) {
                $query->where('sender_id', $user1->id)
                    ->where('receiver_id', $user2ID);
            })
                ->orWhere(function ($query) use ($user1, $user2ID) {
                    $query->where('sender_id', $user2ID)
                        ->where('receiver_id', $user1->id);
                })
                ->oldest()->get();

            // Fetch chat images
            $chatImages = ChatAttachment::where('sender_id', $user1->id)
                ->where('receiver_id', $user2ID)
                ->orWhere(function ($query) use ($user1, $user2ID) {
                    $query->where('sender_id', $user2ID)
                        ->where('receiver_id', $user1->id);
                })
                ->oldest()->get();

            // Merge text messages and images
            $allChats = $chats->concat($chatImages)->sortBy('created_at');

            // $html = chats_html($chats, true);

            $last_text = $user1->getLatestTextReceived($user2ID);
            $last_any_text = $user1->getLatestText($user2ID);
            $last_any_text_id = $last_any_text ? $last_any_text->id : 0;
            $time = $user->get_last_online();
            $dp = $user->getProfilePic();

            if ($cur_msg && $cur_msg == $last_any_text_id) {
                $update_chat = false;
            }

            if ($mark_seen) {
                Chat::where([
                    'sender_id' => $user2ID,
                    'receiver_id' => $me->id,
                ])
                    ->where('status', '!=', 'seen')
                    ->update(['status' => 'seen']);
            }
            $userName = $user->getFullName();


            // Generate chat data
            $chatData = chats_data($allChats);
        } else {
            // $html = '';
            $time = '';
            $dp = asset('img/dp.png');
            $userName = '';
            $chatData = [];
            $last_any_text_id = 0;
        }

        // Get Chatrooms
        $chatrooms = User::whereHas('sentMessages', function ($query) use ($me) {
            $query->where('receiver_id', $me->id);
        })
            ->orWhereHas('receivedMessages', function ($query) use ($me) {
                $query->where('sender_id', $me->id);
            })
            ->get()
            ->sortByDesc(function ($user) use ($me) {
                $lastSentMessage = $user->sentMessages->last();
                $lastReceivedMessage = $user->receivedMessages->last();

                if ($lastSentMessage && $lastReceivedMessage) {
                    return max($lastSentMessage->created_at, $lastReceivedMessage->created_at);
                } elseif ($lastSentMessage) {
                    return $lastSentMessage->created_at;
                } elseif ($lastReceivedMessage) {
                    return $lastReceivedMessage->created_at;
                }

                return null;
            });
        // $cr_html = chat_rooms($chatrooms, true, $request->id);



        $chatRoomData = chat_rooms_data($chatrooms, $request->id);

        return response()->json([
            'chats' => $chatData,
            'name' => $userName,
            'time' => $time,
            'dp' => $dp,
            'chat_rooms' => $chatRoomData,
            'update_chat' => $update_chat,
            'cur_msg' => $last_any_text_id,
        ]);
    }

    // public function post(Request $request)
    // {
    //     $me = auth()->user();
    //     $user = User::find($request->id);
    //     $text = $request->text;
    //     $user2ID = $user->id;

    //     $chat = Chat::create([
    //         'sender_id' => $me->id,
    //         'receiver_id' => $user2ID,
    //         'text' => $text,
    //         'status' => 'sent',
    //     ]);

    //     // Marking old chats as seen
    //     Chat::where([
    //         'sender_id' => $user2ID,
    //         'receiver_id' => $me->id,
    //     ])
    //         ->where('status', '!=', 'seen')
    //         ->update(['status' => 'seen']);

    //     return json_encode(['status' => 'success', 'text' => $text, 'time' => 'just now']);
    // }

    public function post(Request $request)
    {
        $me = auth()->user();
        $user = User::find($request->id);
        $text = $request->text;
        $user2ID = $user->id;


        if ($text) {
            $chat = Chat::create([
                'sender_id' => $me->id,
                'receiver_id' => $user2ID,
                'text' => $text,
                'status' => 'sent',
            ]);
        }


        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension(); // Extracting the extension

                // Encrypting the file name using SHA-256
                $encryptedName = hash('sha256', $originalName . time()) . '.' . $extension;

                $file->move(public_path('chats'), $encryptedName);

                // Save each file path individually
                $imageModel = new ChatAttachment();
                $imageModel->sender_id = $me->id;
                $imageModel->receiver_id = $user2ID;
                $imageModel->file_path = 'chats/' . $encryptedName;
                $imageModel->save();
            }
        }


        // Marking old chats as seen
        Chat::where([
            'sender_id' => $user2ID,
            'receiver_id' => $me->id,
        ])
            ->where('status', '!=', 'seen')
            ->update(['status' => 'seen']);

        return response()->json(['status' => 'success', 'text' => $text, 'time' => 'just now']);
    }
}
