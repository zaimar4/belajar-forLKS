## Seat

FUNSGI LOGIKA SEAT
1. Seat fitur table untuk data pembantu rooo
2. Insert data berapa banyak seat sesuai dari capacity room y=yang di insert
jadi code taruh di service nya room di bagian function create
1. menggunakan DB::transation(agar bisa melakukan banyak perintah query sekaliagus dan jika satu gagal maka operasi gagal semua)
code : 1. Di dalam db transantion kkita pertama create room dulu data dari comtroller yn sudh di validasi setealh itu kita init var $now dan $seat now untuk time dan $seat=[] untuk data seat lalu kita gunakan foor lop dengan iterasi ($i=1; $i<=$capacity){
 $seats = [
    'room-id' => $room->id,
    'seat_numer' => 'ST'. $i
 ]
}
Seat::insert($seats);
return $room

## schedule
untuk mengatur/membuat jadwal tayang film (menghubungkan `movie_id` dengan rentang waktu `start_date` sampai `end_date` serta status tayangnya).

### Alur & Konsep Penting
1. **Validasi (`ScheduleRequest`)**:
   - `movie_id`: wajib, integer, harus ada di tabel `movies` (`exists:movies,id`).
   - `schedule_name`: wajib, string, maks 255 karakter.
   - `status`: opsional (`nullable`), pilihan `coming_soon`, `ongoing`, `ended`.
   - `start_date` & `end_date`: wajib format `date` (bisa tanggal saja atau datetime seperti `2026-12-10 14:00:00`), dan `end_date` harus `after:start_date`.

2. **Service (`ScheduleService`)**:
   - `createSchedule($data)`: menyimpan data ke `Schedule::create(...)`. Jika `status` tidak dikirim di request, gunakan null coalescing (`$data['status'] ?? 'coming_soon'` atau `null`) agar tidak error `Undefined array key "status"`.
   - `getAllSchedule($perPage, $filters)`: menggunakan `Schedule::with('movie')` (*eager loading*) dan `when()` untuk filter `search` (mencari ke `schedule_name`, `schedule_code`, atau `movie.title` via `orWhereHas`).

3. **Model Event di `Schedule::booted()`**:
   - `static::saving`: mengisi `status` otomatis (`Coming Soon`, `On Going`, `Ended`) berdasarkan perbandingan `now()` dengan `start_date` dan `end_date` jika `status` masih kosong.
   - `static::creating`: mengisi `schedule_code` otomatis **sebelum** query `INSERT` dijalankan. (Jangan pakai `static::created`, karena `INSERT` sudah terlanjur jalan dan akan error `Field 'schedule_code' doesn't have a default value`).

4. **API Resource (`Scheduleresource`)**:
   - Gunakan `MovieResource::make($this->whenLoaded('movie'))` agar data `movie` tampil rapi sebagai object hanya ketika relasi `movie` sudah di-*eager load*.
