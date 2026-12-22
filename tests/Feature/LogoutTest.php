<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use PHPUnit\Framework\Attributes\Test;

class LogoutTest extends TestCase
{
    #[Test]
    public function pelanggan_dapat_logout()
    {
        $user = new User();

        $response = $this->actingAs($user, 'web')
                         ->post('/logout');

        $response->assertRedirect('/');

        $response->assertSessionHas(
            'success',
            'Kamu berhasil logout.'
        );

        $this->assertGuest('web');
    }
}
