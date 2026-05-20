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