<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Foodcourt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $totalFoodcourts = Foodcourt::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalMerchants = User::where('role', 'merchant')->count();
        $banners = Banner::orderBy('sort_order')->orderBy('id')->get();

        return view('superadmin.dashboard', compact('totalFoodcourts', 'totalOwners', 'totalMerchants', 'banners'));
    }

    public function bannersCreate()
    {
        return view('superadmin.banners.create');
    }

    public function bannersStore(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['image'] = $request->file('image')->store('landing-banners', 'public');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Banner::create($validated);

        return redirect()->route('superadmin.dashboard')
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
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($banner->image);
            $validated['image'] = $request->file('image')->store('landing-banners', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $banner->update($validated);

        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Banner updated successfully!');
    }

    public function bannersDestroy($id)
    {
        $banner = Banner::findOrFail($id);

        Storage::disk('public')->delete($banner->image);

        $banner->delete();

        return redirect()->route('superadmin.dashboard')
            ->with('success', 'Banner deleted successfully!');
    }

    public function foodcourtsIndex()
    {
        $foodcourts = Foodcourt::with('owners')->get();

        return view('superadmin.foodcourts.index', compact('foodcourts'));
    }

    public function foodcourtsCreate()
    {
        return view('superadmin.foodcourts.create');
    }

    public function foodcourtsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'owner_password' => 'required|string|min:8',
        ]);

        $foodcourtData = [
            'name' => $validated['name'],
            'location' => $validated['location'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('banner_image')) {
            $foodcourtData['banner_image'] = $request->file('banner_image')->store('banners', 'public');
        }

        $foodcourt = Foodcourt::create($foodcourtData);

        // Create owner user
        User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']),
            'role' => 'owner',
            'foodcourt_id' => $foodcourt->id,
        ]);

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Foodcourt created successfully!');
    }

    public function foodcourtsEdit($id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

        return view('superadmin.foodcourts.edit', compact('foodcourt'));
    }

    public function foodcourtsUpdate(Request $request, $id)
    {
        $foodcourt = Foodcourt::with(['owners', 'merchants.users'])->findOrFail($id);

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

    public function foodcourtsDestroy($id)
    {
        $foodcourt = Foodcourt::findOrFail($id);

        if ($foodcourt->banner_image) {
            Storage::disk('public')->delete($foodcourt->banner_image);
        }

        $foodcourt->delete();

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Foodcourt deleted successfully!');
    }
}
