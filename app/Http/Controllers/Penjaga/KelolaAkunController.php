<?php

namespace App\Http\Controllers\Penjaga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KelolaAkunController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = User::where('role', 'pelanggan');

        $totalPelanggan = (clone $baseQuery)->count();
        $totalAktif = (clone $baseQuery)->where('is_active', true)->count();
        $totalNonaktif = (clone $baseQuery)->where('is_active', false)->count();

        $query = User::where('role', 'pelanggan');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('penjaga.kelola-akun.index', compact(
            'users',
            'totalPelanggan',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    /**
     * Penjaga membuat akun pelanggan untuk pelanggan yang membutuhkan bantuan.
     * Password sementara dibuat sistem dan harus disampaikan secara langsung
     * kepada pelanggan melalui kanal yang aman.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^08[0-9]{10}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'phone.regex' => 'Nomor HP harus diawali 08 dan berjumlah 12 digit.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        return redirect()->route('penjaga.kelola-akun')
            ->with('success', 'Akun pelanggan berhasil dibuat. Sampaikan email dan password sementara kepada pelanggan secara langsung.');
    }
    public function destroy($id)
    {
        $user = User::where('role', 'pelanggan')->findOrFail($id);

        try {
            DB::transaction(function () use ($user) {
                // Jangan hapus akun yang masih memiliki riwayat booking.
                if ($user->bookings()->exists()) {
                    throw new \RuntimeException(
                        'Akun tidak dapat dihapus karena masih memiliki riwayat booking.'
                    );
                }

                $user->delete();
            });

            return redirect()
                ->route('penjaga.kelola-akun')
                ->with('success', 'Akun pelanggan berhasil dihapus.');

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            Log::error('Gagal menghapus akun pelanggan: '.$e->getMessage());

            return back()->with(
                'error',
                'Akun gagal dihapus. Silakan periksa data terkait.'
            );
        }
    }
}
