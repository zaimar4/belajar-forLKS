## Auth

Untuk kemudahan dan kesederhanaan, fitur Auth hanya dipisah menjadi tiga file: `LoginRequest`, `RegisterRequest`, dan `AuthenticationController` (tanpa Service).

### File yang Digunakan
- **`LoginRequest`** : Untuk validasi data yang masuk dari form Login.
- **`RegisterRequest`** : Untuk validasi data yang masuk dari form Register.
- **`AuthenticationController`** : Berisi fungsi `Register`, `Login`, dan `Logout`.

---

### Fungsi di `AuthenticationController`

#### - Register
1. Ambil data yang sudah divalidasi:
   ```php
   $validatedData = $request->validated();
   ```
2. Create data user dan simpan ke variabel `$user`:
   ```php
   $user = User::create([
       'name'     => $validatedData['name'],
       'email'    => $validatedData['email'],
       'password' => Hash::make($validatedData['password']),
   ]);
   ```
3. Generate token langsung:
   ```php
   $token = $user->createToken('auth_token')->plainTextToken;
   ```
4. Return `response()->json(...)`:
   ```php
   return response()->json([
       'message' => 'User created successfully',
       'data'    => [
           'user'       => new UserResource($user),
           'token'      => $token,
           'token_type' => 'Bearer',
       ],
   ], 200);
   ```

> **Catatan `UserResource` & Token:**
> - Buat resource dengan command `php artisan make:resource UserResource`.
> - Atur output di `toArray()`:
>   ```php
>   return [
>       'id'    => $this->id,
>       'name'  => $this->name,
>       'email' => $this->email,
>   ];
>   ```
> - Expired token dapat dikonfigurasi di `config/sanctum.php` pada bagian `expiration`.

---

#### - Login
1. Ambil data input yang sudah divalidasi, lalu cari user berdasarkan email:
   ```php
   $validatedData = $request->validated();
   $user = User::where('email', $validatedData['email'])->first();
   ```
2. Validasi keberadaan user dan kecocokan password:
   ```php
   if (! $user || ! Hash::check($validatedData['password'], $user->password)) {
       return response()->json([
           'message' => 'Email or Password wrong',
       ], 401);
   }
   ```
3. Buat token:
   ```php
   $token = $user->createToken('auth_token')->plainTextToken;
   ```
4. Return JSON menggunakan `UserResource`, `message`, dan `token`.

---

#### - Logout
1. Ambil user yang sedang login via `$request->user()`.
2. Hapus token yang sedang dipakai dengan `currentAccessToken()->delete()`:
   ```php
   $request->user()->currentAccessToken()->delete();
   ```

---

## Movie

Movie menggunakan struktur folder `Request -> Service -> Controller -> Route`.

#### - GetAll Movies (`index`)
1. Buat route di file `routes/api.php`:
   `Route::get('/Movies', [MovieController::class, 'index']);`
2. Di Service Layer (`MovieService`), buat function `getAllMovie(int $perPage = 10, array $filters = []): LengthAwarePaginator`:
   1. Init query: `$query = Movie::query();`
   2. Tambahkan filter dengan `when`:
      ```php
      $query->when($filters['search'] ?? null, function ($q, $search) {
          $q->where('title', 'like', "%{$search}%");
      });
      ```
      Jadi ketika ada parameter `search`, lakukan query `where`.
   3. Kembalikan hasil pagination:
      `return $query->latest()->paginate($perPage)->withQueryString();`
3. Di Controller (`index`):
   Ubah pemanggilan service menjadi `getAllMovie($perPage, $request->only(['search']))`.

---

#### - Create Movie (`store`)
1. Validasi data di `MovieRequest`, lalu simpan data yang sudah divalidasi:
   `$validatedData = $request->validated();`
2. Inject `MovieService` di constructor controller:
   ```php
   public function __construct(
       protected MovieService $movie_service
   ) {}
   ```
   Lalu panggil service:
   `$movie = $this->movie_service->createMovie($validatedData);`
3. Return response JSON dengan `new MovieResource($movie)`.

---

#### - Update Movie (`update`)
1. Buat route resource di `routes/api.php` (menggunakan `Route::apiResource('movies', MovieController::class)->except('index')`).
2. Validasi juga di `MovieRequest` dengan dukungan method `PUT` / `PATCH`:
   ```php
   $rule = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];
   ```
3. Di Service Layer, buat function `updateMovie(Movie $movie, array $data): Movie`:
   - Update menggunakan model binding: `$movie->update($data);`
   - Kembalikan data terbaru yang sudah di-refresh: `return $movie->fresh();`
4. Di Controller (`update(MovieRequest $request, Movie $movie)`):
   - Ambil input data yang sudah divalidasi dan langsung update memakai model binding (`id`):
     `$updatedData = $this->movie_service->updateMovie($movie, $request->validated());`
   - Kembalikan response JSON.

---

#### - Show Movie (`show`)
1. Buat function `getMovie(Movie $movie): Movie` di Service dengan parameter `Movie $movie` untuk model binding (`id`).
2. Kembalikan data `$movie`: `return $movie;`
3. Di Controller (`show(Movie $movie)`):
   - Ambil data movie: `$movieData = $this->movie_service->getMovie($movie);`
   - Kembalikan dengan response JSON.

---

#### - Delete Movie (`destroy`)
1. Buat function `deleteMovie(Movie $movie): bool` di Service Layer dengan parameter model binding `Movie $movie`.
2. Hapus movie: `return $movie->delete();`
3. Di Controller (`destroy(Movie $movie)`):
   - Panggil service dengan parameter model binding:
     `$this->movie_service->deleteMovie($movie);`
   - Kembalikan response JSON.

---

### Model Movie (`app/Models/Movie.php`)
- Definisikan `$fillable` sesuai kolom database (`title`, `director`, `casts`, `release_date`, `budget`, `revenue`, `ratings`).
- Tambahkan function `casts()` untuk casting tipe data:
  - `'casts' => 'array'`
  - `'release_date' => 'date:d F Y'`

  ### CREATE SLUG MOVIE
  1. Use Function booted creating agar otomatis terbuat
 protected static funtion booted
 gunakan static method saat creating lansung buat slug pakai parm $movie untuk akses slug nya str::slug($moviename)
