<?php

namespace App\Http\Controllers;

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $foodcourts = Foodcourt::where('is_active', true)
            ->with('merchants')
            ->get();

        return view('customer.index', compact('foodcourts'));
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

        return view('customer.checkout', compact('foodcourt'));
    }

    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'foodcourt_id' => 'required|exists:foodcourts,id',
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|string|max:50',
            'phone_number' => 'required|string|max:20',
            'cart' => 'required|json',
        ]);

        $cart = json_decode($validated['cart'], true);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Cart is empty']);
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;

            // Create order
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

            // Create order items
            foreach ($cart as $item) {
                $menuItem = MenuItem::findOrFail($item['id']);
                $subtotal = $menuItem->price * $item['quantity'];
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'merchant_id' => $menuItem->merchant_id,
                    'menu_item_id' => $menuItem->id,
                    'menu_name' => $menuItem->name,
                    'price' => $menuItem->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'status' => 'pending',
                ]);

                // Increment order count
                $menuItem->incrementOrderCount();
            }

            // Update order total
            $order->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->route('customer.order.track', $order->order_number)
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Failed to process order: '.$e->getMessage()]);
        }
    }

    public function trackOrder($orderNumber)
    {
        $order = Order::with(['orderItems.merchant', 'orderItems.menuItem', 'foodcourt'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('customer.track-order', compact('order'));
    }
}
