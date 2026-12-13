<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $foodcourt = Auth::user()->foodcourt;
        $merchantsCount = $foodcourt->merchants()->count();
        $activeOrdersCount = $foodcourt->orders()->where('order_status', '!=', 'completed')->count();
        $todayRevenue = $foodcourt->orders()
            ->whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        return view('owner.dashboard', compact('foodcourt', 'merchantsCount', 'activeOrdersCount', 'todayRevenue'));
    }

    public function editFoodcourt()
    {
        $foodcourt = Auth::user()->foodcourt;

        return view('owner.foodcourt.edit', compact('foodcourt'));
    }

    public function updateFoodcourt(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $foodcourt = Auth::user()->foodcourt;

        if ($request->hasFile('banner_image')) {
            if ($foodcourt->banner_image) {
                Storage::disk('public')->delete($foodcourt->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('banners', 'public');
        }

        $foodcourt->update($validated);

        return back()->with('success', 'Foodcourt updated successfully!');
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

        return back()->with('password_success', 'Your password has been changed successfully.');
    }

    public function merchantsIndex()
    {
        $foodcourt = Auth::user()->foodcourt;
        $merchants = $foodcourt->merchants()->with('users')->get();

        return view('owner.merchants.index', compact('merchants'));
    }

    public function merchantsCreate()
    {
        return view('owner.merchants.create');
    }

    public function merchantsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|unique:users,email',
            'user_password' => 'required|string|min:8',
        ]);

        $merchantData = [
            'foodcourt_id' => Auth::user()->foodcourt_id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $merchantData['logo'] = $request->file('logo')->store('merchants', 'public');
        }

        $merchant = Merchant::create($merchantData);

        // Create merchant user
        User::create([
            'name' => $validated['user_name'],
            'email' => $validated['user_email'],
            'password' => Hash::make($validated['user_password']),
            'role' => 'merchant',
            'merchant_id' => $merchant->id,
            'foodcourt_id' => Auth::user()->foodcourt_id,
        ]);

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Merchant created successfully!');
    }

    public function merchantsEdit($id)
    {
        $merchant = Merchant::where('foodcourt_id', Auth::user()->foodcourt_id)
            ->findOrFail($id);

        return view('owner.merchants.edit', compact('merchant'));
    }

    public function merchantsUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        $merchant = Merchant::where('foodcourt_id', Auth::user()->foodcourt_id)
            ->findOrFail($id);

        if ($request->hasFile('logo')) {
            if ($merchant->logo) {
                Storage::disk('public')->delete($merchant->logo);
            }
            $validated['logo'] = $request->file('logo')->store('merchants', 'public');
        }

        $merchant->update($validated);

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Merchant updated successfully!');
    }

    public function merchantsDestroy($id)
    {
        $merchant = Merchant::where('foodcourt_id', Auth::user()->foodcourt_id)
            ->findOrFail($id);

        if ($merchant->logo) {
            Storage::disk('public')->delete($merchant->logo);
        }

        $merchant->delete();

        return redirect()->route('owner.merchants.index')
            ->with('success', 'Merchant deleted successfully!');
    }
}
