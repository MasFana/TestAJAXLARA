# FanaMD - Laravel Blog Prototype

![PHP Version](https://img.shields.io/badge/php-%5E8.3-blue)
![Laravel Version](https://img.shields.io/badge/laravel-%5E13.8-red)

**FanaMD** adalah prototipe aplikasi blog minimalis yang dibangun menggunakan Laravel 13. Proyek ini mendemonstrasikan integrasi sistem **AJAX CRUD** yang bersih, manajemen konten berbasis **Markdown**, dan desain brutalist menggunakan **Tailwind CSS 4**.

---

## Apa yang Dipelajari

- **Laravel 13 Essentials:** Struktur aplikasi terbaru dan konvensi routing.
- **Eloquent Relationships:** Relasi One-to-Many antara User dan Post.
- **AJAX + CSRF:** Operasi Create, Read, Update, Delete tanpa reload halaman menggunakan Fetch API yang dilindungi oleh perlindungan Cross-Site Request Forgery (CSRF).
- **Form Request Validation:** Memisahkan logika validasi ke kelas Request tersendiri.
- **JSON Response Pattern:** Pengembalian respons standar API dari Controller untuk diproses di frontend.
- **Markdown Rendering:** Integrasi marked.js untuk merender konten di sisi klien.
- **Tailwind 4 Styling:** Eksplorasi desain brutalist dengan konfigurasi baru Tailwind 4 (@theme, variables).

---

## Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php    # Registrasi, login, & logout
│   │   └── PostController.php    # CRUD posts (semua mutasi mereturn JSON)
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
public/
└── js/
    └── posts.js                  # Logika Fetch API untuk CRUD AJAX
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
    │   ├── index.blade.php       # Dasbor manajemen artikel (AJAX)
    │   └── show.blade.php        # Tampilan artikel lengkap (Markdown)
    └── home.blade.php            # Lini masa publik
routes/
└── web.php                       # Routing web utama
```

---

## Prasyarat

Sebelum memulai, pastikan sistem Anda memiliki:
- PHP >= 8.3
- Node.js & NPM
- Composer
- SQLite (dikonfigurasi sebagai default database)

---

## Langkah-Langkah Build (Code-Along)

Bagian ini memuat seluruh perintah artisan dan kode yang dibutuhkan untuk mereplika proyek ini dari awal.

### Step 1 — Migration Database

Menyiapkan tabel users untuk autentikasi dan posts untuk blog konten.

**Command:**
```bash
php artisan make:migration create_users_table
php artisan make:model Post -m
```

**File: `database/migrations/0001_01_01_000000_create_users_table.php`**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 20)->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
```

**File: `database/migrations/2026_05_20_102057_create_posts_table.php`**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('body');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
```

---

### Step 2 — Implementasi Model & Relasi

Mendefinisikan atribut fillable dan relasi One-to-Many.

**File: `app/Models/User.php`**
```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'password'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
```

**File: `app/Models/Post.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'body'])]
class Post extends Model
{
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
```

---

### Step 3 — Validasi dengan Form Request

Membuat kelas validasi khusus untuk request tambah dan ubah data.

**Command:**
```bash
php artisan make:request StorePostRequest
php artisan make:request UpdatePostRequest
```

**File: `app/Http/Requests/StorePostRequest.php`**
```php
<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'body' => 'required|string',
        ];
    }
}
```

**File: `app/Http/Requests/UpdatePostRequest.php`**
```php
<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'body' => 'required|string',
        ];
    }
}
```

---

### Step 4 — Implementasi Controller

Membuat controller untuk menangani autentikasi dan operasi CRUD.

**Command:**
```bash
php artisan make:controller AuthController
php artisan make:controller PostController
```

**File: `app/Http/Controllers/AuthController.php`**
```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function register(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        return redirect()->route('post.index');
    }

    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/post');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
