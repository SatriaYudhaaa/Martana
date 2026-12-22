<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use PHPUnit\Framework\Attributes\Test;

class BookingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Membuat database khusus pengujian
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('courts');
        Schema::dropIfExists('users');

        // Tabel users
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

        // Tabel courts
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price_per_hour', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabel bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('court_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->string('field')->default('');
            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedTinyInteger('duration_hours');
            $table->unsignedInteger('total_price');
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->string('proof_transfer')->nullable();
            $table->timestamps();
        });
    }

    // Membuat pelanggan untuk pengujian
    private function buatPelanggan($nomor)
    {
        return User::create([
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan' . $nomor . '@test.com',
            'phone' => '0812345678' . str_pad(
                $nomor,
                2,
                '0',
                STR_PAD_LEFT
            ),
            'password' => bcrypt('password'),
        ]);
    }

    // Membuat lapangan untuk pengujian
    private function buatLapangan()
    {
        return DB::table('courts')->insertGetId([
            'name' => 'Martana Prime',
            'price_per_hour' => 100000,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    #[Test]
    public function halaman_booking_dapat_ditampilkan()
    {
        $user = $this->buatPelanggan(1);

        $response = $this->actingAs($user, 'web')
            ->get(route('booking.index'));

        $response->assertStatus(200);
        $response->assertViewIs('booking.index');
    }

    #[Test]
    public function halaman_booking_menggunakan_tanggal_hari_ini_jika_tanggal_tidak_valid()
    {
        $user = $this->buatPelanggan(2);

        $response = $this->actingAs($user, 'web')
            ->get(route('booking.index', [
                'tanggal' => 'tanggal-salah',
            ]));

        $response->assertStatus(200);

        $response->assertViewHas(
            'tanggal',
            now()->toDateString()
        );
    }

    #[Test]
    public function booking_ditolak_jika_data_tidak_lengkap()
    {
        $user = $this->buatPelanggan(3);

        $response = $this->actingAs($user, 'web')
            ->post(route('booking.store'), []);

        $response->assertSessionHasErrors([
            'court_id',
            'booking_date',
            'start_time',
            'end_time',
        ]);
    }

    #[Test]
    public function booking_ditolak_jika_jadwal_sudah_dipesan()
    {
        $user = $this->buatPelanggan(4);

        $courtId = $this->buatLapangan();

        // Membuat booking yang sudah ada
        DB::table('bookings')->insert([
            'court_id' => $courtId,
            'user_id' => $user->id,
            'customer_name' => 'Pelanggan Lain',
            'phone' => '081234567890',
            'field' => 'Martana Prime',
            'booking_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Mencoba memesan jadwal yang bertabrakan
        $response = $this->actingAs($user, 'web')
            ->post(route('booking.store'), [
                'court_id' => $courtId,
                'booking_date' => now()->toDateString(),
                'start_time' => '09:30',
                'end_time' => '10:30',
            ]);

        $response->assertSessionHasErrors('start_time');
    }

    #[Test]
    public function booking_berhasil_disimpan_dan_mengarahkan_ke_pembayaran()
    {
        $user = $this->buatPelanggan(5);

        $courtId = $this->buatLapangan();

        $response = $this->actingAs($user, 'web')
            ->post(route('booking.store'), [
                'court_id' => $courtId,
                'booking_date' => now()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
            ]);

        $booking = DB::table('bookings')->first();

        $this->assertNotNull($booking);

        $response->assertRedirect(
            route('payment.show', $booking->id)
        );

        $this->assertDatabaseHas('bookings', [
            'court_id' => $courtId,
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'phone' => $user->phone,
            'duration_hours' => 2,
            'total_price' => 200000,
            'status' => 'pending',
        ]);
    }

    #[Test]
    public function booking_mengalihkan_ke_login_jika_pengguna_belum_login()
    {
        Auth::guard('web')->logout();

        $controller = new BookingController();

        $request = Request::create('/booking', 'POST', []);

        $response = $controller->store($request);

        $this->assertEquals(
            route('login'),
            $response->getTargetUrl()
        );
    }
}
