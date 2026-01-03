<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required','email']]);

        // simple flow: if user exists, flash message (no email sent)
        $user = User::where('email', $request->email)->first();

        if ($user) {
            return back()->with('status', 'Jika email ada, instruksi reset telah dikirim.');
        }

        return back()->with('status', 'Jika email ada, instruksi reset telah dikirim.');
    }
}
