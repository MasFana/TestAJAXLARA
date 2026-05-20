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