<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\CartItem;
use App\Helpers\LogHelper;


class CheckoutController extends Controller
{

public function show()
{
    $user = auth('customer')->user();

    if (!$user) {
        return redirect()->route('customer.login.show')->with('error', 'Please login to checkout.');
    }

    // Get cart items from DB
    $cartItems = CartItem::with('dish')
        ->where('u_id', $user->u_id)
        ->get();

    $total = $cartItems->sum(fn($item) => $item->quantity * $item->dish->price);

    return view('customer.orders.checkout', [
        'cart' => $cartItems,
        'total' => $total
    ]);
}


    // Place an order

   public function placeOrder(Request $request)
{
    $user = auth('customer')->user();
    if (!$user) {
        return redirect()->route('customer.login.show')->with('error', 'Please login to complete checkout.');
    }

    // Fetch cart items from DB
    $cartItems = CartItem::with('dish')->where('u_id', $user->u_id)->get();

    if ($cartItems->isEmpty()) {
        return redirect()->back()->with('error', 'Your cart is empty.');
    }

    // Validate input
    $request->validate([
        'delivery_address' => 'required|string|max:255',
        'contact_number' => 'required|string|max:20',
        'payment_method' => 'required|string|in:cash_on_delivery,online_payment',
    ]);

    // Create order
    $order = Order::create([
        'u_id' => $user->u_id,
        'order_code' => 'ORD' . time(),
        'total_amount' => $cartItems->sum(fn($item) => $item->quantity * $item->dish->price),
        'payment_method' => $request->payment_method,
        'payment_status' => $request->payment_method === 'online_payment' ? 'paid' : 'pending',
        'delivery_address' => $request->delivery_address,
        'contact_number' => $request->contact_number,
        'notes' => $request->notes,
        'status' => 'pending',
    ]);
    

    // Create order items
    foreach ($cartItems as $item) {
        OrderItem::create([
            'order_id' => $order->o_id,
            'd_id' => $item->d_id,
            'quantity' => $item->quantity,
            'price' => $item->dish->price,
        ]);
    }

    $itemsDesc = $cartItems->map(fn($item) => $item->quantity.'x '.$item->dish->title.' @ ₱'.number_format($item->dish->price, 2))->implode('; ');

$description = "Order #{$order->order_code} placed by {$user->f_name} {$user->l_name}. ";
$description .= "Delivery Address: {$order->delivery_address}; ";
$description .= "Contact: {$order->contact_number}; ";
$description .= "Payment: ".($order->payment_method === 'online_payment' ? 'Online Payment' : 'COD')."; ";
$description .= "Items: {$itemsDesc}; Total: ₱".number_format($order->total_amount,2);

// Add log
LogHelper::add('Order Placed', $description);

    // Clear cart items from DB
    CartItem::where('u_id', $user->u_id)->delete();

    return redirect()->route('customer.home.profile')->with('success', 'Order placed successfully');

    
}


}
