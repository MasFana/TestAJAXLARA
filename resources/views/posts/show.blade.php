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