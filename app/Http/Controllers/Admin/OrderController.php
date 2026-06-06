<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Middleware\User;
use App\Mail\HandOverMail;
use App\Mail\RentalPaymentCompletedMail;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    function getReservations(Request $request)
    {
        $user = auth()->user();
        $orders = Order::query();

        $orders = $orders->with('listing', 'user', 'listing.user');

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

        return view('admin.reservations', get_defined_vars());
    }

    public function orderPayment($id, $status)
    {
        $order = Order::where('id', $id)->with('listing')->first();

        if ($order->payment_status == 'completed') {
            return redirect()->back()->with('msg', 'Invalid redirection');
        }


        DB::beginTransaction();

        if($order){
            $order->payment_status = $status;
            $order->save();
        }


        if ($status == 'completed') {


            $noti = Notification::create([
                'user_id' => $order->user->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => route('driver.order.index'),
                'body' => 'Your payment for the order of the (' . $order->listing->getFullName() . ') has been approved by the admin, please contact with the owner to take the car',
            ]);

            $data = [
                'user' => $order->user,
                'owner' => $order->listing->user,
                'listing' => $order->listing,
            ];

            // Send Mail To owner
            // Mail::to($data['owner']->email)->send(new RentalPaymentCompletedMail($data));

            // Send Mail To Driver
            Mail::to($data['user']->email)->send(new RentalPaymentCompletedMail($data));

            $transactions = Transaction::where('status', 'completed')->get();

            $total_revenue = 0;

            foreach ($transactions as $transaction) {
                $amount = $transaction->amount;
                $admin_percentage = $transaction->admin_per;
                $admin_commission = $amount * ($admin_percentage / 100);
                $total_revenue += $admin_commission;
            }

            // Fetch existing balance or set it to 0 if it doesn't exist
            $existing_balance = Auth::user()->balance ?? 0;

            // Add the total revenue to the existing balance
            $existing_balance += $total_revenue;
            // return $existing_balance;

            // Use the DB facade to update the balance
            $user = Auth::user();

            // Update the balance
            $user->balance = $existing_balance;
            $user->save();


            $trans = Transaction::where('order_id', $id)->first();
            if ($trans) {
                $trans->update(['status' => $status]);
            }
        } else {
            $noti = Notification::create([
                'user_id' => $order->user_id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => route("driver.order.pay", $order->id),
                'body' => 'Admin has rejected the payment for the rental request on (' . $order->listing->getFullName() . '). Please resubmit the payment for the approval.',
            ]);

            $data = [
                'user' => $order->user,
                'owner' => $order->listing->user,
                'listing' => $order->listing,
            ];

            // Send Mail To owner
            Mail::to($data['owner']->email)->send(new RentalPaymentCompletedMail($data));

            $order = Order::where('id', $id)->with('listing')->first();
            if($order){
                $order->payment_status = 'pending';
                $order->save();
            }
        }

        DB::commit();

        return redirect()->back()->with('msg', 'Payment Updated successfully');
    }

    public function handover($id, $status)
    {
        $order = Order::findOrFail($id);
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
                'user_id' => $data['owner']->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => 'Admin has ' . $status,
            ]);

            // Send Mail To owner
            Mail::to($data['owner']->email)->send(new HandOverMail($data));


            //Notifcation for Driver
            $noti = Notification::create([
                'user_id' => $data['user']->id,
                'type' => 'order',
                'seen' => 0,
                'parent_object_type' => Order::class,
                'parent_object_id' => $order->id,
                'trigger_user_id' => auth()->id(),
                'link' => null,
                'body' => 'Admin has ' . $status,
            ]);
            //Send Mail to Driver
            Mail::to($data['user']->email)->send(new HandOverMail($data));
        }
        return redirect()->back()->with('msg', 'Car status updated.');
    }

    public function makeModel(Request $request)
    {
        $car_brands = CarBrand::get();
        $qry = CarModel::query();

        if ($request->isMethod('post')) {

            $qry->when($request->brand_id, function ($query, $brand_id) {
                return $query->where('brand_id', $brand_id);
            });
        }

        $car_models = $qry->get();

        return view('admin.make', compact('car_brands', 'car_models'));
    }

    public function storeCarBrand(Request $request)
    {
        $car_brands = new CarBrand();
        $car_brands->name = $request->name;
        $car_brands->save();
        return back()->with('msg', 'Car brand save successfully');
    }

    public function updateCarBrand(Request $request)
    {
        $update_car_brand = CarBrand::find($request->id);
        $update_car_brand->name = $request->name;
        $update_car_brand->update(); // Corrected method name
        return back()->with('msg', 'Car brand updated successfully');
    }

    public function updateCarModel(Request $request)
    {
        $update_car_brand = CarModel::find($request->id);
        $update_car_brand->name = $request->name;
        $update_car_brand->update(); // Corrected method name
        return back()->with('msg', 'Car Model updated successfully');
    }


    public function storeCarModel(Request $request)
    {
        $car_model = new CarModel();
        $car_model->brand_id = $request->brand_id;
        $car_model->name = $request->name;
        $car_model->save();
        return back()->with('msg', 'Car Model save successfully');
    }

    public function makeBrandDelete(Request $request)
    {
        $brnad = CarBrand::find($request->id);

        if ($brnad) {
            $brnad->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }

    public function makeModelDelete(Request $request)
    {
        $car_model = CarModel::find($request->id);

        if ($car_model) {
            $car_model->delete();
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}
