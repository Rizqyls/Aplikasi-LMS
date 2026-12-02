<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login Portal Sinau.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi pengguna menggunakan Email atau Nomor Identitas (NIM/NIDN).
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'login' => ['required', 'string', 'max:150'],
                'password' => ['required', 'string'],
            ],
            [
                'login.required' => 'Email atau Nomor Identitas wajib diisi.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        $identifier = trim($validated['login']);
        $user = $this->findUserByIdentifier($identifier);

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'Email atau kata sandi tidak sesuai',
                ]);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'Akun Anda berstatus nonaktif. Silakan hubungi Tendik',
                ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $this->recordActivityLog($request, $user->id, 'Login ke sistem');

        return redirect()->intended(route($user->dashboardRoute()));
    }

    /**
     * Keluar dari sesi autentikasi dan arahkan kembali ke halaman login.
     */
    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        if ($userId !== null) {
            $this->recordActivityLog($request, $userId, 'Logout dari sistem');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah berhasil keluar dari sistem.');
    }

    /**
     * Cari pengguna berdasarkan email atau kolom nomor identitas yang tersedia di skema DB.
     */
    private function findUserByIdentifier(string $identifier): ?User
    {
        $identityColumn = match (true) {
            Schema::hasColumn('users', 'identity_number') => 'identity_number',
            Schema::hasColumn('users', 'nomor_induk') => 'nomor_induk',
            default => null,
        };

        return User::query()
            ->where('email', $identifier)
            ->when($identityColumn !== null, fn ($query) => $query->orWhere($identityColumn, $identifier))
            ->first();
    }

    /**
     * Catat aktivitas autentikasi jika tabel activity_logs sudah tersedia.
     */
    private function recordActivityLog(Request $request, int $userId, string $activity): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        DB::table('activity_logs')->insert([
            'user_id' => $userId,
            'activity' => $activity,
            'ip_address' => $request->ip() ?? '0.0.0.0',
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}
