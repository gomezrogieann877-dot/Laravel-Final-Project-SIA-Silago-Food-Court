<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with(['items.menuItem.stall', 'items.menuItem.category'])->orderBy('created_at', 'desc')->get();
        return view('customer.orders', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:dine-in,takeout,pickup',
            'table_number' => 'required_if:order_type,dine-in|nullable|string|max:10',
            'payment_method' => 'required|in:cash,e-wallet,card',
        ]);

        $cart = Auth::user()->cart()->with('items.menuItem')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('customer.stalls')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();
        try {
            $totalAmount = $cart->items->sum(function ($item) {
                return $item->menuItem->price * $item->quantity;
            });

            $orderNumber = 'SFC-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'order_type' => $request->order_type,
                'table_number' => $request->order_type === 'dine-in' ? $request->table_number : null,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cash' ? 'pending' : 'paid'
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $cartItem->menu_item_id,
                    'name' => $cartItem->menuItem->name,
                    'price' => $cartItem->menuItem->price,
                    'quantity' => $cartItem->quantity,
                    'special_instructions' => $cartItem->special_instructions
                ]);
            }

            $cart->items()->delete();

            DB::commit();

            return redirect()->route('customer.orders.show', $order->id)
                             ->with('success', 'Order placed successfully! Our chefs are on it.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Transaction failed! Error: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order = Order::with(['items.menuItem.stall', 'items.menuItem.category'])->findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.order-tracker', compact('order'));
    }

    public function dashboard()
    {
        $userId = Auth::id();
        $user = Auth::user();

        // Order counts & status reports
        $totalOrdersCount = Order::where('user_id', $userId)->count();
        $activeOrders = Order::where('user_id', $userId)
            ->whereIn('status', ['pending', 'preparing', 'ready'])
            ->with(['items.menuItem.stall'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $completedOrdersCount = Order::where('user_id', $userId)->where('status', 'completed')->count();
        
        $totalSpent = Order::where('user_id', $userId)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Favorite/frequently ordered items
        $favoriteItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->join('food_stalls', 'menu_items.food_stall_id', '=', 'food_stalls.id')
            ->leftJoin('categories', 'menu_items.category_id', '=', 'categories.id')
            ->where('orders.user_id', $userId)
            ->select(
                'menu_items.id as menu_item_id',
                'order_items.name',
                'menu_items.image_path',
                'food_stalls.name as stall_name',
                'food_stalls.id as stall_id',
                'categories.name as category_name',
                'order_items.price',
                DB::raw('COUNT(order_items.id) as order_count')
            )
            ->groupBy(
                'menu_items.id', 
                'order_items.name', 
                'menu_items.image_path', 
                'food_stalls.name', 
                'food_stalls.id', 
                'categories.name', 
                'order_items.price'
            )
            ->orderByDesc('order_count')
            ->limit(4)
            ->get();

        // Stall recommendations
        $featuredStalls = \App\Models\FoodStall::active()->limit(3)->get();

        // Recent chronological orders
        $recentOrders = Order::where('user_id', $userId)
            ->with(['items.menuItem.stall'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact(
            'totalOrdersCount',
            'activeOrders',
            'completedOrdersCount',
            'totalSpent',
            'favoriteItems',
            'featuredStalls',
            'recentOrders',
            'user'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'table_number' => 'nullable|string|max:10',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->table_number = $request->table_number;
        $user->save();

        return redirect()->route('customer.dashboard')->with('success', 'Your contact profile settings has been successfully updated.');
    }
}
