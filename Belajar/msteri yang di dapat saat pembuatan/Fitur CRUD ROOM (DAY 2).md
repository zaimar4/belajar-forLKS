## Room

Room menggunakan Struktur Folder `Route -> Controller -> Request -> Service` (ditambah `Resource` dan `Model`).  
Untuk error handling tidak perlu lagi menulis `try-catch` di setiap method controller karena sudah ditangani secara global di `bootstrap/app.php`.

---

### Alur Layer Code
1. **Route (`routes/api.php`)** : Menerima endpoint request dan meneruskan ke Controller (dengan middleware `auth:sanctum` & `role:admin` untuk create, update, show, delete).
2. **Request (`app/Http/Requests/RoomRequest.php`)** : Memvalidasi data input sebelum masuk ke Controller/Service.
3. **Controller (`app/Http/Controllers/RoomController.php`)** : Menerima request yang sudah tervalidasi, memanggil Service, lalu mengembalikan response JSON lewat `RoomResource`.
4. **Service (`app/Http/Services/RoomService.php`)** : Menjalankan logika bisnis dan query database menggunakan Model `Room`.
5. **Resource (`app/Http/Resources/RoomResource.php`)** : Mengatur format output JSON yang dikirim ke client.
6. **Model (`app/Models/Room.php`)** : Representasi tabel `rooms` dan mengatur `$fillable`.

---

### Pembuatan CRUD Room

#### - GetAll Rooms (`index`)
1. Buat route di file `routes/api.php`:
   `Route::get('/rooms', [RoomController::class, 'index']);`
2. Di Service Layer (`RoomService`), buat function `getAllRooms(int $perPage = 10, array $filters = []): LengthAwarePaginator`:
   1. Init query: `$query = Room::query();`
   2. Tambahkan filter pencarian dengan `$query->when(...)`:
      ```php
      $query->when($filters['search'] ?? null, function ($q, $search) {
          $q->where('name', 'like', "%{$search}%");
      });
      ```
      Jadi ketika ada query `?search=...`, lakukan filter `where('name', 'like', ...)`.
   3. Kembalikan hasil pagination:
      `return $query->latest()->paginate($perPage)->withQueryString();`
3. Di Controller (`RoomController`), inject `RoomService` di `__construct`:
   ```php
   public function __construct(
       protected RoomService $room_service
   ) {}
   ```
   Lalu di function `index(Request $request)`:
   - Ambil `per_page` (maksimal 100): `$perPage = min($request->integer('per_page', 10), 100);`
   - Ambil filter search: `$filters = $request->only(['search']);`
   - Panggil service: `$rooms = $this->room_service->getAllRooms($perPage, $filters);`
   - Kembalikan dengan `RoomResource::collection($rooms)->additional(['message' => 'Successfully get all rooms'])`.

---

#### - Create Room (`store`)
1. Buat route di dalam group `auth:sanctum` & `role:admin`:
   `Route::apiResource('rooms', RoomController::class)->except('index');`
2. Buat validasi di `RoomRequest` (`rules()`):
   - `name` : `['required', 'string', 'max:255']`
   - `capacity` : `['required', 'integer', 'min:1', 'max:65535']`
   - `status` : `['required', 'in:available,maintenance,closed']`
3. Di Service Layer (`RoomService`), buat function `createRoom(array $data): Room`:
   ```php
   return Room::create([
       'name'     => $data['name'],
       'capacity' => $data['capacity'],
       'status'   => $data['status'],
   ]);
   ```
4. Di Controller (`store(RoomRequest $request)`):
   - Ambil data tervalidasi dan kirim ke service:
     `$room = $this->room_service->createRoom($request->validated());`
   - Kembalikan response JSON dengan `new RoomResource($room)` dan status `201`.

---

#### - Show Room (`show`)
1. Buat function `getRoom(Room $room): Room` di `RoomService` dengan parameter `Room $room` (Route Model Binding berdasarkan `{room}` / id).
2. Kembalikan data `$room`: `return $room;`
3. Di Controller (`show(Room $room)`):
   - Panggil service: `$roomData = $this->room_service->getRoom($room);`
   - Kembalikan response JSON dengan `new RoomResource($roomData)`.

---

#### - Update Room (`update`)
1. Di `RoomRequest`, atur rule dinamis agar `PUT` wajib semua field dan `PATCH` boleh sebagian field saja:
   ```php
   $rule = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];
   ```
2. Di Service Layer (`RoomService`), buat function `updateRoom(Room $room, array $data): Room`:
   - Update data lewat model binding: `$room->update($data);`
   - Kembalikan data terbaru dari database: `return $room->fresh();`
3. Di Controller (`update(RoomRequest $request, Room $room)`):
   - Ambil input yang sudah tervalidasi lalu update via service:
     `$updatedRoom = $this->room_service->updateRoom($room, $request->validated());`
   - Kembalikan response JSON dengan `new RoomResource($updatedRoom)` dan status `200`.

---

#### - Delete Room (`destroy`)
1. Di Service Layer (`RoomService`), buat function `deleteRoom(Room $room): bool` dengan parameter `Room $room` (model binding).
2. Hapus data room: `return $room->delete();`
3. Di Controller (`destroy(Room $room)`):
   - Panggil service: `$this->room_service->deleteRoom($room);`
   - Kembalikan response JSON `'Successfully delete room'` dengan status `200`.

---

### Model Room (`app/Models/Room.php`)
Di sini kita definisikan `$fillable` sesuai kolom database pada tabel `rooms`:
- `name`
- `capacity`
- `status` (`available`, `maintenance`, `closed`)

### Resource Room (`app/Http/Resources/RoomResource.php`)
Mengatur kolom yang ditampilkan pada response JSON:
```php
return [
    'id'       => $this->id,
    'name'     => $this->name,
    'capacity' => $this->capacity,
    'status'   => $this->status,
];
```
