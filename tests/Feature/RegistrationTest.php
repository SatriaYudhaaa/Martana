<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Memastikan pengujian tidak menggunakan database asli.
        $this->assertSame('testing', app()->environment());
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame('sqlite', config('database.connections.sqlite.driver'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertEmpty(config('database.connections.sqlite.url'));

        // Menyiapkan tabel pelanggan pada database sementara.
        $migration = require database_path(
            'migrations/0001_01_01_000000_create_users_table.php'
        );
        $migration->up();

        $migration = require database_path(
            'migrations/2026_11_03_094035_add_phone_to_users_table.php'
        );
        $migration->up();
    }

    private function validData(): array
    {
        return [
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@example.com',
            'phone' => '081234567890',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ];
    }

    // TC-REG-001 / TC-44: Registrasi dengan data valid.
    public function test_tc_reg_001_registrasi_valid(): void
    {
        $data = $this->validData();

        $response = $this->post('/register', $data);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        $user = User::where('email', $data['email'])->first();

        $this->assertTrue(
            Hash::check($data['password'], $user->password)
        );
    }

    // TC-REG-002 / TC-45: Seluruh kolom kosong.
    public function test_tc_reg_002_kolom_kosong(): void
    {
        $response = $this->post('/register', []);

        $response->assertSessionHasErrors([
            'name', 'email', 'phone', 'password'
        ]);

        $this->assertDatabaseCount('users', 0);
    }

    // TC-REG-003 / TC-46: Format email tidak valid.
    public function test_tc_reg_003_email_tidak_valid(): void
    {
        $data = $this->validData();
        $data['email'] = 'emailtidakvalid';

        $response = $this->post('/register', $data);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 0);
    }

    // TC-REG-004 / TC-47: Nomor HP tidak valid.
    public function test_tc_reg_004_nomor_hp_tidak_valid(): void
    {
        $data = $this->validData();
        $data['phone'] = '08123456789';

        $response = $this->post('/register', $data);

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 0);
    }

    // TC-REG-005 / TC-48: Password kurang dari 8 karakter.
    public function test_tc_reg_005_password_kurang_dari_8(): void
    {
        $data = $this->validData();
        $data['password'] = 'Abcd123';
        $data['password_confirmation'] = 'Abcd123';

        $response = $this->post('/register', $data);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    // TC-REG-006 / TC-49: Konfirmasi password berbeda.
    public function test_tc_reg_006_konfirmasi_password_salah(): void
    {
        $data = $this->validData();
        $data['password_confirmation'] = 'Password456';

        $response = $this->post('/register', $data);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 0);
    }

    // TC-REG-007 / TC-50: Email sudah terdaftar.
    public function test_tc_reg_007_email_sudah_terdaftar(): void
    {
        User::create([
            'name' => 'Pelanggan Lama',
            'email' => 'pelanggan@example.com',
            'phone' => '081234567891',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post('/register', $this->validData());

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
    }

    // TC-REG-008 / TC-51: Nomor HP sudah terdaftar.
    public function test_tc_reg_008_nomor_hp_sudah_terdaftar(): void
    {
        User::create([
            'name' => 'Pelanggan Lama',
            'email' => 'lama@example.com',
            'phone' => '081234567890',
            'password' => Hash::make('Password123'),
        ]);

        $response = $this->post('/register', $this->validData());

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 1);
    }
        // TC-REG-009: BVA password tepat 8 karakter.
    public function test_tc_reg_009_password_tepat_8(): void
    {
        $data = $this->validData();
        $data['password'] = 'Abcd1234';
        $data['password_confirmation'] = 'Abcd1234';

        $response = $this->post('/register', $data);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
        ]);
    }

    // TC-REG-010: BVA password 9 karakter.
    public function test_tc_reg_010_password_9_karakter(): void
    {
        $data = $this->validData();
        $data['password'] = 'Abcd12345';
        $data['password_confirmation'] = 'Abcd12345';

        $response = $this->post('/register', $data);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => $data['email'],
        ]);
    }

    // TC-REG-011: BVA nomor HP 13 digit.
    public function test_tc_reg_011_nomor_hp_13_digit(): void
    {
        $data = $this->validData();
        $data['phone'] = '0812345678901';

        $response = $this->post('/register', $data);

        $response->assertSessionHasErrors('phone');
        $this->assertDatabaseCount('users', 0);
    }
}