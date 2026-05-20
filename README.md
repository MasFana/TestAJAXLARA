# FanaMD - Laravel Blog Prototype (Standard CRUD Branch)

![PHP Version](https://img.shields.io/badge/php-%5E8.3-blue)
![Laravel Version](https://img.shields.io/badge/laravel-%5E13.8-red)

**FanaMD** adalah prototipe aplikasi blog minimalis yang dibangun menggunakan Laravel 13. Cabang (**branch**) ini mendemonstrasikan implementasi **Standard Laravel CRUD** menggunakan request HTTP tradisional, tanpa AJAX, untuk perbandingan arsitektur.

---

## Analisis Perbandingan: Standard CRUD vs AJAX

Berikut adalah analisis mendalam mengenai perbedaan antara pendekatan Standard CRUD (di branch ini) dengan pendekatan AJAX (di branch master).

| Fitur | Standard CRUD (Branch ini) | AJAX CRUD (Branch Master) |
| :--- | :--- | :--- |
| **Alur Kontrol** | Request -> Controller -> Redirect -> Index | Request -> Controller -> JSON -> JS DOM |
| **User Experience** | Reload halaman di setiap aksi (Simpan/Hapus) | Pembaruan instan tanpa reload halaman |
| **Kompleksitas Frontend** | Sangat rendah (Murni Blade & HTML) | Tinggi (Membutuhkan JS untuk DOM & Fetch) |
| **Validasi Error** | Otomatis via Session (`$errors` & `old()`) | Manual; JS harus menangkap JSON & merender error |
| **Navigasi Edit** | Halaman terpisah (`edit.blade.php`) | Modal atau Form di halaman yang sama |
| **Maintenance** | Mudah; mengikuti konvensi Laravel "out-of-the-box" | Lebih sulit; harus sinkronisasi antara PHP & JS |

### Kapan Menggunakan Standard CRUD?
- Ketika SEO sangat penting (setiap halaman memiliki URL unik).
- Ketika ingin proses development yang cepat tanpa boilerplate JS.
- Untuk aplikasi yang tidak membutuhkan interaktivitas tinggi.

### Kapan Menggunakan AJAX?
- Untuk Dashboard atau aplikasi yang sering berinteraksi dengan data.
- Ketika ingin memberikan pengalaman pengguna yang lebih "lancar" (feel like SPA).
- Untuk mengurangi beban server karena hanya mengirim data JSON, bukan seluruh HTML.

---

## Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php    # Registrasi, login, & logout
│   │   └── PostController.php    # CRUD posts (Return Redirect/View)
│   └── Requests/
│       ├── StorePostRequest.php  # Aturan validasi tambah data
│       └── UpdatePostRequest.php # Aturan validasi ubah data
├── Models/
│   ├── User.php                  # Model pengguna dengan relasi posts()
│   └── Post.php                  # Model tulisan dengan relasi user()
database/
└── migrations/
    ├── 0001_01_01_000000_create_users_table.php # Tabel User & Sessions
    └── 2026_05_20_102057_create_posts_table.php # Tabel Posts
resources/
├── css/
│   └── app.css                   # Tailwind 4 Konfigurasi & Prose styling
└── views/
    ├── auth/
    │   ├── login.blade.php       # Form masuk
    │   └── register.blade.php    # Form daftar
    ├── layouts/
    │   └── app.blade.php         # Layout utama (Base HTML)
    ├── posts/
    │   ├── index.blade.php       # List artikel & Form Tambah
    │   ├── edit.blade.php        # Halaman ubah artikel (Traditional)
    │   └── show.blade.php        # Tampilan artikel lengkap (Markdown)
    └── home.blade.php            # Lini masa publik
routes/
└── web.php                       # Routing web utama
```

---

## Implementasi Controller (Standard CRUD)

Berbeda dengan versi AJAX yang mereturn `JsonResponse`, versi ini menggunakan `RedirectResponse`.

**File: `app/Http/Controllers/PostController.php`**
```php
<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Auth::user()->posts()->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        Auth::user()->posts()->create($request->validated());
        return redirect()->route('post.index')->with('success', 'Post created.');
    }

    public function edit(Post $post): View
    {
        abort_if($post->user_id !== Auth::id(), 403);
        return view('posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);
        $post->update($request->validated());
        return redirect()->route('post.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);
        $post->delete();
        return redirect()->route('post.index')->with('success', 'Post deleted.');
    }
}
```

---

## Frontend Logic (Standard Form)

Menggunakan direktif `@csrf` dan `@method` untuk menangani request HTTP.

**File: `resources/views/posts/index.blade.php`**
```html
<form action="{{ route('post.store') }}" method="POST">
    @csrf
    <input type="text" name="title" value="{{ old('title') }}">
    <textarea name="body">{{ old('body') }}</textarea>
    <button type="submit">Simpan</button>
</form>

{{-- Aksi Hapus menggunakan Form --}}
<form action="{{ route('post.destroy', $post) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
</form>
```

---

## Cara Menjalankan Project

1. Clone repositori dan pindah ke branch ini: `git checkout ui-no-ajax`.
2. Jalankan `composer install` dan `npm install`.
3. Jalankan `php artisan migrate`.
4. Jalankan `php artisan serve`.
