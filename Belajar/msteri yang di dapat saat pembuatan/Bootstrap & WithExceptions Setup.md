# Bootstrap & Global Exception Setup (`bootstrap/app.php`)

## 1. Apa itu `bootstrap/app.php`?
`bootstrap/app.php` adalah file inti yang pertama kali dijalankan saat aplikasi Laravel melakukan *booting* (baik saat menerima HTTP request maupun saat menjalankan perintah `php artisan`).

Di Laravel 11 & 12, file ini menjadi **pusat konfigurasi utama** aplikasi, menggantikan file-file lama di Laravel 10 seperti `app/Http/Kernel.php`, `app/Console/Kernel.php`, dan `app/Exceptions/Handler.php`.

---

## 2. Fungsi Bagian-Bagian di `bootstrap/app.php`

- **`Application::configure(basePath: dirname(__DIR__))`**  
  Menentukan direktori akar (*root*) aplikasi Laravel (`backend/`).
- **`->withRouting(...)`**  
  Mendaftarkan file rute aplikasi:
  - `web`: `routes/web.php`
  - `api`: `routes/api.php` (otomatis memakai prefix `/api`)
  - `commands`: `routes/console.php`
  - `health`: endpoint `/up` untuk cek status server.
- **`->withMiddleware(...)`**  
  Mendaftarkan middleware global, grup middleware, atau **alias** (contoh: `'role' => CheckRole::class`).
- **`->withExceptions(...)`**  
  Pusat pengaturan penanganan error/exception secara global.
- **`->create()`**  
  Membangun dan mengembalikan instance aplikasi Laravel.

---

## 3. Aturan Penulisan Kode di `bootstrap/app.php`

1. **Wajib `return ...->create()`** karena Laravel membutuhkan instance `Application` yang sudah terkonfigurasi.
2. **Menggunakan *method chaining*** (`Application::configure(...)->withRouting(...)->withMiddleware(...)->withExceptions(...)->create()`).
3. **Gunakan `use` import di bagian atas file** untuk semua class yang dipakai (seperti `Request`, `Throwable`, `ValidationException`, dll.) agar kode tetap bersih.
4. **Jangan menaruh logic berat / query database** langsung di file ini karena dijalankan setiap kali aplikasi *boot*.

---

## 4. Penjelasan `withExceptions` (Pengganti `try-catch` Berulang)

```php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
    );

    $exceptions->render(function (Throwable $e, Request $request) {
        if (! $request->is('api/*')) {
            return null;
        }

        if (
            $e instanceof ValidationException
            || $e instanceof AuthenticationException
            || $e instanceof HttpExceptionInterface
        ) {
            return null;
        }

        return response()->json([
            'message' => 'Server Error',
            'error'   => config('app.debug') ? $e->getMessage() : 'Server Error',
        ], 500);
    });
})
```

### Cara Kerja Alurnya:
1. **`shouldRenderJsonWhen(...)`**  
   Memastikan setiap error pada route `api/*` atau request yang meminta JSON selalu dibalas dalam format JSON (bukan halaman HTML).
2. **`$exceptions->render(...)`**  
   Menangkap semua `Throwable` (error/exception) yang **tidak di-`try-catch`** di controller atau service.
3. **`if (! $request->is('api/*')) { return null; }`**  
   Jika bukan route API, kembalikan `null` agar ditangani oleh handler web bawaan Laravel.
4. **Pengecualian `ValidationException`, `AuthenticationException`, `HttpExceptionInterface`**  
   Dikembalikan `null` agar error validasi (`422`), belum login (`401`), atau tidak ditemukan/akses ditolak (`404`/`403`) tetap memakai status code dan format bawaan Laravel, tidak tertimpa menjadi `500`.
5. **Fallback JSON `500`**  
   Untuk error tak terduga (misalnya error database atau bug kode), response langsung mengembalikan format:
   - `'message' => 'Server Error'`
   - `'error' => config('app.debug') ? $e->getMessage() : 'Server Error'` (menampilkan pesan detail error saat `APP_DEBUG=true` di `.env`, dan menyembunyikannya saat `APP_DEBUG=false`).
