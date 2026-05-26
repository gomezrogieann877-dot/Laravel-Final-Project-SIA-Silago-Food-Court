<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\FoodStall;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class MerchantController extends Controller
{
    protected function getMerchantStall()
    {
        $user = Auth::user();
        if (!$user || !$user->isMerchant() || !$user->food_stall_id) {
            abort(403, 'Unauthorized. This console is restricted to registered Stall Masters.');
        }

        $stall = FoodStall::find($user->food_stall_id);
        if (!$stall) {
            abort(404, 'Your associated Food Stall was not found.');
        }

        return $stall;
    }

    public function dashboard()
    {
        $stall = $this->getMerchantStall();
        $stallId = $stall->id;

        // Total sales from completed orders for this food stall only
        $totalSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.food_stall_id', $stallId)
            ->where('orders.status', 'completed')
            ->sum(DB::raw('order_items.price * order_items.quantity'));

        // Active ticket queue (pending, preparing, ready)
        $activeOrdersCount = Order::whereIn('status', ['pending', 'preparing', 'ready'])
            ->whereHas('items.menuItem', function ($query) use ($stallId) {
                $query->where('food_stall_id', $stallId);
            })->count();

        // Total menu items published by this stall
        $menuItemsCount = MenuItem::where('food_stall_id', $stallId)->count();

        // Recent orders involving this food stall
        $recentOrders = Order::whereHas('items.menuItem', function ($query) use ($stallId) {
                $query->where('food_stall_id', $stallId);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Fetch top selling menu items of this stall
        $topSellers = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('menu_items.food_stall_id', $stallId)
            ->where('orders.status', 'completed')
            ->select('menu_items.name', DB::raw('SUM(order_items.quantity) as total_qty'), DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('menu_items.id', 'menu_items.name')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_sales' => $totalSales,
            'active_orders' => $activeOrdersCount,
            'menu_items_count' => $menuItemsCount,
        ];

        return view('merchant.dashboard', compact('stall', 'stats', 'recentOrders', 'topSellers'));
    }

    public function orders(Request $request)
    {
        $stall = $this->getMerchantStall();
        $stallId = $stall->id;
        $status = $request->query('status');

        $query = Order::whereHas('items.menuItem', function ($q) use ($stallId) {
            $q->where('food_stall_id', $stallId);
        })->with(['user', 'items.menuItem' => function ($q) use ($stallId) {
            $q->where('food_stall_id', $stallId);
        }, 'items.menuItem.category', 'items.menuItem.stall']);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('merchant.orders.index', compact('stall', 'orders', 'status'));
    }

    public function showOrder($id)
    {
        $stall = $this->getMerchantStall();
        $stallId = $stall->id;

        $order = Order::whereHas('items.menuItem', function ($q) use ($stallId) {
            $q->where('food_stall_id', $stallId);
        })->with(['user', 'items.menuItem.category', 'items.menuItem.stall'])->findOrFail($id);

        return view('merchant.orders.show', compact('stall', 'order', 'stallId'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $stall = $this->getMerchantStall();
        $stallId = $stall->id;

        $order = Order::whereHas('items.menuItem', function ($q) use ($stallId) {
            $q->where('food_stall_id', $stallId);
        })->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed'
        ]);

        $updateData = ['status' => $request->status];

        if ($request->status === 'completed') {
            $updateData['payment_status'] = 'paid';
        }

        if ($request->payment_status) {
            $updateData['payment_status'] = $request->payment_status;
        }

        $order->update($updateData);

        return back()->with('success', "Order #{$order->order_number} status updated to " . strtoupper($request->status) . ".");
    }

    public function menuItems()
    {
        $stall = $this->getMerchantStall();
        $menuItems = MenuItem::where('food_stall_id', $stall->id)->with('category')->get();

        return view('merchant.menu-items.index', compact('stall', 'menuItems'));
    }

    public function createMenuItem()
    {
        $stall = $this->getMerchantStall();
        $categories = Category::all();

        return view('merchant.menu-items.create', compact('stall', 'categories'));
    }

    public function storeMenuItem(Request $request)
    {
        $stall = $this->getMerchantStall();

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imagePath = 'data:image/svg+xml;utf8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20800%20600%22%20width%3D%22100%25%22%20height%3D%22100%25%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23eff6ff%22%2F%3E%3Ccircle%20cx%3D%22400%22%20cy%3D%22300%22%20r%3D%22120%22%20fill%3D%22%23dbeafe%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2246%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20font-family%3D%22system-ui%2C%20sans-serif%22%20font-size%3D%2228%22%20font-weight%3D%22800%22%20fill%3D%22%231d4ed8%22%3E%F0%9F%8D%94%20Delicious%20Food%20Specialty%3C%2Ftext%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2254%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20font-family%3D%22system-ui%2C%20sans-serif%22%20font-size%3D%2216%22%20font-style%3D%22italic%22%20fill%3D%22%231e40af%22%3EFreshly%20Prepared%20For%20You%3C%2Ftext%3E%3C%2Fsvg%3E';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $imagePath = "data:{$mimeType};base64,{$base64}";
        }

        MenuItem::create([
            'food_stall_id' => $stall->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image_path' => $imagePath,
            'is_available' => true,
        ]);

        return redirect()->route('merchant.menu-items.index')->with('success', 'Culinary specialty published to your stall menu!');
    }

    public function editMenuItem($id)
    {
        $stall = $this->getMerchantStall();
        $item = MenuItem::where('food_stall_id', $stall->id)->findOrFail($id);
        $categories = Category::all();

        return view('merchant.menu-items.edit', compact('stall', 'item', 'categories'));
    }

    public function updateMenuItem(Request $request, $id)
    {
        $stall = $this->getMerchantStall();
        $item = MenuItem::where('food_stall_id', $stall->id)->findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_available' => 'required|boolean',
        ]);

        $data = $request->only(['category_id', 'name', 'description', 'price', 'is_available']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['image_path'] = "data:{$mimeType};base64,{$base64}";
        }

        $item->update($data);

        return redirect()->route('merchant.menu-items.index')->with('success', 'Specialty recipe options updated!');
    }

    public function destroyMenuItem($id)
    {
        $stall = $this->getMerchantStall();
        $item = MenuItem::where('food_stall_id', $stall->id)->findOrFail($id);

        $item->delete();

        return redirect()->route('merchant.menu-items.index')->with('success', 'Specialty removed from your stall catalog.');
    }
}
