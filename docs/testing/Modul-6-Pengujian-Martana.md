# Laporan Rancangan Pengujian Modul 6 — MARTANA

> Dokumen ini menerapkan teknik pada laporan praktikum sementara Modul 6 (ECP, BVA, ECP+BVA dua masukan, dan Basis Path) ke kode aplikasi MARTANA.
>
> **Status:** rancangan test case. Kolom hasil aktual dan status PASS/FAIL harus diisi setelah pengujian dijalankan di aplikasi. Dokumen ini tidak menyatakan test telah dieksekusi.

## 1. Ruang lingkup dan sumber kode

Pengujian dirancang berdasarkan branch `main` repository [SatriaYudhaaa/Martana](https://github.com/SatriaYudhaaa/Martana).

| Modul | Dasar implementasi | Fokus pengujian |
|---|---|---|
| Registrasi pelanggan | [AuthController.php](https://github.com/SatriaYudhaaa/Martana/blob/main/app/Http/Controllers/AuthController.php) | Validasi nomor HP |
| Booking pelanggan | [BookingController.php](https://github.com/SatriaYudhaaa/Martana/blob/main/app/Http/Controllers/BookingController.php) | Tanggal, jam mulai, jam selesai, jadwal bentrok |
| Login Owner/Penjaga | [AdminAuthController.php](https://github.com/SatriaYudhaaa/Martana/blob/main/app/Http/Controllers/AdminAuthController.php) | Autentikasi dan percabangan role |
| Pembatasan role | [RoleMiddleware.php](https://github.com/SatriaYudhaaa/Martana/blob/main/app/Http/Middleware/RoleMiddleware.php) | Akses sesuai role |

### Aturan yang ditemukan pada kode

1. Nomor HP pelanggan divalidasi dengan regex `/^08[0-9]{10}$/`: harus diawali `08` dan diikuti 10 digit angka (total 12 digit).
2. Booking pelanggan memvalidasi `booking_date` dengan `after_or_equal:today`, `start_time` dan `end_time` memakai format `H:i`, serta `end_time` harus `after:start_time`.
3. Booking pelanggan memeriksa bentrok pada lapangan dan tanggal yang sama untuk booking berstatus `pending` atau `confirmed`.
4. Login pengelola memeriksa hasil `Auth::guard('admin')->attempt()`, kemudian membedakan role `owner` dan `penjaga`. Role selain keduanya masuk ke jalur penolakan role.

## 2. Persiapan pengujian

- Gunakan environment pengujian dan akun dummy, bukan akun/data produksi.
- Pastikan aplikasi dapat dibuka, database terhubung, dan tabel yang dibutuhkan sudah tersedia.
- Untuk registrasi, gunakan email unik pada setiap percobaan agar kegagalan tidak disebabkan email duplikat.
- Untuk booking, gunakan lapangan aktif dan tanggal yang memenuhi prasyarat.
- Untuk test jadwal kosong, pastikan tidak ada booking `pending` atau `confirmed` yang bertabrakan.
- Jangan menjalankan `migrate:fresh`, menghapus tabel, atau menghapus transaksi asli hanya untuk menyiapkan test.
- Ambil screenshot hasil aktual dan catat waktu/pengguna yang menjalankan test.

### Format hasil

| Kolom | Isi |
|---|---|
| Hasil yang diharapkan | Perilaku yang seharusnya menurut aturan kode |
| Hasil aktual | Perilaku yang benar-benar terlihat saat test dijalankan |
| Status | PASS jika sesuai, FAIL jika tidak sesuai, BLOCKED jika terhalang |
| Bukti | Nama file screenshot atau catatan pemeriksaan database |

## 3. Latihan 1 — ECP validasi nomor HP registrasi

**Fitur:** registrasi pelanggan.

**Aturan kode:** `phone` wajib diisi dan harus cocok dengan `/^08[0-9]{10}$/`.

### 3.1 Kelas ekuivalen

| ID kelas | Kelas ekuivalen | Jenis |
|---|---|---|
| EC1 | Diawali 08 dan diikuti tepat 10 digit angka (12 digit total) | Valid |
| EC2 | Diawali 08 tetapi jumlah digit kurang dari 12 | Invalid |
| EC3 | Diawali 08 tetapi jumlah digit lebih dari 12 | Invalid |
| EC4 | Jumlah digit 12 tetapi tidak diawali 08 | Invalid |
| EC5 | Mengandung huruf atau karakter non-digit | Invalid |
| EC6 | Kosong | Invalid |

### 3.2 Test case ECP

Prasyarat untuk setiap test: nama, email unik, password, dan konfirmasi password lain sudah valid.

| TC | Input nomor HP | Kelas | Hasil yang diharapkan |
|---|---|---|---|
| ECP-REG-01 | `081234567890` | EC1 | Diterima; akun dibuat dan diarahkan ke halaman login dengan pesan berhasil |
| ECP-REG-02 | `08123456789` | EC2 | Ditolak; validasi nomor HP ditampilkan |
| ECP-REG-03 | `0812345678901` | EC3 | Ditolak; validasi nomor HP ditampilkan |
| ECP-REG-04 | `071234567890` | EC4 | Ditolak; validasi nomor HP ditampilkan |
| ECP-REG-05 | `08A234567890` | EC5 | Ditolak; validasi nomor HP ditampilkan |
| ECP-REG-06 | Kosong | EC6 | Ditolak; pesan nomor HP wajib diisi |

## 4. Latihan 2 — BVA batas panjang nomor HP

Batas valid menurut regex adalah tepat **12 digit**. Nilai di sekitar batas dipakai untuk menguji perilaku pada batas bawah, nilai batas, dan batas atas.

| TC | Input nomor HP | Jumlah digit | Posisi batas | Hasil yang diharapkan |
|---|---|---:|---|---|
| BVA-PHONE-01 | `08123456789` | 11 | Di bawah batas | Ditolak |
| BVA-PHONE-02 | `081234567890` | 12 | Tepat pada batas | Diterima |
| BVA-PHONE-03 | `0812345678901` | 13 | Di atas batas | Ditolak |

**Catatan:** ketiga nilai tetap diawali `08` agar pengujian ini berfokus pada panjang input, bukan pada kesalahan prefix.

## 5. Latihan 3 — ECP + BVA dua masukan pada booking

**Fitur:** booking pelanggan, dua masukan yang diuji adalah `start_time` dan `end_time`.

**Aturan kode:** kedua jam wajib berformat `H:i`; `end_time` harus lebih besar daripada `start_time`. Sistem juga memeriksa apakah interval waktu bertabrakan dengan booking aktif.

### 5.1 Kelas ekuivalen

| ID kelas | Kondisi dua masukan | Jenis |
|---|---|---|
| EC-TIME-1 | Format kedua jam valid dan jam selesai setelah jam mulai | Valid untuk aturan urutan jam |
| EC-TIME-2 | Jam selesai sama dengan jam mulai | Invalid |
| EC-TIME-3 | Jam selesai sebelum jam mulai | Invalid |
| EC-TIME-4 | Salah satu jam tidak mengikuti format `H:i` | Invalid |
| EC-TIME-5 | Rentang jam bertabrakan dengan booking lain pada lapangan dan tanggal yang sama | Invalid |

### 5.2 Test case ECP + BVA

Prasyarat: pelanggan sudah login, lapangan aktif, tanggal booking valid, dan untuk test positif jadwal tersedia.

| TC | Jam mulai | Jam selesai | Kelas/teknik | Hasil yang diharapkan |
|---|---|---|---|---|
| TIME-01 | `18:00` | `17:59` | BVA, sebelum batas | Ditolak karena jam selesai sebelum jam mulai |
| TIME-02 | `18:00` | `18:00` | BVA, tepat sama | Ditolak karena jam selesai tidak lebih besar |
| TIME-03 | `18:00` | `18:01` | BVA, nilai valid terdekat | Lolos aturan urutan jam; hasil akhir tetap bergantung pada ketersediaan jadwal |
| TIME-04 | `18:00` | `19:00` | EC-TIME-1 | Lolos aturan urutan jam; booking diharapkan tersimpan jika jadwal kosong |
| TIME-05 | `18:0` | `19:00` | EC-TIME-4 | Ditolak karena format jam mulai tidak valid |
| TIME-06 | `18:30` | `19:30` | EC-TIME-5 | Ditolak jika ada booking aktif `18:00–19:00` di lapangan/tanggal yang sama |
| TIME-07 | `19:00` | `20:00` | EC-TIME-1, batas interval bersebelahan | Tidak dianggap bentrok dengan booking `18:00–19:00`; booking dapat dibuat jika slot berikutnya kosong |

### 5.3 Catatan temuan untuk evaluasi

Pada controller booking pelanggan, validasi yang terlihat memastikan `end_time > start_time`, tetapi tidak memaksa durasi kelipatan satu jam. Sebaliknya, controller booking penjaga memiliki pemeriksaan durasi kelipatan 60 menit. Karena itu, test `TIME-03` penting untuk memperlihatkan perilaku implementasi saat ini. Jika aturan bisnis Martana mengharuskan minimal satu jam atau kelipatan satu jam, perbedaan ini perlu dicatat sebagai temuan/bug dan dikonfirmasi kepada pemilik kebutuhan sistem.

## 6. Latihan 4 — Basis Path login Owner/Penjaga

**Fungsi yang diuji:** method `login()` pada [AdminAuthController.php](https://github.com/SatriaYudhaaa/Martana/blob/main/app/Http/Controllers/AdminAuthController.php).

### 6.1 Alur logika

Setelah data login lolos validasi request, controller menjalankan langkah berikut:

1. Memeriksa apakah `Auth::guard('admin')->attempt()` berhasil.
2. Jika berhasil, session diregenerasi dan data admin diambil.
3. Jika role adalah `owner`, pengguna diarahkan ke dashboard Owner.
4. Jika bukan Owner, controller memeriksa apakah role adalah `penjaga`.
5. Jika role adalah Penjaga, pengguna diarahkan ke dashboard Penjaga.
6. Jika role bukan keduanya, guard admin di-logout, session diinvalidasi, token diregenerasi, lalu pesan role tidak dikenali ditampilkan.
7. Jika autentikasi gagal, pesan email atau password salah ditampilkan.

### 6.2 Control Flow Graph (CFG)

CFG berikut menghitung percabangan eksplisit setelah validasi request berhasil.

```mermaid
flowchart TD
    A["1. Kredensial tervalidasi"] --> B{"2. attempt berhasil?"}
    B -- "Tidak" --> J["10. Login gagal"]
    B -- "Ya" --> C["3. Regenerasi session dan ambil admin"]
    C --> D{"4. role == owner?"}
    D -- "Ya" --> E["5. Redirect dashboard Owner"]
    D -- "Tidak" --> F{"6. role == penjaga?"}
    F -- "Ya" --> G["7. Redirect dashboard Penjaga"]
    F -- "Tidak" --> H["8. Logout dan invalidasi session"]
    H --> I["9. Role tidak dikenali"]
    E --> K["11. Selesai"]
    G --> K
    I --> K
    J --> K
```

### 6.3 Cyclomatic Complexity

Jumlah node (`N`) = 11.

Jumlah edge (`E`) = 13.

Jumlah predicate node (`P`) = 3, yaitu:
- Node 2: autentikasi berhasil?
- Node 4: role Owner?
- Node 6: role Penjaga?

Perhitungan:

- `V(G) = E - N + 2 = 13 - 11 + 2 = 4`
- `V(G) = P + 1 = 3 + 1 = 4`

Jadi, **Cyclomatic Complexity = 4**, sehingga dibutuhkan empat independent path untuk mencakup seluruh cabang keputusan eksplisit pada fungsi tersebut.

**Batas perhitungan:** kegagalan validasi request Laravel (misalnya email kosong atau format email salah) tidak dimasukkan ke CFG ini karena diagram berfokus pada percabangan eksplisit setelah `$request->validate()` berhasil. Validasi input diuji terpisah melalui test case.

### 6.4 Independent path

| Path | Jalur node | Kondisi |
|---|---|---|
| P1 | 1–2–10–11 | Autentikasi gagal |
| P2 | 1–2–3–4–5–11 | Autentikasi berhasil, role Owner |
| P3 | 1–2–3–4–6–7–11 | Autentikasi berhasil, role Penjaga |
| P4 | 1–2–3–4–6–8–9–11 | Autentikasi berhasil, role bukan Owner maupun Penjaga |

### 6.5 Test case Basis Path

| TC | Path | Kondisi akun/kredensial | Hasil yang diharapkan |
|---|---|---|---|
| BP-01 | P1 | Email terdaftar, password salah | Kembali ke halaman login dengan pesan email atau password salah |
| BP-02 | P2 | Kredensial akun Owner valid | Session diregenerasi dan diarahkan ke `owner.dashboard` |
| BP-03 | P3 | Kredensial akun Penjaga valid | Session diregenerasi dan diarahkan ke `penjaga.dashboard` |
| BP-04 | P4 | Autentikasi berhasil tetapi role bukan Owner/Penjaga | Guard admin logout, session diinvalidasi, pesan role tidak dikenali |

**Catatan pelaksanaan P4:** migration pembuatan tabel admin yang ditemukan pada branch fitur mendefinisikan role sebagai enum `owner` dan `penjaga`. Jika constraint tersebut digunakan di environment pengujian, role lain tidak dapat dibuat melalui registrasi normal. P4 dapat diuji dengan mock/stub pada automated test atau fixture terisolasi yang tidak mengubah data utama. Jangan mengubah role akun produksi untuk memaksakan jalur ini.

## 7. Pemeriksaan tambahan yang relevan

Temuan berikut bukan pengganti empat latihan di atas, tetapi layak dicatat saat pengujian integrasi:

1. Setelah pelanggan mengirim metode pembayaran/bukti transfer, status booking pada controller tetap `pending`; UI dapat membedakannya sebagai menunggu verifikasi berdasarkan apakah `payment_method` telah terisi.
2. Setelah penjaga mengonfirmasi pembayaran, kode memperbarui status booking menjadi `confirmed` dan membuat/memperbarui catatan pembayaran.
3. Controller booking pelanggan menghitung durasi dari selisih menit, sedangkan controller booking penjaga memvalidasi durasi dalam kelipatan satu jam. Perbedaan ini perlu dikonfirmasi terhadap aturan bisnis.
4. Pengujian file upload harus memeriksa bahwa file benar-benar dapat dibaca kembali dari aplikasi, bukan hanya bahwa record database tersimpan.

## 8. Rekap pelaksanaan pengujian

Isi tabel ini setelah setiap test dijalankan di aplikasi. Jangan mengisi PASS hanya berdasarkan expected result.

| Rentang test | Jumlah rancangan test | Hasil aktual |
|---|---:|---|
| ECP registrasi nomor HP | 6 | Belum diuji |
| BVA nomor HP | 3 | Belum diuji |
| ECP+BVA dua input booking | 7 | Belum diuji |
| Basis Path login pengelola | 4 | Belum diuji |
| **Total** | **20** | **Belum diuji** |

### Format catatan hasil aktual

Salin format berikut untuk setiap test yang dijalankan:

- **ID test:**
- **Tanggal/waktu pengujian:**
- **Akun/role:**
- **Langkah dan input:**
- **Hasil aktual:**
- **Status:** PASS / FAIL / BLOCKED
- **Bukti screenshot:**
- **Catatan bug (bila ada):**

## 9. Kesimpulan sementara

Berdasarkan pembacaan kode branch `main`, rancangan pengujian Modul 6 untuk MARTANA mencakup validasi nomor HP registrasi dengan ECP dan BVA, validasi dua masukan waktu booking dengan ECP+BVA, serta pengujian struktur percabangan login Owner/Penjaga menggunakan Basis Path.

Perhitungan Cyclomatic Complexity fungsi login pengelola menghasilkan nilai 4, sehingga terdapat empat independent path. Seluruh test case pada dokumen ini masih berstatus **belum diuji** sampai dilakukan eksekusi langsung pada aplikasi dan bukti aktual dicatat.
