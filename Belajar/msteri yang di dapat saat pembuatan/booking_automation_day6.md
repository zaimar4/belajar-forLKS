# Materi & Catatan Pengembangan Backend (Day 6)

## 1. Relasi Eloquent & Model
- **`Booking` (`app/Models/Booking.php`)**:
  - `user()` → `belongsTo(User::class)`
  - `schedule()` → `belongsTo(Schedule::class)`
  - `seat()` → `belongsToMany(Seat::class, 'booking__seats', 'booking_id', 'seat_id')`  
    *(Nama tabel pivot wajib ditulis eksplisit `'booking__seats'` karena default Laravel adalah `'booking_seat'`.)*
- **`Booking_Seat` (`app/Models/Booking_Seat.php`)**:
  - `$table = 'booking__seats';`
  - `$fillable = ['booking_id', 'seat_id'];`
  - Relasi `booking()` (`belongsTo(Booking::class)`) dan `seat()` (`belongsTo(Seat::class)`).
- **`Schedule` (`app/Models/Schedule.php`)**:
  - Ditambahkan kolom `room_id` (foreign key ke `rooms.id`) agar setiap jadwal terhubung ke studio/room tertentu.
  - Relasi `room()` → `belongsTo(Room::class)` dan `booking()` → `hasMany(Booking::class)`.

---

## 2. Custom Sorting di `BookingService::getUserBookings`
Mengurutkan daftar booking user berdasarkan prioritas status (`pending` → `complete` → `canceled`) menggunakan `orderByRaw`:
```php
->orderByRaw("
    CASE status
        WHEN 'pending' THEN 1
        WHEN 'complete' THEN 2
        WHEN 'canceled' THEN 3
        ELSE 4
    END
")
```
*(Catatan: di SQL `CASE`, tidak boleh ada koma `,` di antara klausa `WHEN`.)*

---

## 3. Otorisasi & Cancel Booking
- Pengecekan hak akses di `BookingService::CancelBooking`:
  ```php
  if ($booking->user_id !== $user->id && $user->role !== 'admin') {
      abort(403, 'Unauthorized');
  }
  ```
  - Menggunakan `&&` (bukan `||`) karena mengecek kondisi **penolakan (`!==`)**: hanya ditolak jika bukan pemilik **dan** bukan admin.
- ENUM `status` di tabel `bookings` menggunakan ejaan **`'canceled'`** (satu `l`).

---

## 4. Otomatisasi Status dengan Laravel Scheduler, Queue, & Job
- **Job (`app/Jobs/updateScheduleAndBookingStatus.php`)**:
  - Mencari `Schedule` yang `end_date <= now()` dan `status != 'Ended'`.
  - Mengubah status `Schedule` menjadi `'Ended'`, lalu mengubah `Booking` yang masih `'pending'` pada jadwal tersebut menjadi `'complete'`.
- **Scheduler (`routes/console.php`)**:
  - Menjadwalkan job secara berkala (misal `Schedule::job(new updateScheduleAndBookingStatus)->everyFiveMinutes();`).
- **Menjalankan di Local**:
  - Terminal 1: `php artisan queue:work` (restart worker setiap kali ada perubahan kode di Job).
  - Terminal 2: `php artisan schedule:work`.
- **Timezone**:
  - Ubah `'timezone' => 'Asia/Jakarta'` di `config/app.php` agar `now()` sesuai dengan waktu WIB (bukan UTC).

---

## 5. Cek Kursi Tersedia (`GET /schedules/{schedule}/seats`)
- Diletakkan di `ScheduleService::getScheduleSeats` & `ScheduleController::seats` karena ketersediaan kursi bergantung pada `schedule_id`.
- Query `Booking_Seat::query()->join('bookings', ...)` mengambil `seat_id` yang sudah dibooking (`status != 'canceled'`) pada jadwal tersebut, lalu mengembalikan daftar kursi dengan flag `'is_booked' => true/false`.

---

## 6. Fitur yang Belum Ditambahkan (Untuk Pengembangan Berikutnya)
1. **Filter Kursi per Room di `getScheduleSeats`**: menggunakan `Seat::where('room_id', $schedule->room_id)->get()` agar hanya menampilkan kursi milik studio jadwal tersebut (bukan `Seat::all()`).
2. **Validasi Room pada `seat_ids` saat Create Booking**: memastikan kursi yang dipilih user benar-benar berada di `room_id` milik `schedule` yang dipilih.
3. **Endpoint Detail (`show`)**: implementasi `GET /movies/{movie}` dan `GET /schedules/{schedule}` untuk halaman detail di frontend.
4. **Integrasi Pembayaran**: integrasi Payment Gateway (Midtrans/Xendit) atau upload bukti bayar sebelum status booking berubah menjadi `complete`.
5. **Automated Testing**: menulis Feature/Unit Test (`php artisan test`) untuk alur auth, booking, dan anti *double-booking*.
