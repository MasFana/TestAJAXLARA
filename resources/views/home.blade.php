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

@push('scripts')
{{-- No scripts needed on index --}}
@endpush