```

**File: `app/Http/Controllers/PostController.php`**
```php
<?php
namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of all posts for the home feed.
     */
    public function feed(): View
    {
        $posts = Post::with('user')->latest()->get();
        return view('home', compact('posts'));
    }

    /**
     * Display a listing of the authenticated user's posts.
     */
    public function index(): View
    {
        $posts = Auth::user()->posts()->latest()->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Auth::user()->posts()->create($request->validated());

        return response()->json([
            'message' => 'Post created.',
            'post' => $post
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        $post->load('user');
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        return response()->json($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        $post->update($request->validated());

        return response()->json([
            'message' => 'Post updated.',
            'post' => $post
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post): JsonResponse
    {
        abort_if($post->user_id !== Auth::id(), 403);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted.'
        ]);
    }
}
```

---

### Step 5 — Routing & Konfigurasi Web

Mendaftarkan jalur akses aplikasi.

**File: `routes/web.php`**
```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'feed'])->name('home');
Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('post', PostController::class)->except(['create', 'show']);
});
```

---

### Step 6 — Frontend (Tailwind 4 & Blade)

Membangun antarmuka pengguna dengan desain brutalist.

**File: `resources/css/app.css`**
```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../**/*.blade.php';
@source '../**/*.js';

@theme {
    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji',
        'Segoe UI Symbol', 'Noto Color Emoji';

    --color-bg-base: #ffffff;
    --color-bg-surface: #fafafa;
    --color-border-custom: #000000;
    --color-accent: #000000;
    --color-text-primary: #000000;
    --color-text-muted: #666666;

    --radius-sm: 0;
    --radius-md: 0;
    --radius-lg: 0;
    --radius-xl: 0;
    --radius-2xl: 0;
}

@layer base {
    * {
        border-radius: 0 !important;
    }
    body {
        @apply bg-bg-base text-text-primary font-sans antialiased;
    }
}

@layer components {
    .prose {
        @apply leading-relaxed;
    }
    .prose h1, .prose h2, .prose h3 { @apply text-accent font-black mt-8 mb-4 uppercase tracking-tighter; }
    .prose h1 { @apply text-2xl; }
    .prose h2 { @apply text-xl; }
    .prose h3 { @apply text-lg; }
    .prose p { @apply mb-6; }
    .prose ul { @apply list-disc list-inside mb-6; }
    .prose ol { @apply list-decimal list-inside mb-6; }
    .prose blockquote { @apply border-l-4 border-accent pl-6 italic mb-6 text-text-muted; }
    .prose code { @apply bg-bg-surface px-2 py-1 text-sm font-mono border border-accent; }
    .prose pre { @apply bg-bg-surface p-6 border-2 border-accent mb-8 overflow-x-auto; }
    .prose pre code { @apply bg-transparent p-0 text-text-primary border-none; }
    .prose strong { @apply text-accent font-black; }
    .prose a { @apply text-accent font-bold underline underline-offset-4 hover:bg-accent hover:text-bg-base transition-all; }
}
```

**File: `resources/views/layouts/app.blade.php`**
```html
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FanaMD') }}</title>

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Marked.js for Markdown -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
</head>
<body class="bg-bg-base text-text-primary font-sans antialiased min-h-screen flex flex-col">
    <nav class="border-b-4 border-accent bg-white py-8">
        <div class="container mx-auto px-8 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-3xl font-black text-accent tracking-tighter uppercase">
                FanaMD
            </a>
            <div class="flex gap-10 items-center text-xs font-black uppercase tracking-widest">
                <a href="{{ route('home') }}" class="hover:bg-accent hover:text-bg-base px-2 py-1 transition-all">Beranda</a>
                @auth
                    <a href="{{ route('post.index') }}" class="hover:bg-accent hover:text-bg-base px-2 py-1 transition-all">Tulisan Saya</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="hover:bg-accent hover:text-bg-base px-2 py-1 transition-all cursor-pointer font-black border-2 border-accent">Keluar</button>
                    </form>
                    <span class="text-text-muted border-l-2 border-accent pl-6">{{ auth()->user()->username }}</span>
                @else
                    <a href="{{ route('login') }}" class="hover:bg-accent hover:text-bg-base px-2 py-1 transition-all">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-accent text-bg-base px-6 py-2 border-2 border-accent hover:bg-bg-base hover:text-accent transition-all">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-border-custom py-8 bg-bg-surface mt-12">
        <div class="container mx-auto px-4 text-center text-text-muted text-sm">
            &copy; {{ date('Y') }} LaravelBlog. Built with Laravel 13 & Tailwind 4.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
