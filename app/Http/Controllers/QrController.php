<?php

// app/Http/Controllers/QrController.php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function show(User $user)
    {
        $qr = QrCode::size(200)->generate(route('scan.form', $user->id));
        return view('dashboard', compact('qr'));
    }

}
