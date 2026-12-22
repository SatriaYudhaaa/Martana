<?php

namespace Tests\Feature;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class HomepageTest extends TestCase
{
    #[Test]
    public function halaman_homepage_dapat_ditampilkan()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MARTANA');
        $response->assertSee('PILIH LAPANGAN');
    }

    #[Test]
    public function homepage_menampilkan_informasi_fasilitas()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Fasilitas MARTANA');
        $response->assertSee('Lokasi');
    }
}