```

**File: `resources/views/home.blade.php`**
```html
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-16">
    <header class="mb-24">
        <h1 class="text-7xl font-black text-accent mb-6 tracking-tighter leading-none">LINI MASA</h1>
        <div class="h-2 w-24 bg-accent"></div>
    </header>

    <div class="space-y-16" id="posts-feed">
        @forelse($posts as $post)
            <article class="group border-l-8 border-accent pl-10 py-2">
                <header>
                    <a href="{{ route('post.show', $post) }}" class="inline-block">
                        <h2 class="text-4xl font-black text-accent mb-2 tracking-tight leading-tight uppercase group-hover:bg-accent group-hover:text-bg-base transition-all px-2">
                            {{ $post->title }}
                        </h2>
                    </a>
                    <div class="flex items-center gap-4 text-[11px] font-black uppercase tracking-[0.3em] text-text-muted mt-2">
                        <span>OLEH {{ $post->user->username }}</span>
                        <span class="w-2 h-2 bg-accent"></span>
                        <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                    </div>
                </header>
            </article>
        @empty
            <div class="text-center py-40 border-4 border-accent">
                <p class="text-accent uppercase tracking-[0.4em] font-black text-lg">Belum ada tulisan.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
```

**File: `resources/views/auth/login.blade.php`**
```html
@extends('layouts.app')

@section('content')
<div class="max-w-sm mx-auto py-24">
    <h2 class="text-5xl font-black text-accent mb-16 tracking-tighter uppercase text-center">Masuk</h2>

    <form action="{{ route('login') }}" method="POST" class="space-y-12">
        @csrf
        <div>
            <label for="username" class="block text-[11px] font-black mb-3 uppercase tracking-[0.4em] text-text-muted">Nama Pengguna</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" 
                class="w-full bg-bg-base border-4 border-accent p-3 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-black outline-none">
            @error('username')
                <p class="text-accent text-[10px] font-black uppercase mt-3 tracking-widest">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-[11px] font-black mb-3 uppercase tracking-[0.4em] text-text-muted">Kata Sandi</label>
            <input type="password" name="password" id="password" 
                class="w-full bg-bg-base border-4 border-accent p-3 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-black outline-none">
        </div>

        <button type="submit" 
            class="w-full bg-accent text-bg-base font-black py-5 border-4 border-accent hover:bg-bg-base hover:text-accent transition-all mt-8 uppercase tracking-[0.6em] text-xs">
            Akses
        </button>
    </form>

    <p class="text-center text-[10px] mt-16 text-text-muted font-black uppercase tracking-[0.3em]">
        Baru? <a href="{{ route('register') }}" class="text-accent underline underline-offset-8 decoration-2">Buat Akun</a>
    </p>
</div>
@endsection
```

**File: `resources/views/auth/register.blade.php`**
```html
@extends('layouts.app')

@section('content')
<div class="max-w-sm mx-auto py-24">
    <h2 class="text-5xl font-black text-accent mb-16 tracking-tighter uppercase text-center">Daftar</h2>

    <form action="{{ route('register') }}" method="POST" class="space-y-12">
        @csrf
        <div>
            <label for="username" class="block text-[11px] font-black mb-3 uppercase tracking-[0.4em] text-text-muted">Nama Pengguna</label>
            <input type="text" name="username" id="username" value="{{ old('username') }}" 
                class="w-full bg-bg-base border-4 border-accent p-3 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-black outline-none">
            @error('username')
                <p class="text-accent text-[10px] font-black uppercase mt-3 tracking-widest">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-[11px] font-black mb-3 uppercase tracking-[0.4em] text-text-muted">Kata Sandi</label>
            <input type="password" name="password" id="password" 
                class="w-full bg-bg-base border-4 border-accent p-3 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-black outline-none">
            @error('password')
                <p class="text-accent text-[10px] font-black uppercase mt-3 tracking-widest">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-[11px] font-black mb-3 uppercase tracking-[0.4em] text-text-muted">Konfirmasi</label>
            <input type="password" name="password_confirmation" id="password_confirmation" 
                class="w-full bg-bg-base border-4 border-accent p-3 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-black outline-none">
        </div>

        <button type="submit" 
            class="w-full bg-accent text-bg-base font-black py-5 border-4 border-accent hover:bg-bg-base hover:text-accent transition-all mt-8 uppercase tracking-[0.6em] text-xs">
            Gabung
        </button>
    </form>

    <p class="text-center text-[10px] mt-16 text-text-muted font-black uppercase tracking-[0.3em]">
        Anggota? <a href="{{ route('login') }}" class="text-accent underline underline-offset-8 decoration-2">Masuk Sini</a>
    </p>
