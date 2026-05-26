<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodStall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodStallController extends Controller
{
    // Admin list stalls
    public function index()
    {
        $stalls = FoodStall::all();
        return view('admin.stalls.index', compact('stalls'));
    }

    // Customer browse stalls
    public function customerIndex()
    {
        $stalls = FoodStall::active()->get();
        return view('customer.stalls', compact('stalls'));
    }

    // Customer view menu of specific stall
    public function customerMenu($id)
    {
        $stall = FoodStall::active()->findOrFail($id);
        $menuItems = $stall->menuItems()->where('is_available', true)->get();
        return view('customer.menu', compact('stall', 'menuItems'));
    }

    // Show create form
    public function create()
    {
        return view('admin.stalls.create');
    }

    // Store new stall
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $imagePath = 'data:image/svg+xml;utf8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20800%20600%22%20width%3D%22100%25%22%20height%3D%22100%25%22%3E%3Crect%20width%3D%22100%25%22%20height%3D%22100%25%22%20fill%3D%22%23fff5ea%22%2F%3E%3Ccircle%20cx%3D%22400%22%20cy%3D%22300%22%20r%3D%22120%22%20fill%3D%22%23ffedd5%22%2F%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2246%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20font-family%3D%22system-ui%2C%20sans-serif%22%20font-size%3D%2228%22%20font-weight%3D%22800%22%20fill%3D%22%23ea580c%22%3E%F0%9F%8D%BD%EF%B8%8F%20Silago%20Food%20Court%3C%2Ftext%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2254%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20font-family%3D%22system-ui%2C%20sans-serif%22%20font-size%3D%2216%22%20font-style%3D%22italic%22%20fill%3D%22%23c2410c%22%3EActive%20Merchant%20Stall%3C%2Ftext%3E%3C%2Fsvg%3E';
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $imagePath = "data:{$mimeType};base64,{$base64}";
        }

        FoodStall::create([
            'name' => $request->name,
            'owner' => $request->owner,
            'tagline' => $request->tagline,
            'image_path' => $imagePath,
            'status' => 'active',
        ]);

        return redirect()->route('admin.stalls.index')->with('success', 'Food Stall registered successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $stall = FoodStall::findOrFail($id);
        return view('admin.stalls.edit', compact('stall'));
    }

    // Update stall
    public function update(Request $request, $id)
    {
        $stall = FoodStall::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->only(['name', 'owner', 'tagline', 'status']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $mimeType = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['image_path'] = "data:{$mimeType};base64,{$base64}";
        }

        $stall->update($data);

        return redirect()->route('admin.stalls.index')->with('success', 'Food Stall details updated successfully!');
    }

    // Delete stall
    public function destroy($id)
    {
        $stall = FoodStall::findOrFail($id);
        
        if ($stall->image_path && $stall->image_path !== 'stalls/default.jpg') {
            Storage::disk('public')->delete($stall->image_path);
        }

        $stall->delete();

        return redirect()->route('admin.stalls.index')->with('success', 'Food Stall deleted permanently.');
    }
}
