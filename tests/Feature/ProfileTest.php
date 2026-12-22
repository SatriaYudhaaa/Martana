<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use PHPUnit\Framework\Attributes\Test;

class ProfileTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 12)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    #[Test]
    public function halaman_profile_dapat_ditampilkan()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
                         ->get('/profile');

        $response->assertStatus(200);
        $response->assertViewIs('profile.index');
    }

    #[Test]
    public function pelanggan_dapat_memperbarui_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
                         ->put('/profile', [
                             'name' => 'ASEP MARTANA',
                             'email' => 'asepmartana@example.com',
                             'phone' => '081234567891',
                         ]);

        $response->assertRedirect(route('profile.index'));

        $response->assertSessionHas(
            'success',
            'Profil berhasil diperbarui!'
        );

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'ASEP MARTANA',
            'email' => 'asepmartana@example.com',
            'phone' => '081234567891',
        ]);
    }

    #[Test]
    public function nomor_hp_tidak_valid_ditolak()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
                         ->put('/profile', [
                             'name' => 'ASEP',
                             'email' => $user->email,
                             'phone' => '123456',
                         ]);

        $response->assertSessionHasErrors('phone');
    }
}
