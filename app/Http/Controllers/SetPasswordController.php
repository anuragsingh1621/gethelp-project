<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SetPasswordController extends Controller
{
    public function showSetPasswordForm(User $user, Request $request)
    {
        if (! $request->hasValidSignature()) {
            abort(403, 'Invalid or expired link');
        }

        return view('auth.set-password', compact('user'));
    }

    public function setPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|confirmed|min:8',
        ]);

        $user->password = Hash::make($request->password);
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('login')->with('status', 'Your account has been verified. Please login.');
    }
}
