<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    function getProfile()
    {
        return view('driver.profile');
    }
    function getWallet()
    {
        $user = auth()->user();
        $transactions = Transaction::all();
        $orders = $user->orders;
        return view('driver.wallet', compact('user', 'transactions', 'orders'));
    }
    function getReferrals()
    {
        return view('driver.referrals');
    }
    
    function getDashboard()
    {
        $user = auth()->user();
        // $orders = $user->orders()->paginate(10);
        $orders = $user->orders()->paginate(10);
        return view('driver.dashboard', compact('orders'));
    }
    function getVehicle($id=0)
    {
        return view('driver.single_vehicle');
    }
    function getChats()
    {
        $me = auth()->user();
        $chats = User::whereHas('sentMessages', function ($query) use ($me) {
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
        return view('driver.chats', compact('chats'));
    }



}
