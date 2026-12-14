<?php

use App\Models\Foodcourt;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeMerchantManager(): array
{
    $foodcourt = Foodcourt::create(['name' => 'FlavorLand', 'location' => 'Jakarta']);
    $merchant = Merchant::create(['foodcourt_id' => $foodcourt->id, 'name' => 'Gerai']);
    $user = User::create([
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'merchant',
        'merchant_id' => $merchant->id,
    ]);

    return [$user, $merchant];
}

test('merchant account update saves the logo crop', function () {
    [$user, $merchant] = makeMerchantManager();

    $this->actingAs($user)->put(route('merchant.account.update'), [
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'merchant_name' => 'Gerai',
        'merchant_description' => 'Enak',
        'logo_position' => '40% 60%',
        'logo_zoom' => 150,
        'logo_offset' => '-10% 5%',
    ])->assertRedirect();

    $merchant->refresh();

    expect($merchant->logo_position)->toBe('40% 60%')
        ->and($merchant->logo_zoom)->toBe(150)
        ->and($merchant->logo_offset)->toBe('-10% 5%');
});

test('merchant account update rejects an out of range logo zoom', function () {
    [$user] = makeMerchantManager();

    $this->actingAs($user)->put(route('merchant.account.update'), [
        'name' => 'Manager',
        'email' => 'manager@example.com',
        'merchant_name' => 'Gerai',
        'logo_zoom' => 500,
    ])->assertSessionHasErrors('logo_zoom');
});
