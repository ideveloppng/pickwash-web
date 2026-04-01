<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Address;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'addresses' => $request->user()->addresses,
            'paymentMethods' => $request->user()->paymentMethods
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Fill basic text data validated in the Request file
        $user->fill($request->validated());

        // Handle the Image separately for absolute certainty
        if ($request->hasFile('profile_image')) {
            // Delete old image if it exists to save space on your Mac
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            
            // Store the new file in 'public/profiles'
            $path = $request->file('profile_image')->store('profiles', 'public');
            
            // Update the user attribute
            $user->profile_image = $path;
        }

        $user->save();

        // Refresh the authenticated user in session to reflect changes
        Auth::setUser($user);

        return Redirect::route('account.edit')->with('success', 'Account updated successfully!');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $request->validate(['label' => 'required', 'address_line' => 'required']);
        Auth::user()->addresses()->create($request->only(['label', 'address_line']));
        return back()->with('success', 'Address saved!');
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        if ($address->user_id === Auth::id()) $address->delete();
        return back();
    }

    public function storePaymentMethod(Request $request): RedirectResponse
    {
        $request->validate(['card_number' => 'required|min:16', 'expiry' => 'required']);
        $lastFour = substr($request->card_number, -4);
        $exp = explode('/', $request->expiry);

        Auth::user()->paymentMethods()->create([
            'brand' => 'Mastercard',
            'last_four' => $lastFour,
            'exp_month' => $exp[0] ?? '12',
            'exp_year' => $exp[1] ?? '26',
            'is_default' => true
        ]);
        return back()->with('success', 'Card linked!');
    }

    public function destroyPaymentMethod(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->user_id === Auth::id()) $paymentMethod->delete();
        return back();
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'current_password']]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }
}