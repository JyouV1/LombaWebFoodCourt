<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeOrder(string ...$itemStatuses): Order
{
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $menuItem = MenuItem::create(['merchant_id' => $merchant->id, 'name' => 'Nasi Goreng', 'price' => 20000]);

    $order = Order::create([
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '12',
        'phone_number' => '08123456789',
        'total_amount' => 20000 * count($itemStatuses),
    ]);

    foreach ($itemStatuses as $status) {
        OrderItem::create([
            'order_id' => $order->id,
            'merchant_id' => $merchant->id,
            'menu_item_id' => $menuItem->id,
            'menu_name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
            'subtotal' => $menuItem->price,
            'status' => $status,
        ]);
    }

    return $order;
}

test('order is still active while any item is not completed', function () {
    $order = makeOrder('completed', 'processing');

    $this->getJson(route('customer.order.status', $order->order_number))
        ->assertOk()
        ->assertJson(['active' => true]);
});

test('order is no longer active once every item is completed', function () {
    $order = makeOrder('completed', 'completed');

    $this->getJson(route('customer.order.status', $order->order_number))
        ->assertOk()
        ->assertJson(['active' => false]);
});

test('unknown order number is reported as not active', function () {
    $this->getJson(route('customer.order.status', 'ORD-UNKNOWN'))
        ->assertOk()
        ->assertJson(['active' => false]);
});
