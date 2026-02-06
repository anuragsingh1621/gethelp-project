<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ScanController extends Controller
{
    // Show upload form
    public function showForm(User $user)
    {
        return view('scan.form', compact('user'));
    }

    // Handle form submit
    public function handleScan(Request $request, User $user)
    {
        $request->validate([
            'media' => 'required|file|mimes:jpg,png,jpeg,mp4|max:20480'
        ]);

        // Save uploaded image
        $path = $request->file('media')->store('emergencies', 'public');

        Mail::raw("🚨 Emergency alert! Please check the attached file.", function ($message) use ($user, $path) {
            $message->to($user->helper_email)
                    ->subject("🚨 Emergency Alert from {$user->name}")
                    ->attach(storage_path("app/public/" . $path));
        });

        return back()->with('success', 'Emergency alert sent for HELP!');
    }
}
