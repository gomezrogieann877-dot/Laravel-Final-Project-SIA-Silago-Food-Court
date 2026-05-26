<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FoodStall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of all food stall merchants.
     */
    public function merchantIndex()
    {
        $merchants = User::with('foodStall')
            ->where('role', 'merchant')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.merchants.index', compact('merchants'));
    }

    /**
     * Show the form for creating a new merchant.
     */
    public function merchantCreate()
    {
        // Get food stalls that do not currently have a merchant, or list all stalls
        $stalls = FoodStall::all();
        return view('admin.merchants.create', compact('stalls'));
    }

    /**
     * Store a newly created merchant in storage.
     */
    public function merchantStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:50',
            'food_stall_id' => 'required|exists:food_stalls,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'merchant',
            'phone' => $request->phone,
            'food_stall_id' => $request->food_stall_id,
        ]);

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant owner created and stall assigned successfully!');
    }

    /**
     * Show the form for editing the specified merchant.
     */
    public function merchantEdit($id)
    {
        $merchant = User::where('role', 'merchant')->findOrFail($id);
        $stalls = FoodStall::all();

        return view('admin.merchants.edit', compact('merchant', 'stalls'));
    }

    /**
     * Update the specified merchant in storage.
     */
    public function merchantUpdate(Request $request, $id)
    {
        $merchant = User::where('role', 'merchant')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($merchant->id),
            ],
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string|max:50',
            'food_stall_id' => 'required|exists:food_stalls,id',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'food_stall_id' => $request->food_stall_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $merchant->update($data);

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant owner credentials updated successfully!');
    }

    /**
     * Remove the specified merchant from storage.
     */
    public function merchantDestroy($id)
    {
        $merchant = User::where('role', 'merchant')->findOrFail($id);
        
        $merchant->delete();

        return redirect()->route('admin.merchants.index')->with('success', 'Merchant owner account deleted successfully.');
    }

    /**
     * Display a listing of all users.
     */
    public function userIndex(Request $request)
    {
        $search = $request->query('search');
        $role = $request->query('role');

        $query = User::with('foodStall');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    /**
     * Show the form for editing user profile and privileges.
     */
    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        $stalls = FoodStall::all();

        return view('admin.users.edit', compact('user', 'stalls'));
    }

    /**
     * Update the user profile in storage.
     */
    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,merchant,customer',
            'phone' => 'nullable|string|max:50',
            'table_number' => 'nullable|string|max:50',
            'food_stall_id' => 'required_if:role,merchant|nullable|exists:food_stalls,id',
        ]);

        // Prevent self-demotion or self-modification of keys that could lock out the current admin
        if (auth()->id() === $user->id && $request->role !== 'admin') {
            return back()->withErrors(['role' => 'You cannot change your own Administrator role to avoid locking yourself out!']);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'table_number' => $request->role === 'customer' ? $request->table_number : null,
            'food_stall_id' => $request->role === 'merchant' ? $request->food_stall_id : null,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', "User account {$user->name} successfully updated!");
    }

    /**
     * Remove the specified user.
     */
    public function userDestroy($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->withErrors(['general' => 'You cannot delete your own logged-in Admin account!']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User account permanently deleted.');
    }
}
