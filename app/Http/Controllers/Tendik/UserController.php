<?php

namespace App\Http\Controllers\Tendik;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $role = $request->query('role', '');
        $perPage = in_array((int) $request->query('per_page', 10), [10, 25, 50], true)
            ? (int) $request->query('per_page', 10)
            : 10;

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('identity_number', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['tendik', 'dosen', 'mahasiswa'], true), fn ($q) => $q->where('role', $role))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('tendik.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => $role,
            'perPage' => $perPage,
        ]);
    }

    public function create(): View
    {
        return view('tendik.users.form', [
            'user' => new User(['is_active' => true, 'study_program' => 'Teknik Informatika']),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'identity_number' => ['required', 'string', 'max:30', 'unique:users,identity_number'],
                'name' => ['required', 'string', 'max:150'],
                'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
                'role' => ['required', Rule::in(['tendik', 'dosen', 'mahasiswa'])],
                'study_program' => ['required', 'string', 'max:100'],
                'phone' => ['nullable', 'string', 'max:20'],
                'password' => ['required', Password::min(8)->letters()->numbers()],
                'is_active' => ['nullable', 'boolean'],
            ],
            [
                'identity_number.required' => 'NIM/NIDN/NIP wajib diisi.',
                'identity_number.unique' => 'Nomor identitas tersebut sudah terdaftar.',
                'email.unique' => 'Email tersebut sudah digunakan akun lain.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        $created = User::create([
            'identity_number' => trim($validated['identity_number']),
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
            'study_program' => trim($validated['study_program']),
            'phone' => ! empty($validated['phone']) ? trim($validated['phone']) : null,
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Menambahkan pengguna baru: {$created->name} ({$created->role})");

        return redirect()->route('tendik.users.index')->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('tendik.users.form', [
            'user' => $user,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            [
                'identity_number' => ['required', 'string', 'max:30', Rule::unique('users', 'identity_number')->ignore($user->id)],
                'name' => ['required', 'string', 'max:150'],
                'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
                'role' => ['required', Rule::in(['tendik', 'dosen', 'mahasiswa'])],
                'study_program' => ['required', 'string', 'max:100'],
                'phone' => ['nullable', 'string', 'max:20'],
                'password' => ['nullable', Password::min(8)->letters()->numbers()],
            ],
            [
                'identity_number.unique' => 'Nomor identitas tersebut sudah terdaftar.',
                'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            ]
        );

        $isActive = $request->boolean('is_active');
        if ($user->id === $request->user()->id && ! $isActive) {
            return back()->withInput()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang login.');
        }

        $user->identity_number = trim($validated['identity_number']);
        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);
        $user->role = $validated['role'];
        $user->study_program = trim($validated['study_program']);
        $user->phone = ! empty($validated['phone']) ? trim($validated['phone']) : null;
        $user->is_active = $isActive;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        ActivityLogger::record($request, $request->user()->id, "Memperbarui data pengguna: {$user->name}");

        return redirect()->route('tendik.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        if ($user->role === 'dosen' && $user->teachingClassrooms()->exists()) {
            return back()->with('error', 'Dosen tidak dapat dihapus karena masih mengampu kelas aktif. Nonaktifkan akun sebagai gantinya.');
        }

        $name = $user->name;
        $user->delete();

        ActivityLogger::record($request, $request->user()->id, "Menghapus akun pengguna: {$name}");

        return redirect()->route('tendik.users.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * Reset kata sandi pengguna secara khusus oleh Tendik.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(
            [
                'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            ],
            [
                'password.required' => 'Kata sandi baru wajib diisi.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
                'password.min' => 'Kata sandi baru minimal 8 karakter.',
                'password.letters' => 'Kata sandi baru harus mengandung huruf.',
                'password.numbers' => 'Kata sandi baru harus mengandung angka.',
            ]
        );

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLogger::record($request, $request->user()->id, "Mereset kata sandi pengguna: {$user->name}");

        return redirect()
            ->route('tendik.users.index')
            ->with('success', "Kata sandi untuk {$user->name} berhasil direset.");
    }
}
