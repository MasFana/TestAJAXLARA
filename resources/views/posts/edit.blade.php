@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-16">
    <div class="mb-12">
        <a href="{{ route('post.index') }}" class="inline-block border-4 border-accent px-8 py-2 font-black uppercase tracking-[0.3em] text-[11px] hover:bg-accent hover:text-bg-base transition-all mb-12">
            &larr; Kembali
        </a>
    </div>

    <div class="border-8 border-accent p-10">
        <h3 class="text-xs font-black text-accent mb-12 uppercase tracking-[0.5em] border-b-2 border-accent pb-4 inline-block">Ubah Tulisan</h3>
        
        <form action="{{ route('post.update', $post) }}" method="POST" class="space-y-12">
            @csrf
            @method('PUT')
            
            <div>
                <label for="title" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Judul</label>
                <input type="text" name="title" id="title" required max="150" placeholder="Masukkan judul..." 
                    value="{{ old('title', $post->title) }}"
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary text-2xl font-black placeholder:text-border-custom outline-none @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-2 uppercase font-black tracking-widest">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="body" class="block text-xs font-black mb-4 uppercase tracking-[0.3em] text-text-muted">Konten (Markdown)</label>
                <textarea name="body" id="body" rows="12" required placeholder="Tuliskan pemikiran Anda di sini..."
                    class="w-full bg-bg-base border-4 border-accent p-4 focus:bg-accent focus:text-bg-base transition-all text-text-primary font-mono text-base placeholder:text-border-custom outline-none @error('body') border-red-500 @enderror">{{ old('body', $post->body) }}</textarea>
                @error('body') <p class="text-red-500 text-xs mt-2 uppercase font-black tracking-widest">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-6 justify-end pt-6">
                <a href="{{ route('post.index') }}" 
                    class="px-10 py-3 border-4 border-accent font-black uppercase text-[11px] tracking-[0.3em] hover:bg-accent hover:text-bg-base transition-all">
                    Batal
                </a>
                <button type="submit" 
                    class="px-10 py-3 bg-accent text-bg-base font-black uppercase text-[11px] tracking-[0.3em] border-4 border-accent hover:bg-bg-base hover:text-accent transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
