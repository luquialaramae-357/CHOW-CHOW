<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\ActivityLog;



class AdminController extends Controller
{
    public function index(Request $request)
    {

        if (!$request->session()->has('adm_id')) {
            return redirect()->route('admin.login');
        }


        $categoriesCount = DB::table('categories')->count();
        $dishesCount     = DB::table('dishes')->count();
        $usersCount      = DB::table('users')->count();
        $ordersCount     = DB::table('users_orders')->count();

        // Order stat
        $processingOrders = DB::table('users_orders')->where('status', 'in process')->count();
        $deliveredOrders  = DB::table('users_orders')->where('status', 'closed')->count();
        $cancelledOrders  = DB::table('users_orders')->where('status', 'rejected')->count();

        // Earnings
        $totalEarnings = DB::table('users_orders as o')
    ->join('order_items as i', 'o.o_id', '=', 'i.order_id')
    ->where('o.status', 'closed')
    ->sum(DB::raw('i.price * i.quantity'));

        return view('admin.dashboard', compact(
            'categoriesCount',
            'dishesCount',
            'usersCount',
            'ordersCount',
            'processingOrders',
            'deliveredOrders',
            'cancelledOrders',
            'totalEarnings'
        ));
    }

    public function orders()
{

    $orders = Order::with('user', 'items.dish')->orderBy('created_at', 'desc')->get();
    return view('admin.orders.index', compact('orders'));
}

    public function updateOrderStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|string',
    ]);

    $order = Order::findOrFail($id);
    $oldStatus = $order->status; // save the old status

    $order->status = $request->status;
    $order->save();

    // Get admin details from session
    $adminId = $request->session()->get('adm_id');
    $adminName = $request->session()->get('adm_name');

    // Log the activity
    ActivityLog::create([
        'user_type' => 'admin',
        'user_id' => $adminId,
        'username' => $adminName,
        'ip_address' => $request->ip(),
        'action' => 'Updated Order Status',
        'description' => "Admin changed order #{$order->o_id} status from '{$oldStatus}' to '{$order->status}'.",
    ]);

    return back()->with('success', 'Order status updated successfully!');
}


}
