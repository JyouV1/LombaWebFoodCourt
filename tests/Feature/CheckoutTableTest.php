<?php

use App\Models\Foodcourt;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('checkout lets the customer pick a table from the configured table count', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta', 'total_tables' => 3]);

    $this->get(route('customer.checkout', ['foodcourt_id' => $foodcourt->id]))
        ->assertOk()
        ->assertSee('<option value="1">Table 1</option>', false)
        ->assertSee('<option value="3">Table 3</option>', false)
        ->assertDontSee('<option value="4">', false);
});

test('checkout rejects a table number above the configured table count', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta', 'total_tables' => 3]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '4',
        'phone_number' => '08123456789',
        'cart' => json_encode([['id' => 1, 'name' => 'Nasi Goreng', 'price' => 20000, 'quantity' => 1]]),
    ])->assertSessionHasErrors('table_number');
});

test('checkout rejects menu items that belong to another food court', function () {
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $otherFoodcourt = Foodcourt::create(['name' => 'OtherLand', 'location' => 'Bandung']);

    $merchant = Merchant::create(['foodcourt_id' => $otherFoodcourt->id, 'name' => 'Gerai Lain']);
    $menuItem = MenuItem::create([
        'merchant_id' => $merchant->id,
        'name' => 'Nasi Goreng',
        'price' => 20000,
        'is_available' => true,
    ]);

    $this->post(route('customer.checkout.process'), [
        'foodcourt_id' => $foodcourt->id,
        'customer_name' => 'Budi',
        'table_number' => '1',
        'phone_number' => '08123456789',
        'cart' => json_encode([[
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'price' => $menuItem->price,
            'quantity' => 1,
        ]]),
    ])->assertSessionHasErrors('cart');

    expect(Order::count())->toBe(0);
});
