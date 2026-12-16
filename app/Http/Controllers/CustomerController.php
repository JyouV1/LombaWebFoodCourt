<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
    public function index()
    {
        $foodcourts = Foodcourt::where('is_active', true)
            ->with('merchants')
            ->get();

        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('customer.index', compact('foodcourts', 'banners'));
    }

    public function about()
    {
        return view('customer.about');
    }

    public function contact()
    {
        return view('customer.contact');
    }

    public function faq()
    {
        return view('customer.faq');
    }

    public function showFoodcourt($id)
    {
        $foodcourt = Foodcourt::with(['merchants' => function ($query) {
            $query->where('is_active', true)->with('menuItems');
        }])->findOrFail($id);

        return view('customer.foodcourt', compact('foodcourt'));
    }

    public function showMerchant($foodcourtId, $merchantId)
    {
        $foodcourt = Foodcourt::findOrFail($foodcourtId);
        $merchant = Merchant::with(['menuItems' => function ($query) {
            $query->orderBy('is_bestseller', 'desc')
                ->orderBy('order_count', 'desc');
        }])->findOrFail($merchantId);

        return view('customer.merchant', compact('foodcourt', 'merchant'));
    }

    public function checkout(Request $request)
    {
        $foodcourtId = $request->input('foodcourt_id');
        $foodcourt = Foodcourt::findOrFail($foodcourtId);

        $unavailableMenuIds = $foodcourt->merchants()
            ->with('menuItems:id,merchant_id,is_available')
            ->get()
            ->flatMap(fn ($merchant) => $merchant->menuItems)
            ->where('is_available', false)
            ->pluck('id');

        return view('customer.checkout', compact('foodcourt', 'unavailableMenuIds'));
    }

    public function processCheckout(CheckoutRequest $request)
    {
        $validated = $request->validated();

        $foodcourt = Foodcourt::findOrFail($validated['foodcourt_id']);
        $tableNumber = (int) $validated['table_number'];

        if ($foodcourt->total_tables > 0 && ($tableNumber < 1 || $tableNumber > $foodcourt->total_tables)) {
            return back()->withErrors(['table_number' => 'Nomor meja tidak tersedia.']);
        }

        $cart = json_decode($validated['cart'], true);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Cart is empty']);
        }

        $menuItems = MenuItem::with('merchant:id,foodcourt_id')
            ->whereIn('id', array_column($cart, 'id'))
            ->get()
            ->keyBy('id');

        $unavailableItems = [];
        $foreignFoodcourt = false;
        foreach ($cart as $item) {
            $menuItem = $menuItems->get($item['id'] ?? null);

            if (! $menuItem || ! $menuItem->is_available) {
                $unavailableItems[] = $item['name'] ?? 'Menu';
            } elseif ((int) $menuItem->merchant?->foodcourt_id !== (int) $validated['foodcourt_id']) {
                $foreignFoodcourt = true;
            }

            if ((int) ($item['quantity'] ?? 0) < 1) {
                return back()->withErrors(['cart' => 'Jumlah menu tidak valid.']);
            }
        }

        if ($foreignFoodcourt) {
            return back()->withErrors(['cart' => 'Terdapat menu yang bukan dari food court ini.']);
        }

        if (! empty($unavailableItems)) {
            return back()->withErrors([
                'cart' => 'Menu berikut sudah habis: '.implode(', ', $unavailableItems).'. Hapus dari keranjang lalu checkout lagi.',
            ]);
        }

        try {
            $order = DB::transaction(function () use ($validated, $cart, $menuItems) {
                $totalAmount = 0;

                $order = Order::create([
                    'foodcourt_id' => $validated['foodcourt_id'],
                    'customer_name' => $validated['customer_name'],
                    'table_number' => $validated['table_number'],
                    'phone_number' => $validated['phone_number'],
                    'total_amount' => 0, // Will update after calculating
                    'payment_status' => 'paid', // Simulate payment success
                    'order_status' => 'pending',
                    'paid_at' => now(),
                ]);

                foreach ($cart as $item) {
                    $menuItem = $menuItems->get($item['id']);
                    $quantity = (int) $item['quantity'];
                    $subtotal = $menuItem->price * $quantity;
                    $totalAmount += $subtotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'merchant_id' => $menuItem->merchant_id,
                        'menu_item_id' => $menuItem->id,
                        'menu_name' => $menuItem->name,
                        'price' => $menuItem->price,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                        'status' => 'pending',
                    ]);

                    $menuItem->incrementOrderCount();
                }

                $order->update(['total_amount' => $totalAmount]);

                return $order;
            });

            return redirect()->route('customer.order.track', $order->order_number)
                ->with('success', 'Order placed successfully!');
        } catch (\Throwable $e) {
            Log::error('Checkout failed', [
                'foodcourt_id' => $validated['foodcourt_id'],
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.']);
        }
    }

    public function cancelOrder(string $orderNumber)
    {
        $order = DB::transaction(function () use ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->lockForUpdate()->firstOrFail();

            if ($order->order_status !== 'pending') {
                return null;
            }

            $order->update(['order_status' => 'cancelled']);

            return $order;
        });

        if (! $order) {
            return back()->withErrors(['order' => 'Pesanan tidak dapat dibatalkan karena sudah diproses.']);
        }

        return redirect()->route('customer.order.track', $order->order_number)
            ->with('success', 'Order cancelled successfully!');
    }

    public function trackOrder($orderNumber)
    {
        $order = Order::with(['orderItems.merchant', 'orderItems.menuItem', 'foodcourt'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('customer.track-order', compact('order'));
    }

    public function orderStatus(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->first();

        $isActive = $order !== null
            && $order->order_status !== 'cancelled'
            && $order->orderItems()->where('status', '!=', 'completed')->exists();

        return response()->json(['active' => $isActive]);
    }

    /**
     * Active orders for the floating "Status Pesanan" list, in the order the customer placed them.
     */
    public function activeOrders(Request $request)
    {
        $orderNumbers = array_slice(
            array_values(array_filter(explode(',', (string) $request->query('numbers')))),
            0,
            20
        );

        $orders = Order::with(['orderItems:id,order_id,status', 'foodcourt:id,name'])
            ->whereIn('order_number', $orderNumbers)
            ->get()
            ->keyBy('order_number');

        $activeOrders = collect($orderNumbers)
            ->map(fn (string $orderNumber) => $orders->get($orderNumber))
            ->filter(fn (?Order $order) => $order !== null && $order->order_status !== 'cancelled' && $order->orderItems->contains('status', '!=', 'completed'))
            ->map(fn (Order $order) => [
                'order_number' => $order->order_number,
                'foodcourt_name' => $order->foodcourt?->name,
                'customer_name' => $order->customer_name,
                'table_number' => $order->table_number,
                'phone_number' => $order->phone_number,
                'url' => route('customer.order.track', $order->order_number),
            ])
            ->values();

        return response()->json(['orders' => $activeOrders]);
    }
}
