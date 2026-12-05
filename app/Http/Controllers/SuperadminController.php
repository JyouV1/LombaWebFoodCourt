<?php

namespace App\Http\Controllers;

use App\Models\Foodcourt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $totalFoodcourts = Foodcourt::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalMerchants = User::where('role', 'merchant')->count();

        return view('superadmin.dashboard', compact('totalFoodcourts', 'totalOwners', 'totalMerchants'));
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
        $foodcourt = Foodcourt::with('owners')->findOrFail($id);

        return view('superadmin.foodcourts.edit', compact('foodcourt'));
    }

    public function foodcourtsUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $foodcourt = Foodcourt::findOrFail($id);

        if ($request->hasFile('banner_image')) {
            if ($foodcourt->banner_image) {
                Storage::disk('public')->delete($foodcourt->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('banners', 'public');
        }

        $foodcourt->update($validated);

        return redirect()->route('superadmin.foodcourts.index')
            ->with('success', 'Foodcourt updated successfully!');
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
