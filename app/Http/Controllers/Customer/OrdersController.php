<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogHelper;

class OrdersController extends Controller
{
    // Show all orders for the logged-in customer
    public function index()
    {
        $orders = Order::where('u_id', Auth::guard('customer')->id())->get();
        return view('customer.orders.index', compact('orders'));
    }

    // Show single order details
    public function show($id)
    {
        $order = Order::where('u_id', Auth::guard('customer')->id())
              ->where('o_id', $id)
              ->firstOrFail();

        return view('customer.orders.show', compact('order'));
    }

    public function profile()
{
    $user = auth('customer')->user();

    if (!$user) {
        // Redirect to login if not authenticated
        return redirect()->route('customer.login.show')->with('error', 'Please login first.');
    }

    $orders = $user->orders()->with('items')->get();

    return view('customer.home.profile', compact('user', 'orders'));
}

public function myAccount()
{
    $user = auth()->user();

    $orders = Order::with('items.dish')
                   ->where('u_id', $user->u_id)
                   ->get();

    return view('customer.myaccount', compact('user', 'orders'));
}

public function details($id)
{
    $order = Order::with('items.dish')->findOrFail($id);

    return response()->json([
        'o_id' => $order->o_id,
        'order_code' => $order->order_code,
        'date' => $order->created_at->format('M d, Y h:i A'),
        'total' => $order->total_amount,
        'payment_method' => $order->payment_method === 'online_payment' ? 'Online Payment' : 'COD',
        'items' => $order->items->map(fn($i) => [
            'name' => $i->dish->title,
            'img' => asset('uploads/dishes/'.$i->dish->img),
            'quantity' => $i->quantity,
            'price' => $i->price,
        ]),
    ]);
}

public function cancel($id)
{
    $order = Order::where('o_id', $id)
                  ->where('u_id', auth('customer')->id())
                  ->first();

    if (!$order) {
        return response()->json(['error' => 'Order not found.'], 404);
    }

    // Prevent cancelling if order is already delivered or cancelled
    if (in_array($order->status, ['closed', 'rejected'])) {
        return response()->json(['error' => 'This order cannot be cancelled.'], 400);
    }

    $order->status = 'rejected';
    $order->save();

    
$itemsDesc = $order->items->map(fn($i) => $i->quantity.'x '.$i->dish->title.' ₱'.number_format($i->price,2))->implode('; ');

$description = "Order #{$order->order_code} cancelled by {$order->user->f_name} {$order->user->l_name}. ";
$description .= "Delivery Address: {$order->delivery_address}; ";
$description .= "Contact: {$order->contact_number}; ";
$description .= "Payment: ".($order->payment_method === 'online_payment' ? 'Online Payment' : 'COD')."; ";
$description .= "Items: {$itemsDesc}; Total: ₱".number_format($order->total_amount,2);

LogHelper::add('Order Cancelled', $description);

    return response()->json(['success' => true, 'message' => 'Order cancelled successfully.']);
}



}
