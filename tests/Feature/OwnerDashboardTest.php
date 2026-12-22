<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;

class OwnerDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('payments');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('courts');
        Schema::dropIfExists('users');
        Schema::dropIfExists('admins');

        // Tabel admins
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('role');
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel users
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 12)->nullable();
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
            $table->unsignedBigInteger('court_id')->nullable();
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
            $table->timestamps();
        });

        // Tabel payments
        $this->buatTabelPayments();

        // Mendukung fungsi TO_CHAR PostgreSQL di SQLite
        $pdo = DB::connection()->getPdo();

        if (method_exists($pdo, 'sqliteCreateFunction')) {
            $pdo->sqliteCreateFunction(
                'TO_CHAR',
                function ($tanggal, $format) {
                    if (!$tanggal) {
                        return null;
                    }

                    if ($format === 'YYYY-MM') {
                        return date('Y-m', strtotime($tanggal));
                    }

                    return $tanggal;
                },
                2
            );
        }
    }

    private function buatTabelPayments(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->decimal('total_pembayaran', 12, 2)->default(0);
            $table->date('tanggal_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    private function buatOwner()
    {
        return Admin::create([
            'name' => 'Owner Martana',
            'email' => 'owner@test.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);
    }

    private function buatPenjaga()
    {
        return Admin::create([
            'name' => 'Penjaga Test',
            'email' => 'penjaga@test.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'role' => 'penjaga',
        ]);
    }

    #[Test]
    public function owner_dapat_membuka_dashboard()
    {
        $owner = $this->buatOwner();

        $response = $this->actingAs($owner, 'admin')
            ->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('owner.dashboard');
    }

    #[Test]
    public function penjaga_tidak_dapat_membuka_dashboard_owner()
    {
        $penjaga = $this->buatPenjaga();

        $response = $this->actingAs($penjaga, 'admin')
            ->get(route('owner.dashboard'));

        $response->assertStatus(403);
    }

    #[Test]
    public function dashboard_menampilkan_statistik_aplikasi()
    {
        $owner = $this->buatOwner();

        // Membuat data lapangan
        $courtId = DB::table('courts')->insertGetId([
            'name' => 'Martana Prime',
            'price_per_hour' => 100000,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Membuat data pelanggan
        $userId = DB::table('users')->insertGetId([
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@test.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Membuat data booking
        DB::table('bookings')->insert([
            'court_id' => $courtId,
            'user_id' => $userId,
            'customer_name' => 'Pelanggan Test',
            'phone' => '081234567890',
            'field' => 'Martana Prime',
            'booking_date' => today()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'confirmed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Membuat data pembayaran terverifikasi
        DB::table('payments')->insert([
            'booking_id' => 1,
            'verified_at' => now(),
            'total_pembayaran' => 100000,
            'tanggal_pembayaran' => today()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Membuat data penjaga
        DB::table('admins')->insert([
            'name' => 'Penjaga Satu',
            'email' => 'penjaga2@test.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'role' => 'penjaga',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($owner, 'admin')
            ->get(route('owner.dashboard'));

        $response->assertStatus(200);

        $response->assertViewHas('totalBookings', 1);
        $response->assertViewHas('todayBookings', 1);
        $response->assertViewHas('totalCourts', 1);
        $response->assertViewHas('activeCourts', 1);
        $response->assertViewHas('totalGuards', 1);
        $response->assertViewHas('totalRevenue', 100000);

        $response->assertViewHas('chartLabels');
        $response->assertViewHas('chartValues');
        $response->assertViewHas('recentBookings');
    }
}
