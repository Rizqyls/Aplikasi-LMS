<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    /**
     * Tampilkan halaman Buat Kata Sandi Baru dari tautan reset email.
     */
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Validasi token & kata sandi baru, lalu simpan perubahan ke database.
     */
    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'token' => ['required', 'string'],
                'email' => ['required', 'string', 'email', 'max:100'],
                'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
            ],
            [
                'token.required' => 'Token reset kata sandi tidak valid.',
                'email.required' => 'Alamat email wajib diisi.',
                'email.email' => 'Format alamat email tidak valid.',
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'password.min' => 'Kata sandi baru minimal harus terdiri dari 8 karakter.',
                'password.letters' => 'Kata sandi baru harus mengandung setidaknya satu huruf.',
                'password.numbers' => 'Kata sandi baru harus mengandung setidaknya satu angka.',
            ]
        );

        $status = Password::reset(
            [
                'email' => trim($validated['email']),
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Kata sandi Anda berhasil diubah. Silakan masuk menggunakan kata sandi baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Tautan reset kata sandi tidak valid atau telah kedaluwarsa. Silakan ajukan permintaan reset baru.',
            ]);
    }
}
