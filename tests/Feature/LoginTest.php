<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    private User $pelanggan;

    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan database testing terpisah.
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame('sqlite', config('database.connections.sqlite.driver'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));

        $migration = require database_path(
            'migrations/0001_01_01_000000_create_users_table.php'
        );
        $migration->up();

        $migration = require database_path(
            'migrations/2026_11_03_094035_add_phone_to_users_table.php'
        );
        $migration->up();

        // Membuat akun pelanggan khusus untuk pengujian.
        $this->pelanggan = User::create([
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@example.com',
            'phone' => '081234567890',
            'password' => Hash::make('Password123'),
        ]);
    }

    // TC-LOG-001: Login dengan data valid.
    public function test_tc_log_001_login_valid(): void
    {
        $response = $this->post('/login', [
            'email' => 'pelanggan@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('success', 'Login berhasil!');

        $this->assertAuthenticatedAs($this->pelanggan, 'web');
    }

    // TC-LOG-002: Password salah.
    public function test_tc_log_002_password_salah(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'pelanggan@example.com',
            'password' => 'PasswordSalah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);

        $this->assertGuest('web');
    }

    // TC-LOG-003: Email belum terdaftar.
    public function test_tc_log_003_email_belum_terdaftar(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'tidakterdaftar@example.com',
            'password' => 'Password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau password salah.',
        ]);

        $this->assertGuest('web');
    }

    // TC-LOG-004: Email dan password kosong.
    public function test_tc_log_004_kolom_kosong(): void
    {
        $response = $this->post('/login', []);

        $response->assertSessionHasErrors([
            'email', 'password'
        ]);

        $this->assertGuest('web');
    }

    // TC-LOG-005: Format email tidak valid.
    public function test_tc_log_005_email_tidak_valid(): void
    {
        $response = $this->post('/login', [
            'email' => 'emailtidakvalid',
            'password' => 'Password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }

    // TC-LOG-006: Password kosong.
    public function test_tc_log_006_password_kosong(): void
    {
        $response = $this->post('/login', [
            'email' => 'pelanggan@example.com',
            'password' => '',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest('web');
    }
        // TC-AUTH-001: Halaman registrasi dapat ditampilkan.
    public function test_halaman_registrasi_dapat_ditampilkan(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    // TC-AUTH-002: Halaman login dapat ditampilkan.
    public function test_halaman_login_dapat_ditampilkan(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }
}