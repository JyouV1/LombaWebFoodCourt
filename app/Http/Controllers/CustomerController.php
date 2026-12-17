<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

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
        $merchant = Merchant::where('foodcourt_id', $foodcourt->id)
            ->with(['menuItems' => function ($query) {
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

    public function processCheckout(CheckoutRequest $request, CheckoutService $checkoutService)
    {
        $validated = $request->validated();

        try {
            $order = $checkoutService->placeOrder($validated);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('Checkout failed', [
                'foodcourt_id' => $validated['foodcourt_id'],
                'error' => $e->getMessage(),
                'exception' => $e,
            ]);

            return back()->withErrors(['error' => 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.']);
        }

        return redirect()->route('customer.order.track', $order->order_number)
            ->with('success', 'Order placed successfully!');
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
