<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan halaman form Lupa Kata Sandi.
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim tautan reset password ke email pengguna tanpa membocorkan status pendaftaran email.
     */
    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'email' => ['required', 'string', 'email', 'max:100'],
            ],
            [
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
            ]
        );

        $status = Password::sendResetLink([
            'email' => trim($validated['email']),
        ]);

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Terlalu banyak permintaan reset kata sandi. Silakan tunggu beberapa saat sebelum mencoba lagi.',
                ]);
        }

        // Jangan membocorkan apakah email terdaftar atau tidak (RESET_LINK_SENT maupun INVALID_USER mengembalikan pesan yang sama).
        return back()->with(
            'status',
            'Jika alamat email tersebut terdaftar di sistem kami, tautan reset kata sandi telah dikirimkan ke email Anda.'
        );
    }
}
