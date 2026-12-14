<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class MerchantController extends Controller
{
    public function dashboard()
    {
        $merchant = Auth::user()->merchant;

        $todayOrders = OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today());
            })
            ->count();

        $todayRevenue = OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today())
                    ->where('payment_status', 'paid');
            })
            ->sum('subtotal');

        $recentOrders = OrderItem::where('merchant_id', $merchant->id)
            ->with(['order', 'menuItem'])
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today());
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('merchant.dashboard', compact('merchant', 'todayOrders', 'todayRevenue', 'recentOrders'));
    }

    public function orders()
    {
        $merchant = Auth::user()->merchant;

        $orders = OrderItem::where('merchant_id', $merchant->id)
            ->with(['order', 'menuItem'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('merchant.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $orderItemId)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,processing,completed',
        ]);

        $orderItem = OrderItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($orderItemId);

        $orderItem->update(['status' => $validated['status']]);

        return back()->with('success', 'Order status updated successfully!');
    }

    public function menuIndex()
    {
        $merchant = Auth::user()->merchant;
        $menuItems = MenuItem::where('merchant_id', $merchant->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('merchant.menu.index', compact('menuItems'));
    }

    public function menuCreate()
    {
        return view('merchant.menu.create');
    }

    public function menuStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ]);

        $validated['merchant_id'] = Auth::user()->merchant_id;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menu-items', 'public');
        }

        MenuItem::create($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item created successfully!');
    }

    public function menuEdit($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        return view('merchant.menu.edit', compact('menuItem'));
    }

    public function menuUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ]);

        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        if ($request->hasFile('image')) {
            if ($menuItem->image) {
                Storage::disk('public')->delete($menuItem->image);
            }
            $validated['image'] = $request->file('image')->store('menu-items', 'public');
        }

        $menuItem->update($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function menuDestroy($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        if ($menuItem->image) {
            Storage::disk('public')->delete($menuItem->image);
        }

        $menuItem->delete();

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item deleted successfully!');
    }

    public function account()
    {
        $merchant = Auth::user()->merchant;

        return view('merchant.account', compact('merchant'));
    }

    public function updateAccount(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'merchant_name' => 'required|string|max:255',
            'merchant_description' => 'nullable|string',
            'merchant_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_position' => ['nullable', 'regex:/^\d{1,3}% \d{1,3}%$/'],
            'logo_zoom' => ['nullable', 'integer', 'between:100,300'],
            'logo_offset' => ['nullable', 'regex:/^-?\d{1,3}% -?\d{1,3}%$/'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $merchantData = [
            'name' => $validated['merchant_name'],
            'description' => $validated['merchant_description'],
        ];

        if (! empty($validated['logo_position'])) {
            $merchantData['logo_position'] = $validated['logo_position'];
        }

        if (! empty($validated['logo_zoom'])) {
            $merchantData['logo_zoom'] = $validated['logo_zoom'];
        }

        if (! empty($validated['logo_offset'])) {
            $merchantData['logo_offset'] = $validated['logo_offset'];
        }

        if ($request->hasFile('merchant_logo')) {
            if ($merchant->logo) {
                Storage::disk('public')->delete($merchant->logo);
            }
            $merchantData['logo'] = $request->file('merchant_logo')->store('merchant-logos', 'public');
        }

        $merchant->update($merchantData);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('password_success', 'Your password has been changed successfully.');
    }
}
