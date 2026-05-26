<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\FoodStall;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuItemController extends Controller
{
    // List all menu items
    public function index(Request $request)
    {
        $selectedStall = $request->query('food_stall_id');

        $query = MenuItem::with(['stall', 'category']);

        if ($selectedStall) {
            $query->where('food_stall_id', $selectedStall);
        }

        $menuItems = $query->orderBy('name', 'asc')->get();
        $stalls = FoodStall::orderBy('name', 'asc')->get();

        return view('admin.menu-items.index', compact('menuItems', 'stalls', 'selectedStall'));
    }

    // Show create form
    public function create()
    {
        $stalls = FoodStall::all();
        $categories = Category::all();
        return view('admin.menu-items.create', compact('stalls', 'categories'));
    }

    // Store new menu specialty
    public function store(Request $request)
    {
        $request->validate([
            'food_stall_id' => 'required|exists:food_stalls,id',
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
            'food_stall_id' => $request->food_stall_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image_path' => $imagePath,
            'is_available' => true,
        ]);

        return redirect()->route('admin.menu-items.index')->with('success', 'Culinary specialty published successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $item = MenuItem::findOrFail($id);
        $stalls = FoodStall::all();
        $categories = Category::all();
        return view('admin.menu-items.edit', compact('item', 'stalls', 'categories'));
    }

    // Update menu specialty
    public function update(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $request->validate([
            'food_stall_id' => 'required|exists:food_stalls,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'is_available' => 'required|boolean',
        ]);

        $data = $request->only(['food_stall_id', 'category_id', 'name', 'description', 'price', 'is_available']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['image_path'] = "data:{$mimeType};base64,{$base64}";
        }

        $item->update($data);

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item specifications updated!');
    }

    // Delete specialty
    public function destroy($id)
    {
        $item = MenuItem::findOrFail($id);

        if ($item->image_path && $item->image_path !== 'menu/default.jpg') {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('admin.menu-items.index')->with('success', 'Specialty removed from catalog.');
    }
}
