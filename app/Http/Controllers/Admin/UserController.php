<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Ensure only superadmin can access this controller if authenticated.
     */
    protected function ensureSuperAdmin(): void
    {
        if (Auth::check() && ! Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses terbatas! Halaman Kelola Akun hanya dapat diakses oleh Superadmin.');
        }
    }

    /**
     * Display a listing of registered users.
     */
    public function index(Request $request): View
    {
        $this->ensureSuperAdmin();

        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            if ($role === 'superadmin') {
                $query->where('role', 'superadmin');
            } elseif (in_array($role, ['admin', 'staff', 'pelanggan'])) {
                $query->where('role', $role);
            }
        }

        $authProvider = (string) $request->input('auth_provider', '');
        if ($authProvider === 'google') {
            $query->whereNotNull('google_id');
        } elseif ($authProvider === 'email') {
            $query->whereNull('google_id');
        }

        $sort = (string) $request->input('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest()->orderBy('id'),
            'name_asc' => $query->orderBy('name'),
            default => $query->latest()->orderByDesc('id'),
        };

        $users = $query->paginate(10)->withQueryString();

        $totalUsers = User::count();
        $adminCount = User::where('role', 'admin')->count();
        $staffCount = User::where('role', 'staff')->count();
        $customerCount = User::where('role', 'pelanggan')->count();

        return view('pages.admin.users.index', compact(
            'users',
            'totalUsers',
            'adminCount',
            'staffCount',
            'customerCount'
        ));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email', User::reservedEmailRule()],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username', User::reservedUsernameRule()],
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff,pelanggan',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email pengguna wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username ini sudah terdaftar.',
            'password.required' => 'Kata sandi akun wajib diisi.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
            'role.required' => 'Pilih peran (role) akun pengguna.',
            'role.in' => 'Peran akun tidak valid.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
        ]);

        $roleLabels = [
            'admin' => 'Admin Toko',
            'staff' => 'Staff Toko & Groomer',
            'pelanggan' => 'Pelanggan',
        ];

        return redirect()->route('admin.users.index')
            ->with('status', 'Akun "'.$user->name.'" berhasil dibuat dengan peran '.($roleLabels[$user->role] ?? $user->role).'.');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email,'.$user->id, User::reservedEmailRule($user->email)],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username,'.$user->id, User::reservedUsernameRule($user->username)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,staff,pelanggan',
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email pengguna wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
            'username.unique' => 'Username ini sudah terdaftar.',
            'password.min' => 'Kata sandi baru minimal 6 karakter jika ingin diubah.',
            'role.required' => 'Pilih peran (role) akun pengguna.',
            'role.in' => 'Peran akun tidak valid.',
        ]);

        // Akun superadmin tidak bisa diturunkan role-nya lewat form ini
        $roleToSave = $user->isSuperAdmin() ? 'superadmin' : $validated['role'];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->username = $validated['username'];
        $user->role = $roleToSave;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('status', 'Data akun "'.$user->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $this->ensureSuperAdmin();

        // Prevent deleting currently logged-in account
        if (Auth::check() && Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.']);
        }

        // Prevent deleting a superadmin account
        if ($user->isSuperAdmin()) {
            return back()->withErrors(['error' => 'Akun Superadmin utama tidak dapat dihapus demi keamanan dan keutuhan sistem.']);
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('status', 'Akun "'.$userName.'" telah berhasil dihapus dari sistem.');
    }
}
