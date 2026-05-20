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