</div>
@endsection
```

**File: `resources/views/posts/index.blade.php`**
```html
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-16">
    <header class="flex flex-col md:flex-row justify-between items-baseline mb-20 gap-6">
        <h1 class="text-5xl font-black text-accent tracking-tighter uppercase">Katalog Tulisan</h1>
        <button id="show-create-form" 
            class="bg-accent text-bg-base px-10 py-3 font-black uppercase tracking-[0.3em] text-[11px] border-4 border-accent hover:bg-bg-base hover:text-accent transition-all">
            Buat Baru
        </button>
    </header>

    {{-- Create/Edit Modal/Form --}}
    <div id="post-form-container" class="hidden mb-24 border-8 border-accent p-10 animate-in fade-in duration-300">
        <h3 id="form-title" class="text-xs font-black text-accent mb-12 uppercase tracking-[0.5em] border-b-2 border-accent pb-4 inline-block">Detail Tulisan</h3>
        <form id="post-form" class="space-y-12">
            <input type="hidden" id="post-id">
            <div>
                <label for="title" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Judul</label>
                <input type="text" id="title" required max="150" placeholder="Masukkan judul..."
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary text-2xl font-black placeholder:text-border-custom outline-none">
            </div>
            <div>
                <label for="body" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Konten (Markdown)</label>
                <textarea id="body" rows="12" required placeholder="Tuliskan pemikiran Anda di sini..."
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-mono text-base placeholder:text-border-custom outline-none"></textarea>
            </div>
            <div class="flex gap-6 justify-end pt-6">
                <button type="button" id="cancel-form" 
                    class="px-10 py-3 border-4 border-accent font-black uppercase text-[11px] tracking-[0.3em] hover:bg-accent hover:text-bg-base transition-all">
                    Batal
                </button>
                <button type="submit" 
                    class="px-10 py-3 bg-accent text-bg-base font-black uppercase text-[11px] tracking-[0.3em] border-4 border-accent hover:bg-bg-base hover:text-accent transition-all">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    {{-- Posts List --}}
    <div id="posts-list" class="space-y-12">
        @forelse($posts as $post)
            <article id="post-{{ $post->id }}" 
                class="group pb-8 border-b-4 border-accent last:border-0 relative">
                <div class="flex justify-between items-center mb-2">
                    <div class="flex-grow pr-20">
                        <a href="{{ route('post.show', $post) }}" class="inline-block">
                            <h2 class="text-3xl font-black text-accent leading-tight group-hover:bg-accent group-hover:text-bg-base transition-all px-2">
                                {{ $post->title }}
                            </h2>
                        </a>
                        <p class="text-text-muted text-[11px] mt-2 uppercase tracking-[0.3em] font-black">
                            DIBUAT PADA {{ $post->created_at->format('Y . m . d') }}
                        </p>
                    </div>
                    <div class="flex gap-6 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="editPost({{ $post->id }})" 
                            class="text-accent font-black border-2 border-accent px-4 py-1 hover:bg-accent hover:text-bg-base uppercase text-[10px] tracking-widest transition-all" title="Ubah">
                            Ubah
                        </button>
                        <button onclick="deletePost({{ $post->id }})" 
                            class="text-bg-base bg-accent font-black border-2 border-accent px-4 py-1 hover:bg-bg-base hover:text-accent uppercase text-[10px] tracking-widest transition-all" title="Hapus">
                            Hapus
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div id="no-posts-message" class="text-center py-32 border-8 border-accent border-double">
                <p class="text-accent uppercase tracking-[0.4em] font-black text-sm">Arsip kosong.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast" class="fixed bottom-0 left-0 right-0 bg-accent text-bg-base px-10 py-6 font-black uppercase tracking-[0.5em] text-xs transform translate-y-full opacity-0 transition-all duration-300 z-50 text-center border-t-4 border-white">
    <span id="toast-message"></span>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/posts.js') }}"></script>
