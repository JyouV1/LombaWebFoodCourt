<?php

namespace App\Http\Controllers;

use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $foodcourt = $this->currentFoodcourt();

        $totalRevenue = (float) $foodcourt->orders()
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $todayRevenue = (float) $foodcourt->orders()
            ->whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $todayOrders = $foodcourt->orders()->whereDate('created_at', today())->count();
        $totalOrders = $foodcourt->orders()->count();
        $activeOrders = $foodcourt->orders()
            ->whereIn('order_status', ['pending', 'accepted', 'processing'])
            ->count();
        $activeStalls = $foodcourt->merchants()->where('is_active', true)->count();
        $totalStalls = $foodcourt->merchants()->count();
        $totalTables = (int) $foodcourt->total_tables;
        $occupiedTables = $this->occupiedTableNumbers($foodcourt)->count();
        $availableTables = max(0, $totalTables - $occupiedTables);

        [$analytics, $weeklyRevenue, $weeklyOrders] = $this->analytics($foodcourt);

        $recentOrders = $foodcourt->orders()
            ->with(['orderItems.merchant'])
            ->latest()
            ->take(6)
            ->get();

        return view('owner.dashboard', compact(
            'foodcourt',
            'totalRevenue',
            'todayRevenue',
            'todayOrders',
            'totalOrders',
            'activeOrders',
            'activeStalls',
            'totalStalls',
            'totalTables',
            'occupiedTables',
            'availableTables',
            'analytics',
            'weeklyRevenue',
            'weeklyOrders',
            'recentOrders',
        ));
    }

    public function overview()
    {
        $foodcourt = $this->currentFoodcourt();

        $totalTables = (int) $foodcourt->total_tables;
        $occupiedTableNumbers = $this->occupiedTableNumbers($foodcourt);
        $occupiedTables = $occupiedTableNumbers->count();
        $availableTables = max(0, $totalTables - $occupiedTables);
        $activeStalls = $foodcourt->merchants()->where('is_active', true)->count();
        $totalStalls = $foodcourt->merchants()->count();
        $topStalls = $this->topPerformingStalls($foodcourt);

        return view('owner.overview', compact(
            'foodcourt',
            'totalTables',
            'occupiedTableNumbers',
            'occupiedTables',
            'availableTables',
            'activeStalls',
            'totalStalls',
            'topStalls',
        ));
    }

    public function stallsIndex()
    {
        $foodcourt = $this->currentFoodcourt();

        $stalls = $foodcourt->merchants()
            ->withCount('menuItems')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $todayOrdersByMerchant = $this->todayOrdersByMerchant($foodcourt);
        $activeStalls = $stalls->where('is_active', true)->count();
        $totalMenuItems = $stalls->sum('menu_items_count');
        $ordersToday = $todayOrdersByMerchant->sum();

        return view('owner.stalls.index', compact(
            'foodcourt',
            'stalls',
            'todayOrdersByMerchant',
            'activeStalls',
            'totalMenuItems',
            'ordersToday',
        ));
    }

    public function editFoodcourt()
    {
        $foodcourt = $this->currentFoodcourt();

        return view('owner.foodcourt.edit', compact('foodcourt'));
    }

    public function updateFoodcourt(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'open_time' => 'nullable|date_format:H:i',
            'close_time' => 'nullable|date_format:H:i',
            'total_tables' => 'nullable|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
        ]);

        $foodcourt = $this->currentFoodcourt();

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

        if ($request->hasFile('banner_image')) {
            if ($foodcourt->banner_image) {
                Storage::disk('public')->delete($foodcourt->banner_image);
            }

            $foodcourtData['banner_image'] = $request->file('banner_image')->store('banners', 'public');
        }

        $foodcourt->update($foodcourtData);

        return redirect()->route('owner.foodcourt.edit')
            ->with('success', 'Food court information updated successfully!');
    }

    public function editPassword()
    {
        $foodcourt = $this->currentFoodcourt();

        return view('owner.account.password', compact('foodcourt'));
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()->route('owner.account.password.edit')
            ->with('password_success', 'Your password has been changed successfully.');
    }

    public function merchantsIndex(Request $request)
    {
        $foodcourt = $this->currentFoodcourt();

        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'all');
        $status = in_array($status, ['active', 'inactive'], true) ? $status : 'all';

        $query = $foodcourt->merchants()
            ->with(['users' => fn ($query) => $query->orderBy('id')])
            ->withCount(['menuItems', 'users']);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status !== 'all') {
            $query->where('is_active', $status === 'active');
        }

        $stalls = $query->orderByDesc('is_active')->orderBy('name')->get();
        $todayOrdersByMerchant = $this->todayOrdersByMerchant($foodcourt);

        $summary = [
            'stalls' => $foodcourt->merchants()->count(),
            'active_stalls' => $foodcourt->merchants()->where('is_active', true)->count(),
            'menu_items' => $foodcourt->merchants()->withCount('menuItems')->get()->sum('menu_items_count'),
        ];

        $drawerMode = null;
        $editStall = null;
        $editId = (int) ($request->query('edit') ?? old('merchant_id'));

        if ($request->boolean('create') || old('form_context') === 'create') {
            $drawerMode = 'create';
        } elseif ($editId > 0) {
            $editStall = $foodcourt->merchants()->with('users')->find($editId);

            if ($editStall) {
                $drawerMode = 'edit';
            }
        }

        $filterBase = array_filter([
            'q' => $search,
            'status' => $status !== 'all' ? $status : null,
        ], fn ($value) => $value !== null && $value !== '');

        $closeDrawerUrl = route('owner.merchants.index', $filterBase);

        return view('owner.merchants.index', compact(
            'foodcourt',
            'stalls',
            'todayOrdersByMerchant',
            'search',
            'status',
            'summary',
            'drawerMode',
            'editStall',
            'filterBase',
            'closeDrawerUrl',
        ));
    }

    public function merchantsCreate()
    {
        return redirect()->route('owner.merchants.index', ['create' => 1]);
    }

    public function merchantsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email',
            'user_password' => 'required|string|min:8',
        ]);

        $foodcourt = $this->currentFoodcourt();

        $merchantData = [
            'foodcourt_id' => $foodcourt->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('logo')) {
            $merchantData['logo'] = $request->file('logo')->store('merchants', 'public');
        }

        $merchant = Merchant::create($merchantData);

        User::create([
            'name' => $validated['user_name'],
            'email' => $validated['user_email'],
            'password' => Hash::make($validated['user_password']),
            'role' => 'merchant',
            'merchant_id' => $merchant->id,
            'foodcourt_id' => $foodcourt->id,
        ]);

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall created successfully!');
    }

    public function merchantsEdit($id)
    {
        return redirect()->route('owner.merchants.index', ['edit' => $id]);
    }

    public function merchantsUpdate(Request $request, $id)
    {
        $foodcourt = $this->currentFoodcourt();
        $merchant = $foodcourt->merchants()->with('users')->findOrFail($id);
        $manager = $merchant->users->sortBy('id')->first();

        $emailRule = Rule::unique('users', 'email');

        if ($manager) {
            $emailRule->ignore($manager->id);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'user_name' => 'required|string|max:255',
            'user_email' => ['required', 'email', $emailRule],
            'user_password' => [$manager ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        $merchantData = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('logo')) {
            if ($merchant->logo) {
                Storage::disk('public')->delete($merchant->logo);
            }

            $merchantData['logo'] = $request->file('logo')->store('merchants', 'public');
        }

        $merchant->update($merchantData);

        if ($manager) {
            $manager->name = $validated['user_name'];
            $manager->email = $validated['user_email'];

            if (filled($validated['user_password'] ?? null)) {
                $manager->password = Hash::make($validated['user_password']);
            }

            $manager->save();
        } else {
            User::create([
                'name' => $validated['user_name'],
                'email' => $validated['user_email'],
                'password' => Hash::make($validated['user_password']),
                'role' => 'merchant',
                'merchant_id' => $merchant->id,
                'foodcourt_id' => $foodcourt->id,
            ]);
        }

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall updated successfully!');
    }

    public function merchantsToggle($id)
    {
        $merchant = $this->currentFoodcourt()->merchants()->findOrFail($id);
        $merchant->update(['is_active' => ! $merchant->is_active]);

        return back()->with('success', $merchant->is_active
            ? 'Food stall activated successfully!'
            : 'Food stall deactivated successfully!');
    }

    public function merchantsDestroy($id)
    {
        $merchant = $this->currentFoodcourt()->merchants()->findOrFail($id);

        if ($merchant->logo) {
            Storage::disk('public')->delete($merchant->logo);
        }

        $merchant->delete();

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Food stall deleted successfully!');
    }

    private function currentFoodcourt(): Foodcourt
    {
        $foodcourt = Auth::user()->foodcourt;

        abort_if(! $foodcourt, 404);

        return $foodcourt;
    }

    /**
     * @return array{0: Collection, 1: float, 2: int}
     */
    private function analytics(Foodcourt $foodcourt): array
    {
        $analytics = collect(range(6, 0))->map(function ($daysAgo) use ($foodcourt) {
            $date = today()->subDays($daysAgo);

            return [
                'label' => $date->format('D'),
                'date' => $date->format('d M'),
                'orders' => $foodcourt->orders()->whereDate('created_at', $date)->count(),
                'revenue' => (float) $foodcourt->orders()
                    ->whereDate('created_at', $date)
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

        return [$analytics, (float) $analytics->sum('revenue'), (int) $analytics->sum('orders')];
    }

    private function occupiedTableNumbers(Foodcourt $foodcourt): Collection
    {
        return $foodcourt->orders()
            ->whereIn('order_status', ['pending', 'accepted', 'processing'])
            ->whereDate('created_at', today())
            ->whereNotNull('table_number')
            ->distinct()
            ->pluck('table_number');
    }

    private function todayOrdersByMerchant(Foodcourt $foodcourt): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.foodcourt_id', $foodcourt->id)
            ->whereDate('orders.created_at', today())
            ->groupBy('order_items.merchant_id')
            ->selectRaw('order_items.merchant_id as merchant_id, count(distinct order_items.order_id) as orders_count')
            ->pluck('orders_count', 'merchant_id');
    }

    private function topPerformingStalls(Foodcourt $foodcourt, int $limit = 5): Collection
    {
        $stalls = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('merchants', 'merchants.id', '=', 'order_items.merchant_id')
            ->where('orders.foodcourt_id', $foodcourt->id)
            ->where('orders.payment_status', 'paid')
            ->where('orders.created_at', '>=', today()->subDays(6)->startOfDay())
            ->groupBy('merchants.id', 'merchants.name', 'merchants.logo')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->selectRaw('merchants.id, merchants.name, merchants.logo, coalesce(sum(order_items.subtotal), 0) as revenue, count(distinct order_items.order_id) as orders_count')
            ->get();

        if ($stalls->isNotEmpty()) {
            return $stalls;
        }

        return $foodcourt->merchants()
            ->orderBy('name')
            ->take($limit)
            ->get()
            ->map(fn (Merchant $merchant) => (object) [
                'id' => $merchant->id,
                'name' => $merchant->name,
                'logo' => $merchant->logo,
                'revenue' => 0,
                'orders_count' => 0,
            ]);
    }
}
