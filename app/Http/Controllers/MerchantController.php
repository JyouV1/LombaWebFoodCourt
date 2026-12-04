<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function dashboard()
    {
        $merchant = Auth::user()->merchant;
        
        $todayOrders = OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', function($query) {
                $query->whereDate('created_at', today());
            })
            ->distinct('order_id')
            ->count('order_id');

        $todayRevenue = OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', function($query) {
                $query->whereDate('created_at', today())
                      ->where('payment_status', 'paid');
            })
            ->sum('subtotal');

        $recentOrders = OrderItem::where('merchant_id', $merchant->id)
            ->with(['order', 'menuItem'])
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->groupBy('order_id');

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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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
}