@endpush
```

**File: `resources/views/posts/show.blade.php`**
```html
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-16">
    <div class="mb-12">
        <a href="{{ url()->previous() }}" class="inline-block border-4 border-accent px-8 py-2 font-black uppercase tracking-[0.3em] text-[11px] hover:bg-accent hover:text-bg-base transition-all mb-12">
            &larr; Kembali
        </a>
        
        <article class="border-l-8 border-accent pl-10 py-4">
            <header class="mb-12">
                <h1 class="text-6xl font-black text-accent mb-6 tracking-tighter leading-tight uppercase">
                    {{ $post->title }}
                </h1>
                <div class="flex items-center gap-4 text-[12px] font-black uppercase tracking-[0.3em] text-text-muted mt-4">
                    <span>OLEH {{ $post->user->username }}</span>
                    <span class="w-2 h-2 bg-accent"></span>
                    <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                </div>
            </header>
            
            <div class="prose text-text-primary text-xl post-body" data-raw="{{ $post->body }}">
                {{-- Rendered by marked.js --}}
            </div>
        </article>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.querySelector('.post-body');
        if (el) {
            el.innerHTML = marked.parse(el.dataset.raw);
        }
    });
</script>
@endpush
```

---

### Step 7 — AJAX Logic (public/js/posts.js)

Implementasi Fetch API untuk mengelola data secara asinkron.

**File: `public/js/posts.js`**
```javascript
/**
 * posts.js - AJAX CRUD for LaravelBlog
 */

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const headers = {
    'Content-Type': 'application/json',
    'X-CSRF-TOKEN': csrfToken,
    'Accept': 'application/json',
};

const formContainer = document.getElementById('post-form-container');
const postForm = document.getElementById('post-form');
const postsList = document.getElementById('posts-list');
const showCreateFormBtn = document.getElementById('show-create-form');
const cancelFormBtn = document.getElementById('cancel-form');
const noPostsMessage = document.getElementById('no-posts-message');

// Initialize markdown rendering - only if we have markdown on this page
document.addEventListener('DOMContentLoaded', () => {
    const el = document.querySelector('.post-body');
    if (el) {
        el.innerHTML = marked.parse(el.dataset.raw);
    }
});

// UI Helpers
function showToast(message) {
    const toast = document.getElementById('toast');
    const toastMsg = document.getElementById('toast-message');
    toastMsg.textContent = message;
    
    toast.classList.remove('translate-y-full', 'opacity-0');
    
    setTimeout(() => {
        toast.classList.add('translate-y-full', 'opacity-0');
    }, 3000);
}

function toggleForm(show = true) {
    if (show) {
        formContainer.classList.remove('hidden');
    } else {
        formContainer.classList.add('hidden');
        postForm.reset();
        document.getElementById('post-id').value = '';
        document.getElementById('form-title').textContent = 'Detail Tulisan';
    }
}

showCreateFormBtn.addEventListener('click', () => toggleForm(true));
cancelFormBtn.addEventListener('click', () => toggleForm(false));

// Create or Update Post
postForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const id = document.getElementById('post-id').value;
    const title = document.getElementById('title').value;
    const body = document.getElementById('body').value;

    const url = id ? `/post/${id}` : '/post';
    const method = id ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers,
            body: JSON.stringify({ title, body })
        });

        const data = await response.json();

        if (response.ok) {
            if (id) {
                updatePostInDOM(data.post);
            } else {
                appendPostToDOM(data.post);
            }
            toggleForm(false);
            showToast('TULISAN TERSIMPAN');
            if (noPostsMessage) noPostsMessage.remove();
        } else {
            alert(data.message || 'Kesalahan validasi');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('TERJADI KESALAHAN');
    }
});

