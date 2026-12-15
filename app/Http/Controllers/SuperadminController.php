<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $totalFoodcourts = Foodcourt::count();
        $totalRestaurants = Merchant::count();
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::where('payment_status', 'paid')->sum('total_amount');
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = (float) Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $totalBanners = Banner::count();
        $activeBanners = Banner::where('is_active', true)->count();

        $analytics = collect(range(6, 0))->map(function ($daysAgo) {
            $date = today()->subDays($daysAgo);

            return [
                'label' => $date->format('D'),
                'date' => $date->format('d M'),
                'orders' => Order::whereDate('created_at', $date)->count(),
                'revenue' => (float) Order::whereDate('created_at', $date)
                    ->where('payment_status', 'paid')
                    ->sum('total_amount'),
            ];
        });

        $revenueMax = max(1, $analytics->max('revenue'));
        $ordersMax = max(1, $analytics->max('orders'));

        $analytics = $analytics->map(fn (array $point) => [
            ...$point,
            'revenue_height' => $point['revenue'] > 0 ? max(6, ($point['revenue'] / $revenueMax) * 100) : 0,
            'orders_height' => $point['orders'] > 0 ? max(6, ($point['orders'] / $ordersMax) * 100) : 0,
        ]);

        $weeklyOrders = $analytics->sum('orders');
        $weeklyRevenue = $analytics->sum('revenue');

        $recentFoodcourts = Foodcourt::withCount(['merchants', 'orders'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalFoodcourts',
            'totalRestaurants',
            'totalOrders',
            'totalRevenue',
            'todayOrders',
            'todayRevenue',
            'totalBanners',
            'activeBanners',
            'analytics',
            'weeklyOrders',
            'weeklyRevenue',
            'recentFoodcourts',
        ));
    }

    public function bannersIndex()
    {
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();

        return view('superadmin.banners.index', compact('banners'));
    }

    public function bannersCreate()
    {
        return view('superadmin.banners.create');
    }

    public function bannersStore(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload($request, $validated, 'image', 'image_original', 'landing-banners');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Banner::create($validated);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner added successfully!');
    }

    public function bannersEdit($id)
    {
        $banner = Banner::findOrFail($id);

        return view('superadmin.banners.edit', compact('banner'));
    }

    public function bannersUpdate(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_crop_zoom' => 'nullable|integer|between:100,300',
            'image_crop_x' => 'nullable|numeric|between:0,100',
            'image_crop_y' => 'nullable|numeric|between:0,100',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        unset($validated['image'], $validated['image_original']);
        $this->applyImageUpload(
            $request,
            $validated,
            'image',
            'image_original',
            'landing-banners',
            $banner->image,
            $banner->image_original,
        );

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $banner->update($validated);

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner updated successfully!');
    }

    public function bannersToggle($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->update(['is_active' => ! $banner->is_active]);

        return back()->with('success', $banner->is_active
            ? 'Banner activated successfully!'
            : 'Banner deactivated successfully!');
    }

    public function bannersDestroy($id)
    {
        $banner = Banner::findOrFail($id);

        $this->deleteImageFiles($banner->image, $banner->image_original);

        $banner->delete();

        return redirect()->route('superadmin.banners.index')
            ->with('success', 'Banner deleted successfully!');
    }

    public function foodcourtsIndex(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $location = trim((string) $request->query('location'));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'all';

        $query = Foodcourt::query()
            ->with(['owners' => fn ($query) => $query->orderBy('id')])
            ->withCount('merchants');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('owners', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($location !== '') {
            $query->where('location', $location);
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $foodcourts = $query->latest()->get();
        $locations = Foodcourt::query()
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');

        $summary = [
            'foodcourts' => Foodcourt::count(),
            'active_restaurants' => Merchant::where('is_active', true)->count(),
            'total_tables' => (int) Foodcourt::sum('total_tables'),
        ];

        $drawerMode = null;
        $editFoodcourt = null;
        $editId = (int) ($request->query('edit') ?? old('foodcourt_id'));

        if ($request->boolean('create') || old('form_context') === 'create') {
            $drawerMode = 'create';
        } elseif ($editId > 0) {
            $editFoodcourt = Foodcourt::with(['owners' => fn ($query) => $query->orderBy('id')])
                ->find($editId);

            if ($editFoodcourt) {
                $drawerMode = 'edit';
            }
        }

        return view('superadmin.foodcourts.index', compact(
            'foodcourts',
            'locations',
            'search',
            'location',
            'status',
            'summary',
            'drawerMode',
            'editFoodcourt',
        ));
    }

    public function foodcourtsCreate()
    {
        return redirect()->route('superadmin.foodcourts.index', ['create' => 1]);
    }

    public function foodcourtsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'banner_image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'banner_image_crop_zoom' => 'nullable|integer|between:100,300',
            'banner_image_crop_x' => 'nullable|numeric|between:0,100',
            'banner_image_crop_y' => 'nullable|numeric|between:0,100',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'total_tables' => 'nullable|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'owner_password' => 'required|string|min:8',
        ]);

        $foodcourtData = [
            'name' => $validated['name'],
            'location' => $validated['location'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'open_time' => $validated['open_time'] ?? null,
            'close_time' => $validated['close_time'] ?? null,
            'total_tables' => $validated['total_tables'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ];

        foreach (['banner_image_crop_zoom', 'banner_image_crop_x', 'banner_image_crop_y'] as $field) {
            if (array_key_exists($field, $validated)) {
                $foodcourtData[$field] = $validated[$field];
            }
        }

        $this->applyImageUpload($request, $foodcourtData, 'banner_image', 'banner_image_original', 'banners');

        $foodcourt = Foodcourt::create($foodcourtData);

        User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']),
            'role' => 'owner',
            'foodcourt_id' => $foodcourt->id,
        ]);

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Food court created successfully!');
    }

    public function foodcourtsEdit($id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

        return view('superadmin.foodcourts.edit', compact('foodcourt'));
    }

    public function foodcourtsUpdate(Request $request, $id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

        if ($request->input('form_context') === 'edit') {
            $owner = $foodcourt->owners->sortBy('id')->first();
            $ownerEmailRule = Rule::unique('users', 'email');

            if ($owner) {
                $ownerEmailRule->ignore($owner->id);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'address' => 'nullable|string|max:1000',
                'description' => 'nullable|string',
                'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
                'banner_image_original' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
                'banner_image_crop_zoom' => 'nullable|integer|between:100,300',
                'banner_image_crop_x' => 'nullable|numeric|between:0,100',
                'banner_image_crop_y' => 'nullable|numeric|between:0,100',
                'open_time' => 'nullable|date_format:H:i',
                'close_time' => 'nullable|date_format:H:i',
                'total_tables' => 'nullable|integer|min:0|max:100000',
                'is_active' => 'nullable|boolean',
                'owner_name' => 'required|string|max:255',
                'owner_email' => ['required', 'email', $ownerEmailRule],
                'owner_password' => $owner ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'],
            ]);

            $foodcourtData = [
                'name' => $validated['name'],
                'location' => $validated['location'],
                'address' => $validated['address'] ?? null,
                'description' => $validated['description'] ?? null,
                'open_time' => $validated['open_time'] ?? null,
                'close_time' => $validated['close_time'] ?? null,
                'total_tables' => $validated['total_tables'] ?? 0,
                'is_active' => $request->boolean('is_active'),
            ];

            foreach (['banner_image_crop_zoom', 'banner_image_crop_x', 'banner_image_crop_y'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $foodcourtData[$field] = $validated[$field];
                }
            }

            if ($request->hasFile('banner_image') && ! $request->has('banner_image_crop_zoom')) {
                $this->deleteImageFiles($foodcourt->banner_image, $foodcourt->banner_image_original);
                $foodcourtData['banner_image'] = $request->file('banner_image')->store('banners', 'public');
                $foodcourtData['banner_image_original'] = null;
                $foodcourtData['banner_image_crop_zoom'] = null;
                $foodcourtData['banner_image_crop_x'] = null;
                $foodcourtData['banner_image_crop_y'] = null;
            } else {
                $this->applyImageUpload(
                    $request,
                    $foodcourtData,
                    'banner_image',
                    'banner_image_original',
                    'banners',
                    $foodcourt->banner_image,
                    $foodcourt->banner_image_original,
                );
            }

            $foodcourt->update($foodcourtData);

            if ($owner) {
                $owner->name = $validated['owner_name'];
                $owner->email = $validated['owner_email'];

                if (filled($validated['owner_password'] ?? null)) {
                    $owner->password = Hash::make($validated['owner_password']);
                }

                $owner->save();
            } else {
                User::create([
                    'name' => $validated['owner_name'],
                    'email' => $validated['owner_email'],
                    'password' => Hash::make($validated['owner_password']),
                    'role' => 'owner',
                    'foodcourt_id' => $foodcourt->id,
                ]);
            }

            return redirect()->route('superadmin.foodcourts.index')
                ->with('success', 'Food court updated successfully!');
        }

        $merchantUsers = $foodcourt->merchants->flatMap(fn ($merchant) => $merchant->users);

        $rules = [];

        foreach ($foodcourt->owners as $owner) {
            $rules["owners.{$owner->id}.email"] = ['required', 'email', 'distinct', Rule::unique('users', 'email')->ignore($owner->id)];
            $rules["owners.{$owner->id}.password"] = ['nullable', 'string', 'min:8'];
        }

        foreach ($merchantUsers as $user) {
            $rules["merchant_users.{$user->id}.email"] = ['required', 'email', 'distinct', Rule::unique('users', 'email')->ignore($user->id)];
            $rules["merchant_users.{$user->id}.password"] = ['nullable', 'string', 'min:8'];
        }

        $validated = $request->validate($rules);

        foreach ($foodcourt->owners as $owner) {
            $owner->email = $validated['owners'][$owner->id]['email'];

            if (filled($validated['owners'][$owner->id]['password'] ?? null)) {
                $owner->password = Hash::make($validated['owners'][$owner->id]['password']);
            }

            $owner->save();
        }

        foreach ($merchantUsers as $user) {
            $user->email = $validated['merchant_users'][$user->id]['email'];

            if (filled($validated['merchant_users'][$user->id]['password'] ?? null)) {
                $user->password = Hash::make($validated['merchant_users'][$user->id]['password']);
            }

            $user->save();
        }

        return redirect()->route('superadmin.foodcourts.edit', $foodcourt->id)
            ->with('success', 'Account credentials updated successfully!');
    }

    public function foodcourtsToggle($id)
    {
        $foodcourt = Foodcourt::findOrFail($id);
        $foodcourt->update(['is_active' => ! $foodcourt->is_active]);

        return back()->with('success', $foodcourt->is_active
            ? 'Food court activated successfully!'
            : 'Food court deactivated successfully!');
    }

    public function foodcourtsDestroy($id)
    {
        $foodcourt = Foodcourt::findOrFail($id);

        $this->deleteImageFiles($foodcourt->banner_image, $foodcourt->banner_image_original);

        $foodcourt->delete();

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Foodcourt deleted successfully!');
    }
}
