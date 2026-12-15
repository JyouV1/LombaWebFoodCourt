<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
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
            ->distinct('order_id')
            ->count('order_id');

        $todayRevenue = OrderItem::where('merchant_id', $merchant->id)
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today())
                    ->where('payment_status', 'paid');
            })
            ->sum('subtotal');

        $recentOrders = Order::whereHas('orderItems', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->with(['orderItems' => fn ($query) => $query->where('merchant_id', $merchant->id)->orderBy('id')])
            ->whereDate('created_at', today())
            ->where('order_status', '!=', 'cancelled')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $activeOrders = OrderItem::where('merchant_id', $merchant->id)
            ->whereIn('status', ['pending', 'accepted', 'processing'])
            ->whereHas('order', function ($query) {
                $query->whereDate('created_at', today())
                    ->where('order_status', '!=', 'cancelled');
            })
            ->distinct('order_id')
            ->count('order_id');

        return view('merchant.dashboard', compact('merchant', 'todayOrders', 'todayRevenue', 'recentOrders', 'activeOrders'));
    }

    public function orders(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $status = $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->whereHas('orderItems', fn ($query) => $query->where('merchant_id', $merchant->id))
            ->with(['orderItems' => fn ($query) => $query->where('merchant_id', $merchant->id)->orderBy('id')])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhere('table_number', 'like', '%'.$search.'%');
                });
            })
            ->when($status === 'cancelled', fn ($query) => $query->where('order_status', 'cancelled'))
            ->when($status === 'pending', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', 'pending')))
            ->when($status === 'preparing', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->whereIn('status', ['accepted', 'processing'])))
            ->when($status === 'completed', fn ($query) => $query->where('order_status', '!=', 'cancelled')
                ->whereHas('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', 'completed'))
                ->whereDoesntHave('orderItems', fn ($itemQuery) => $itemQuery->where('merchant_id', $merchant->id)->where('status', '!=', 'completed')))
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('merchant.orders', compact('orders', 'status', 'search'));
    }

    public function updateOrderStatus(Request $request, $orderItemId)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,accepted,processing,completed',
        ]);

        $orderItem = OrderItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($orderItemId);

        $orderItem->update(['status' => $validated['status']]);
        $orderItem->order->syncOrderStatus();

        return back()->with('success', 'Order status updated successfully!');
    }

    public function updateOrderBulkStatus(Request $request, $orderId)
    {
        $validated = $request->validate([
            'status' => 'required|in:accepted,processing,completed',
        ]);

        $query = OrderItem::where('merchant_id', Auth::user()->merchant_id)
            ->where('order_id', $orderId)
            ->whereHas('order', fn ($orderQuery) => $orderQuery->where('order_status', '!=', 'cancelled'));

        match ($validated['status']) {
            'accepted' => $query->where('status', 'pending'),
            'processing' => $query->where('status', 'accepted'),
            'completed' => $query->where('status', 'processing'),
        };

        $query->update(['status' => $validated['status']]);

        // Sync order status after bulk update
        $order = Order::find($orderId);
        if ($order) {
            $order->syncOrderStatus();
        }

        return back()->with('success', 'Order status updated successfully!');
    }

    public function toggleStatus(Request $request)
    {
        $merchant = Auth::user()->merchant;

        $validated = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $merchant->update(['is_active' => $validated['is_active']]);

        return back()->with('success', $merchant->is_active ? 'Foodstall is now open.' : 'Foodstall is now closed.');
    }

    public function menuIndex(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', '');

        $menuItems = MenuItem::where('merchant_id', $merchant->id)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = ['makanan', 'minuman', 'snack', 'dessert'];

        return view('merchant.menu.index', compact('menuItems', 'categories', 'search', 'category'));
    }

    public function menuCreate()
    {
        return redirect()->route('merchant.menu.index', ['create' => 1]);
    }

    public function menuStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->route('merchant.menu.index', ['create' => 1])
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $validated['merchant_id'] = Auth::user()->merchant_id;

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload($request, $validated, 'image', 'image_original', 'menu-items');

        MenuItem::create($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item created successfully!');
    }

    public function menuEdit($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        return redirect()->route('merchant.menu.index', ['edit' => $menuItem->id]);
    }

    public function menuUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:makanan,minuman,snack,dessert',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->route('merchant.menu.index', ['edit' => $id])
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload(
            $request,
            $validated,
            'image',
            'image_original',
            'menu-items',
            $menuItem->image,
            $menuItem->image_original,
        );

        $menuItem->update($validated);

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function menuDestroy($id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        $this->deleteImageFiles($menuItem->image, $menuItem->image_original);

        $menuItem->delete();

        return redirect()->route('merchant.menu.index')
            ->with('success', 'Menu item deleted successfully!');
    }

    public function account()
    {
        $merchant = Auth::user()->merchant;

        return view('merchant.account', compact('merchant'));
    }

    public function accountInfo()
    {
        $merchant = Auth::user()->merchant;

        return view('merchant.account', compact('merchant'));
    }

    public function updateAccountInfo(Request $request)
    {
        $merchant = Auth::user()->merchant;

        $validated = $request->validate([
            'merchant_name' => 'required|string|max:255',
            'merchant_description' => 'nullable|string',
            'merchant_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_position' => ['nullable', 'regex:/^\d{1,3}% \d{1,3}%$/'],
            'logo_zoom' => ['nullable', 'integer', 'between:100,300'],
            'logo_offset' => ['nullable', 'regex:/^-?\d{1,3}% -?\d{1,3}%$/'],
            'location' => 'nullable|string|max:255',
            'booth_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'is_active' => 'boolean',
        ]);

        $merchantData = [
            'name' => $validated['merchant_name'],
            'description' => $validated['merchant_description'] ?? null,
            'location' => $validated['location'] ?? null,
            'booth_number' => $validated['booth_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'open_time' => $validated['open_time'] ?? null,
            'close_time' => $validated['close_time'] ?? null,
        ];

        if ($request->has('is_active')) {
            $merchantData['is_active'] = $request->boolean('is_active');
        }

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

        return back()->with('success', 'Foodstall information updated successfully!');
    }

    public function accountPassword()
    {
        return view('merchant.account');
    }

    public function toggleMenuAvailability(Request $request, $id)
    {
        $menuItem = MenuItem::where('merchant_id', Auth::user()->merchant_id)
            ->findOrFail($id);

        $validated = $request->validate([
            'is_available' => 'required|boolean',
        ]);

        $menuItem->update(['is_available' => $validated['is_available']]);

        return response()->json([
            'success' => true,
            'message' => 'Availability updated successfully',
            'is_available' => $menuItem->is_available,
        ]);
    }

    public function updateAccount(Request $request)
    {
        $merchant = Auth::user()->merchant;
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'merchant_name' => 'nullable|string|max:255',
            'merchant_description' => 'nullable|string',
            'merchant_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_crop_zoom' => 'nullable|integer|between:100,300',
            'logo_crop_x' => 'nullable|numeric|between:0,100',
            'logo_crop_y' => 'nullable|numeric|between:0,100',
            'logo_position' => ['nullable', 'regex:/^\d{1,3}% \d{1,3}%$/'],
            'logo_zoom' => ['nullable', 'integer', 'between:100,300'],
            'logo_offset' => ['nullable', 'regex:/^-?\d{1,3}% -?\d{1,3}%$/'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $merchantData = [];

        if (! empty($validated['merchant_name'])) {
            $merchantData['name'] = $validated['merchant_name'];
            $merchantData['description'] = $validated['merchant_description'] ?? null;
        }

        if (! empty($validated['logo_position'])) {
            $merchantData['logo_position'] = $validated['logo_position'];
        }

        if (! empty($validated['logo_zoom'])) {
            $merchantData['logo_zoom'] = $validated['logo_zoom'];
        }

        if (! empty($validated['logo_offset'])) {
            $merchantData['logo_offset'] = $validated['logo_offset'];
        }

        foreach (['logo_crop_zoom', 'logo_crop_x', 'logo_crop_y'] as $field) {
            if (array_key_exists($field, $validated)) {
                $merchantData[$field] = $validated[$field];
            }
        }

        $this->applyImageUpload(
            $request,
            $merchantData,
            'merchant_logo',
            'logo_original',
            'merchant-logos',
            $merchant->logo,
            $merchant->logo_original,
        );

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