// Edit Post (Load data)
window.editPost = async (id) => {
    try {
        const response = await fetch(`/post/${id}/edit`, { headers });
        const post = await response.json();

        if (response.ok) {
            document.getElementById('post-id').value = post.id;
            document.getElementById('title').value = post.title;
            document.getElementById('body').value = post.body;
            document.getElementById('form-title').textContent = 'Ubah Tulisan';
            toggleForm(true);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (error) {
        console.error('Error:', error);
    }
};

// Delete Post
window.deletePost = async (id) => {
    if (!confirm('Hapus tulisan ini selamanya?')) return;

    try {
        const response = await fetch(`/post/${id}`, {
            method: 'DELETE',
            headers
        });

        const data = await response.json();

        if (response.ok) {
            const postEl = document.getElementById(`post-${id}`);
            postEl.classList.add('opacity-0');
            setTimeout(() => {
                postEl.remove();
                if (postsList && postsList.children.length === 0) {
                    location.reload();
                }
            }, 300);
            showToast('TULISAN DIHAPUS');
        }
    } catch (error) {
        console.error('Error:', error);
    }
};

// DOM Manipulation
function appendPostToDOM(post) {
    const article = document.createElement('article');
    article.id = `post-${post.id}`;
    article.className = 'group pb-8 border-b-4 border-accent last:border-0 relative animate-in fade-in duration-500';
    
    article.innerHTML = `
        <div class="flex justify-between items-center mb-2">
            <div class="flex-grow pr-20">
                <a href="/post/${post.id}" class="inline-block">
                    <h2 class="text-3xl font-black text-accent leading-tight group-hover:bg-accent group-hover:text-bg-base transition-all px-2 uppercase">${post.title}</h2>
                </a>
                <p class="text-text-muted text-[11px] mt-2 uppercase tracking-[0.3em] font-black">BARU SAJA</p>
            </div>
            <div class="flex gap-6 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="editPost(${post.id})" class="text-accent font-black border-2 border-accent px-4 py-1 hover:bg-accent hover:text-bg-base uppercase text-[10px] tracking-widest transition-all">
                    Ubah
                </button>
                <button onclick="deletePost(${post.id})" class="text-bg-base bg-accent font-black border-2 border-accent px-4 py-1 hover:bg-bg-base hover:text-accent uppercase text-[10px] tracking-widest transition-all">
                    Hapus
                </button>
            </div>
        </div>
    `;
    
    if (postsList) {
        postsList.prepend(article);
    }
}

function updatePostInDOM(post) {
    const postEl = document.getElementById(`post-${post.id}`);
    if (postEl) {
        postEl.querySelector('h2').textContent = post.title;
        postEl.classList.add('bg-accent', 'text-bg-base');
        setTimeout(() => postEl.classList.remove('bg-accent', 'text-bg-base'), 500);
    }
}
```

---

## Konsep Penting

### Perintah Artisan
Laravel menyediakan perintah `php artisan make:...` untuk mempercepat pembuatan struktur file standar seperti Model, Migration, Controller, dan Request. Hal ini memastikan file dibuat dengan namespace dan boilerplate yang benar.

### AJAX dan CSRF Handling
Request AJAX mutasi data mewajibkan pengiriman `X-CSRF-TOKEN` di header. Hal ini karena Middleware `VerifyCsrfToken` (atau perlindungan bawaan di Laravel 11+) akan memblokir request POST/PUT/DELETE yang tidak menyertakan token keamanan valid.

### JSON Response
Controller yang digunakan untuk AJAX harus merespon dengan format JSON agar JavaScript dapat mengolah datanya tanpa me-reload halaman.

---

## Cara Menjalankan Project

1. Clone repositori.
2. Jalankan `composer install` dan `npm install`.
3. Jalankan `php artisan key:generate` dan `php artisan migrate`.
4. Jalankan `npm run build`.
5. Jalankan `php artisan serve`.

---

## Referensi
- Laravel 13 Documentation
- Tailwind CSS 4.0
- marked.js
