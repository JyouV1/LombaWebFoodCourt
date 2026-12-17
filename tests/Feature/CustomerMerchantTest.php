<?php

use App\Models\Foodcourt;
use App\Models\Merchant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('merchant route returns 404 when the merchant belongs to another food court', function () {
    $foodcourtA = Foodcourt::create(['name' => 'Foodcourt A', 'location' => 'Jakarta']);
    $foodcourtB = Foodcourt::create(['name' => 'Foodcourt B', 'location' => 'Bandung']);
    $merchantB = Merchant::create([
        'foodcourt_id' => $foodcourtB->id,
        'name' => 'Gerai B',
    ]);

    $this->get(route('customer.merchant', [
        'foodcourtId' => $foodcourtA->id,
        'merchantId' => $merchantB->id,
    ]))->assertNotFound();
});
