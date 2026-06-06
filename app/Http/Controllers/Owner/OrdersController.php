<?php

namespace App\Http\Controllers\Owner;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Middleware\User;
use App\Mail\AcceptMail;
use App\Mail\HandOverMail;
use App\Mail\RejectMail;
use App\Models\Listing;
use Illuminate\Support\Facades\Mail;

class OrdersController extends Controller
{
    public function getOrders(Request $request)
    {
        $user = auth()->user();
        $orders = Order::query();

        $orders = $orders->whereHas('listing.user', function ($query) use ($user) {
            $query->where('id', $user->id);
        });

        if ($request->status == 'approved') {
            $orders = $orders->where('status', 'approved')
                ->where('payment_status', '!=', 'completed')
                ->where(function ($query) {
                    $query->whereDate('end_date', '>=', now())
                        ->orWhere('end_date', null);
                });
        } else if ($request->status == 'current') {
            $orders = $orders->where('status', 'approved')
                ->where('payment_status', 'completed')
                ->where('handover', '!=', 'checkedin')
                ->orWhere('handover', 'checkedout')
                ->where(function ($query) {
                    $query->whereDate('end_date', '>=', now())
                        ->orWhere('end_date', null);
                });
        } else if ($request->status == 'past') {
            $orders = $orders->where('status', 'approved')
                ->where('payment_status', 'completed')
                ->where('handover', 'checkedin');
                // ->whereDate('end_date', '<',  now());
        } else if ($request->status == 'late') {
            $orders = $orders->where('status', 'approved')
                ->where('payment_status', 'completed')
                ->where('handover', '!=', 'checkedin')
                ->whereDate('end_date', '<', now());
        } else if ($request->status == 'cancel') {
            $orders = $orders->where('status', 'cancel');
        } else {
            $orders = $orders->where('status', 'pending');
        }

        $orders = $orders->latest()->get();

        $title = "Orders";
        return view('owner.orders', compact('user', 'orders', 'title'));
    }

    public function getOrder($id)
    {
        $order = Order::findOrFail($id);
        $vehicle = $order->vehicle;
        $images = $vehicle->images;
        $user = $order->user;
        $listing = Listing::where('id', '!=', $order->listing_id)->where('status', 'approved')->inRandomOrder()->paginate(4);
        $title = "Order";
        return view('owner.order', compact('order', 'vehicle', 'images', 'listings', 'user', 'title'));
    }
    public function getTransactions()
    {
        $user = auth()->user();
        $transactions = Transaction::all();
        $title = "Transactions";
        return view('owner.transactions', compact('user', 'transactions', 'title'));
    }

    public function approveOrder($id, Request $request)
    {

        $order = Order::where('id', $id)->with('user')->first();
        $me = auth()->user();

        // Validation
        if ($order->listing->user_id != $me->id) {
            return redirect()->back()->with('emsg', 'Permission denied.');
        }

        $order->update([
            'status' => 'approved',
            'handover' => 'reserve',
        ]);

        // Cancel other orders associated with the same listing
        Order::where('listing_id', $order->listing_id)
            ->where('id', '!=', $order->id)
            ->where('status', '!=', 'approved')
            ->update(['status' => 'cancel']);

        $noti = Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order',
            'seen' => 0,
            'parent_object_type' => Order::class,
            'parent_object_id' => $order->id,
            'trigger_user_id' => auth()->id(),
            'link' => route("driver.order.pay", $order->id),
            'body' => auth()->user()->getFullName() . ' has approved your order request. Pay now to process further',
        ]);

        $data = [
            'user' => $order->user,
            'owner' => $order->listing->user,
            'listing' => $order->listing,
            'route' => route('driver.order.pay', ['id' => $order->id])
        ];

        Mail::to($data['user']->email)->send(new AcceptMail($data, 'user'));

        //Send Mail to Admins
        $admins = DB::table('users')->where('role', 'admin')->get();

        // Loop through each admin and send email
        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new AcceptMail($data, 'admin'));
        }

        return redirect()->back()->with('msg', 'Order approved successfully.');
    }
    public function rejectOrder($id, Request $request)
    {
        $order = Order::findOrFail($id);
        $me = auth()->user();

        // Validation
        if ($order->listing->user_id != $me->id) {
            return redirect()->back()->with('emsg', 'Permission denied.');
        }

        DB::beginTransaction();
        $noti = Notification::create([
            'user_id' => $order->user_id,
            'type' => 'order',
            'seen' => 0,
            'parent_object_type' => Order::class,
            'parent_object_id' => $order->id,
            'trigger_user_id' => auth()->id(),
            'link' => null,
            'body' => auth()->user()->getFullName() . ' has rejected your order request.',
        ]);

        // rejecting
        $order->update([
            'status' => 'rejected',
        ]);

        $data = [
            'user' => $order->user,
            'listing' => $order->listing,
        ];

        Mail::to($data['user']->email)->send(new RejectMail($data));

        //Send Mail to Admins
        $admins = DB::table('users')->where('role', 'admin')->get();

        // Loop through each admin and send email
        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new RejectMail($data));
        }

        DB::commit();
        return redirect()->back()->with('msg', 'Order rejected successfully.');
    }
    public function exportOrders($duration = false)
    {
        $user = auth()->user();
        $query = $orders = Order::whereHas('listing', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        });
        switch ($duration) {
            case 'today':
                $orders = $query->whereDate('start_date', now()->format('Y-m-d'))->get();
                break;
            case 'tomorrow':
                $orders = $query->whereDate($key, now()->addDay()->format('Y-m-d'))->get();
                break;
            default:
                $orders = $query->get();
        }
        $csvFileName = 'orders.csv';
        $csvData = [];
        $csvData[] = ['User ID', 'Listing ID', 'Type', 'Timeframe', 'Start Date', 'End Date', 'Status'];

        foreach ($orders as $order) {
            $csvData[] = [$order->user_id, $order->listing_id, $order->type, $order->timeframe, $order->start_date, $order->end_date, $order->status];
        }

        $csvContent = implode(PHP_EOL, array_map(function ($row) {
            return implode(',', $row);
        }, $csvData));

        return response()->make($csvContent, 200, [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $csvFileName,
        ]);
    }
    public function handover($id, $status)
    {
        $order = Order::findOrFail($id);
        $me = auth()->user();

        // Validation
        if ($order->listing->user_id != $me->id) {
            return redirect()->back()->with('emsg', 'Permission denied.');
        }

        $order->handover = $status;
        if ($order->save()) {
            $data = [
                'user' => $order->user,
                'owner' => $order->listing->user,
                'listing' => $order->listing,
                'status' => $status,
            ];


            //Notifcation for owner
            $noti = Notification::create([
                'user_id' => $data['user']->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => $order->listing->user->getFullName() . ' has ' . $status,
            ]);
            // Send Mail To owner
            // Mail::to($data['user']->email)->send(new HandOverMail($data));


            //Send Mail to Admins
            $admins = DB::table('users')->where('role', 'admin')->get();

            // Loop through each admin and send email
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new HandOverMail($data));

                //Notifcation for Driver
                $noti = Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'order',
                    'seen' => 0,
                    'parent_object_type' => Order::class,
                    'parent_object_id' => $order->id,
                    'trigger_user_id' => auth()->id(),
                    'link' => null,
                    'body' => $order->listing->user->getFullName() . ' has ' . $status,
                ]);
            }
        }
        return redirect()->back()->with('msg', 'Car status updated.');
    }
}
