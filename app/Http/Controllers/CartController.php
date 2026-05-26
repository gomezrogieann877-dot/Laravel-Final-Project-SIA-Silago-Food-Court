<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart()->with(['items.menuItem.stall', 'items.menuItem.category'])->firstOrCreate([
            'user_id' => Auth::id()
        ]);

        return view('customer.cart', compact('cart'));
    }

    public function add(Request $request, $itemId)
    {
        $menuItem = MenuItem::findOrFail($itemId);
        
        if (!$menuItem->is_available) {
            return back()->with('error', 'Sorry, this item is sold out!');
        }

        $cart = Auth::user()->cart()->firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('menu_item_id', $itemId)
                            ->first();

        if ($cartItem) {
            $cartItem->quantity += $request->input('quantity', 1);
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'menu_item_id' => $itemId,
                'quantity' => $request->input('quantity', 1),
                'special_instructions' => $request->input('special_instructions'),
            ]);
        }

        return back()->with('success', "{$menuItem->name} added to your cart!");
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::findOrFail($itemId);
        
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);

        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
