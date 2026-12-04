<?php

namespace App\Http\Controllers;

use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil pribadi pengguna (UC-02).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui data profil pribadi dan kata sandi opsional.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:150'],
                'study_program' => ['required', 'string', 'max:100'],
                'phone' => ['nullable', 'string', 'max:20'],
                'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'study_program.required' => 'Program studi wajib diisi.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'password.min' => 'Kata sandi baru minimal 8 karakter.',
                'password.letters' => 'Kata sandi baru harus mengandung huruf.',
                'password.numbers' => 'Kata sandi baru harus mengandung angka.',
            ]
        );

        $user->name = trim($validated['name']);
        $user->study_program = trim($validated['study_program']);
        $user->phone = ! empty($validated['phone']) ? trim($validated['phone']) : null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLogger::record($request, $user->id, 'Memperbarui profil pribadi');

        return back()->with('success', 'Profil pribadi berhasil diperbarui.');
    }
}
