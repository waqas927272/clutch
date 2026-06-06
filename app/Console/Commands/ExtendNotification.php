<?php

namespace App\Console\Commands;

use App\Mail\DriverExpiryMail;
use App\Mail\ExpiryMail;
use App\Mail\OwnerExpiryMail;
use App\Models\Order;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ExtendNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'extend:notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orders = Order::where('status', 'approved')->where('payment_status', 'completed')
            ->where('extend_order_id', null)->where('end_date', '!=', null)
            ->whereDate('end_date', '=', now())
            ->with('listing')->get();

        foreach ($orders as $order) {

            //Notification for user
            $noti = Notification::create([
                'user_id' => $order->user_id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => $order->listing->user_id,
                'link' => route('driver.order.index'),
                'body' => 'Your order for the car ' . $order->listing->getFullName() . ' assigned by ' . $order->listing->user->getFullName() . ' has been expired. Please extend your order and pay or handover the car to the owner',

            ]);

            //Notification for Owner
            $noti = Notification::create([
                'user_id' => $order->listing->user_id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => $order->user_id,
                'link' => route('driver.order.index'),
                'body' => 'Your car ' . $order->listing->getFullName() . ' is late than its order, please contact with the driver to get your car back in listing.',

            ]);

            $admin = User::where('role', 'admin')->first();

            //Notification for Admin
            $noti = Notification::create([
                'user_id' => $admin->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => $order->listing->user_id,
                'link' => route('driver.order.index'),
                'body' => 'The car ' . $order->listing->getFullName() . ' belongs to ' . $order->listing->user->getFullName() . ' taken by the ' . $order->user->getFullName() . ' is late. please contact with the driver.',

            ]);

            // Send notification to driver
            Mail::to($order->user->email)->send(new DriverExpiryMail($order));

            // Send notification to owner
            Mail::to($order->listing->user->email)->send(new OwnerExpiryMail($order));

            // Send notification to admin
            $adminEmails = User::where('role', 'admin')->pluck('email')->toArray();
            foreach ($adminEmails as $adminEmail) {
                Mail::to($adminEmail)->send(new ExpiryMail($order));
            }
        }
    }
}
