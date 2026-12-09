# Materi Pembuatan Fitur Booking & Booking Seat (Day 5)

## 1. Perancangan Database & Relasi
1. **Menghapus `slug` dari `bookings`**:
   - `slug` hanya cocok untuk URL publik yang ramah SEO (seperti `/movies/avengers-endgame`).
   - `Booking` adalah data transaksi privat, sehingga cukup menggunakan `id` atau `booking_code`.
2. **Menambahkan `price` di `schedules`**:
   - Di bioskop, harga kursi dalam satu jadwal/studio umumnya sama (depan/tengah/belakang).
   - Menaruh kolom `price` (`unsignedInteger`) di `schedules` memudahkan perhitungan `total_payment` di backend.
3. **Relasi `booking__seats`**:
   - `user_id` tidak perlu disimpan lagi di `booking__seats` karena sudah ada di tabel `bookings`.
   - `booking__seats` cukup menyimpan `booking_id` (foreign key ke `bookings.id` dengan `cascadeOnDelete()`) dan `seat_id`.

---

## 2. Validasi Input (`BookingRequest`)
`FormRequest` bertugas memvalidasi **payload HTTP request** yang dikirim frontend, bukan cerminan kaku dari kolom satu tabel saja.

- `schedule_id`: wajib, integer, harus ada di tabel `schedules` (`exists:schedules,id`).
- `seat_ids`: wajib berupa `array` minimal 1 kursi (`min:1`), karena dalam 1 kali booking user bisa memesan lebih dari 1 kursi sekaligus.
- `seat_ids.*`: setiap item di dalam array harus `integer`, unik (`distinct`), dan ada di tabel `seats` (`exists:seats,id`).
- `status`: opsional (`nullable`), pilihan `pending`, `confirmed`, atau `cancelled`.
- **`user_id` & `total_payment` tidak divalidasi dari input**:
  - `user_id` diambil langsung dari user yang login (`Auth::user()->id`) agar tidak bisa dipalsukan.
  - `total_payment` dihitung langsung di backend agar aman dari manipulasi frontend.

---

## 3. Logika Bisnis & Transaksi (`BookingService::CreateBooking`)
Seluruh proses pembuatan booking dibungkus dalam `DB::transaction(...)` agar bersifat **atomik** (jika salah satu query gagal, semua perubahan dibatalkan otomatis).

### A. Validasi Anti Double-Booking
Sebelum membuat booking, sistem mengecek apakah kursi yang dipilih sudah dipakai di jadwal yang sama:
```php
$alreadyBooked = Booking_Seat::query()
    ->join('bookings', 'booking__seats.booking_id', '=', 'bookings.id')
    ->where('bookings.schedule_id', $schedule->id)
    ->where('bookings.status', '!=', 'cancelled')
    ->whereIn('booking__seats.seat_id', $data['seat_ids'])
    ->lockForUpdate()
    ->exists();

if ($alreadyBooked) {
    throw ValidationException::withMessages([
        'seat_ids' => ['Kursi yang dipilih sudah dibooking.'],
    ]);
}
```
- `join('bookings', ...)`: menggabungkan `booking__seats` dengan `bookings` untuk mengecek `schedule_id` dan `status`.
- `where('bookings.status', '!=', 'cancelled')`: booking yang dibatalkan tidak mengunci kursi.
- `lockForUpdate()`: mengunci baris selama transaksi berlangsung untuk mencegah *race condition* (2 user memesan kursi yang sama secara bersamaan).
- `ValidationException`: otomatis menghentikan transaksi (*rollback*) dan mengembalikan response `422 Unprocessable Entity` ke frontend.

### B. Hitung `total_payment` & Simpan `Booking`
```php
$totalPayment = count($data['seat_ids']) * $schedule->price;

$booking = Booking::create([
    'user_id'       => Auth::user()->id,
    'schedule_id'   => $schedule->id,
    'status'        => $data['status'] ?? 'pending',
    'total_payment' => $totalPayment,
]);
```

### C. Bulk Insert `Booking_Seat`
```php
$now = now();
$Bookedseats = [];

foreach ($data['seat_ids'] as $seatId) {
    $Bookedseats[] = [
        'booking_id' => $booking->id,
        'seat_id'    => $seatId,
        'created_at' => $now,
        'updated_at' => $now,
    ];
}

Booking_Seat::insert($Bookedseats);
```
- Gunakan `$Bookedseats[] = [...]` (tanda `[]` untuk *append*), **bukan** `$Bookedseats = [...]` yang akan menimpa data sebelumnya.
- `insert()` melakukan 1 kali query bulk (lebih cepat dari `create()` di dalam loop), sehingga `created_at` dan `updated_at` perlu diisi manual dengan `$now = now()`.

---

## 4. Controller & API Resource
- **`BookingController::store`**: pastikan memanggil `response()->json([...])`, bukan `response()->jsonp([...])` (karena `jsonp` mengharapkan parameter callback string).
- **`BookingResource`**: mengembalikan `id`, `booking_code`, `user_id`, `schedule_id`, `total_payment`, `status`, `created_at`, serta relasi opsional `schedule` (`Scheduleresource::make($this->whenLoaded('schedule'))`) dan `seats` (`$this->whenLoaded('seats')`).
