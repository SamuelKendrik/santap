<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
        ], [
            'name.required' => 'The name field is required.',
            'phone.required' => 'The phone number field is required.',
            'address.required' => 'The address field is required.',
            'city.required' => 'The city field is required.',
            'postal_code.required' => 'The postal code field is required.',
        ]);

        $now = now();
        $cooldownEnd = $now->copy()->subDays(7);

        // Check name cooldown
        if (
            $validated['name'] !== $user->name &&
            $user->name_changed_at &&
            $user->name_changed_at->gt($cooldownEnd)
        ) {
            throw ValidationException::withMessages([
                'name' => 'Your name can only be changed once every 7 days. Please try again on ' .
                    $user->name_changed_at->copy()->addDays(7)->format('d M Y H:i') . '.',
            ]);
        }

        // Check phone cooldown
        if (
            $validated['phone'] !== $user->phone &&
            $user->phone_changed_at &&
            $user->phone_changed_at->gt($cooldownEnd)
        ) {
            throw ValidationException::withMessages([
                'phone' => 'Your phone number can only be changed once every 7 days. Please try again on ' .
                    $user->phone_changed_at->copy()->addDays(7)->format('d M Y H:i') . '.',
            ]);
        }

        // Check address cooldown
        $addressChanged =
            $validated['address'] !== $user->address ||
            $validated['city'] !== $user->city ||
            $validated['postal_code'] !== $user->postal_code;

        if (
            $addressChanged &&
            $user->address_changed_at &&
            $user->address_changed_at->gt($cooldownEnd)
        ) {
            throw ValidationException::withMessages([
                'address' => 'Your delivery address can only be changed once every 7 days. Please try again on ' .
                    $user->address_changed_at->copy()->addDays(7)->format('d M Y H:i') . '.',
            ]);
        }

        if ($validated['name'] !== $user->name) {
            $user->name = $validated['name'];
            $user->name_changed_at = $now;
        }

        if ($validated['phone'] !== $user->phone) {
            $user->phone = $validated['phone'];
            $user->phone_changed_at = $now;
        }

        if ($addressChanged) {
            $user->address = $validated['address'];
            $user->city = $validated['city'];
            $user->postal_code = $validated['postal_code'];
            $user->address_changed_at = $now;
        }

        $user->save();

        return back()->with('success', 'Your account settings have been successfully updated.');
    }
}