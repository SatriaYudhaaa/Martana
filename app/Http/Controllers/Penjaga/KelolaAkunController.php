<?php

namespace App\Http\Controllers\Penjaga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class KelolaAkunController extends Controller
{
    
    /** Membuat akun pelanggan atas bantuan petugas penjaga. */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^08[0-9]{10}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email pelanggan wajib diisi.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'phone.required' => 'Nomor HP pelanggan wajib diisi.',
            'phone.regex' => 'Nomor HP harus diawali 08 dan berjumlah 12 digit.',
            'phone.unique' => 'Nomor HP tersebut sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        return redirect()
            ->route('penjaga.kelola-akun')
            ->with('success', 'Akun pelanggan berhasil dibuat. Sampaikan email dan password kepada pelanggan.');
    }

    public function index(Request $request)
    {
        // Query khusus akun pelanggan
        $baseQuery = User::where('role', 'pelanggan');

        // Statistik akun berdasarkan database
        $totalPelanggan = (clone $baseQuery)->count();

        $totalAktif = (clone $baseQuery)
            ->where('is_active', true)
            ->count();

        $totalNonaktif = (clone $baseQuery)
            ->where('is_active', false)
            ->count();

        // Query daftar pelanggan
        $query = User::where('role', 'pelanggan');

        // Pencarian nama atau email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        // Filter status akun
        if ($request->status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($request->status === 'nonaktif') {
            $query->where('is_active', false);
        }

        // Ambil data pelanggan
        $users = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penjaga.kelola-akun.index', compact(
            'users',
            'totalPelanggan',
            'totalAktif',
            'totalNonaktif'
        ));
    }
}
