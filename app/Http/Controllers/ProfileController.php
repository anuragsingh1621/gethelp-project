<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return Redirect::to('/');
    }

    public function saveVehicle(Request $request)
    {
        $request->validate([
            'vehicle_no' => 'nullable|string|max:50',
            'registration_no' => 'nullable|string|max:50',
            'phone_number' => 'nullable|string|max:15',
            'helper_phone' => 'nullable|string|max:15',
            'helper_email' => 'nullable|email|max:255',
        ]);
        $user = $request->user();
        $user->update($request->only([
            'vehicle_no',
            'registration_no',
            'phone_number',
            'helper_phone',
            'helper_email'
        ]));
        return back()->with('success', 'Details updated successfully!!');
    }

    /**
     * Save full user details (personal, contact, vehicle, helper).
     */
    public function saveDetails(Request $request): RedirectResponse
    {
        $user = $request->user();
        $request->validate([
            // personal details
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'phone_number'    => 'nullable|string|max:20',

            // contact info
            'address'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',
            'pincode'         => 'nullable|string|max:20',

            // vehicle
            'vehicle_no'      => 'nullable|string|max:50',
            'registration_no' => 'nullable|string|max:50',

            // helper
            'helper_phone'    => 'nullable|string|max:20',
            'helper_email'    => 'nullable|email|max:255',
        ]);
        $user->update($request->only([
            'name',
            'email',
            'phone_number',
            'address',
            'city',
            'country',
            'pincode',
            'vehicle_no',
            'registration_no',
            'helper_phone',
            'helper_email'
        ]));
        return back()->with('success', 'Profile details updated successfully!');
    }
}
