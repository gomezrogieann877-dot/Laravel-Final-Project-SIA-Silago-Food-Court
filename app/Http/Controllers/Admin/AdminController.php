<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\FoodStall;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_sales' => Order::where('status', 'completed')->sum('total_amount'),
            'active_orders' => Order::whereIn('status', ['pending', 'preparing', 'ready'])->count(),
            'total_stalls' => FoodStall::count(),
            'total_users' => User::where('role', 'customer')->count(),
        ];

        $salesByStall = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('food_stalls', 'menu_items.food_stall_id', '=', 'food_stalls.id')
            ->where('orders.status', 'completed')
            ->select('food_stalls.name', DB::raw('SUM(order_items.price * order_items.quantity) as total_sales'))
            ->groupBy('food_stalls.name')
            ->get();

        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'salesByStall', 'recentOrders'));
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');
        
        $query = Order::with(['user', 'items.menuItem.category', 'items.menuItem.stall']);
        
        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.orders', compact('orders', 'status'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed'
        ]);

        $order = Order::findOrFail($id);
        
        $updateData = ['status' => $request->status];
        
        if ($request->status === 'completed') {
            $updateData['payment_status'] = 'paid';
        }

        if ($request->payment_status) {
            $updateData['payment_status'] = $request->payment_status;
        }

        $order->update($updateData);

        return back()->with('success', "Order #{$order->order_number} updated successfully!");
    }
}
