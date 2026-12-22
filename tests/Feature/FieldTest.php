<?php

namespace Tests\Feature;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class FieldTest extends TestCase
{
    #[Test]
    public function halaman_detail_martana_prime_dapat_ditampilkan()
    {
        $response = $this->get('/lapangan/martana-prime');

        $response->assertStatus(200);
        $response->assertViewIs('fields.prime');
    }

    #[Test]
    public function halaman_detail_martana_arena_dapat_ditampilkan()
    {
        $response = $this->get('/lapangan/martana-arena');

        $response->assertStatus(200);
        $response->assertViewIs('fields.arena');
    }
}
