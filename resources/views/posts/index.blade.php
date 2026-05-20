@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-16">
    <header class="flex flex-col md:flex-row justify-between items-baseline mb-20 gap-6">
        <h1 class="text-5xl font-black text-accent tracking-tighter uppercase">Katalog Tulisan</h1>
        <button onclick="document.getElementById('post-form-container').classList.toggle('hidden')" 
            class="bg-accent text-bg-base px-10 py-3 font-black uppercase tracking-[0.3em] text-[11px] border-4 border-accent hover:bg-bg-base hover:text-accent transition-all">
            Buat Baru
        </button>
    </header>

    @if(session('success'))
        <div class="mb-12 bg-accent text-bg-base px-10 py-6 font-black uppercase tracking-[0.5em] text-xs text-center border-t-4 border-white animate-in slide-in-from-bottom duration-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- Create Form --}}
    <div id="post-form-container" class="{{ $errors->any() ? '' : 'hidden' }} mb-24 border-8 border-accent p-10 animate-in fade-in duration-300">
        <h3 class="text-xs font-black text-accent mb-12 uppercase tracking-[0.5em] border-b-2 border-accent pb-4 inline-block">Tulisan Baru</h3>
        <form action="{{ route('post.store') }}" method="POST" class="space-y-12">
            @csrf
            <div>
                <label for="title" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Judul</label>
                <input type="text" name="title" id="title" required max="150" placeholder="Masukkan judul..." value="{{ old('title') }}"
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary text-2xl font-black placeholder:text-border-custom outline-none @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-2 uppercase font-black tracking-widest">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="body" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Konten (Markdown)</label>
                <textarea name="body" id="body" rows="12" required placeholder="Tuliskan pemikiran Anda di sini..."
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-mono text-base placeholder:text-border-custom outline-none @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                @error('body') <p class="text-red-500 text-xs mt-2 uppercase font-black tracking-widest">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-6 justify-end pt-6">
                <button type="button" onclick="document.getElementById('post-form-container').classList.add('hidden')" 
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
            <article class="group pb-8 border-b-4 border-accent last:border-0 relative">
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
                    <div class="flex gap-6 opacity-0 group-hover:opacity-100 transition-opacity items-center">
                        <a href="{{ route('post.edit', $post) }}" 
                            class="text-accent font-black border-2 border-accent px-4 py-1 hover:bg-accent hover:text-bg-base uppercase text-[10px] tracking-widest transition-all" title="Ubah">
                            Ubah
                        </a>
                        <form action="{{ route('post.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus tulisan ini selamanya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="text-bg-base bg-accent font-black border-2 border-accent px-4 py-1 hover:bg-bg-base hover:text-accent uppercase text-[10px] tracking-widest transition-all" title="Hapus">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="text-center py-32 border-8 border-accent border-double">
                <p class="text-accent uppercase tracking-[0.4em] font-black text-sm">Arsip kosong.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection