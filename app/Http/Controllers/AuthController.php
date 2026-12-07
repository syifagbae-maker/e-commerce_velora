<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ==============================
    // LOGIN CUSTOMER
    // ==============================

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun kamu sedang dinonaktifkan.',
            ]);
        }

        // Halaman login customer hanya menerima role customer.
        if (!$user->role || $user->role->name !== 'customer') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan akun Customer. Silakan gunakan halaman login Admin.',
            ]);
        }

        $request->session()->regenerate();

        // Pastikan customer sudah memiliki alamat.
        $hasAddress = DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->exists();

        if (!$hasAddress) {
            return redirect()
                ->route('profile.address.create')
                ->with('warning', 'Lengkapi alamat pengiriman terlebih dahulu.');
        }

        return redirect()->intended(route('home'));
    }


    // ==============================
    // LOGIN ADMIN, STAFF, SUPER ADMIN
    // ==============================

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun kamu sedang dinonaktifkan.',
            ]);
        }

        if (
            !$user->role ||
            !in_array($user->role->name, ['super_admin', 'admin', 'staff'])
        ) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan akun Admin. Silakan login melalui website Customer.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }


    // ==============================
    // REGISTRASI CUSTOMER
    // ==============================

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi data akun dan alamat.
        $validated = $request->validate([
            // Data akun
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            // Data alamat pengiriman
            'recipient_name' => ['required', 'string', 'max:150'],
            'address_phone' => ['required', 'string', 'max:30'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'full_address' => ['required', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',

            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'address_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'city.required' => 'Kota atau kabupaten wajib diisi.',
            'district.required' => 'Kecamatan wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',
            'full_address.required' => 'Alamat lengkap wajib diisi.',
        ]);

        // Cari role customer.
        $customerRole = Role::where('name', 'customer')->first();

        if (!$customerRole) {
            throw ValidationException::withMessages([
                'email' => 'Role customer belum tersedia di database.',
            ]);
        }

        // Simpan akun dan alamat dalam satu transaksi.
        $user = DB::transaction(function () use (
            $validated,
            $customerRole
        ) {
            // Buat akun customer.
            $user = User::create([
                'role_id' => $customerRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            // Simpan alamat pertama sebagai alamat default.
            DB::table('user_addresses')->insert([
                'user_id' => $user->id,
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['address_phone'],
                'province' => $validated['province'],
                'city' => $validated['city'],
                'district' => $validated['district'],
                'postal_code' => $validated['postal_code'],
                'full_address' => $validated['full_address'],
                'is_default' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $user;
        });

        // Login otomatis setelah registrasi berhasil.
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Selamat datang di VELORA! Akun dan alamat pengiriman kamu berhasil dibuat.'
            );
    }


    // ==============================
    // LOGOUT
    // ==============================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
