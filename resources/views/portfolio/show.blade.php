{{-- resources/views/portfolio/show.blade.php --}}
@extends('layouts.app')

@section('title', $portfolio->title . ' – Digital Creative Value')

@section('content')

<section class="py-20 bg-gray-50 dark:bg-gray-950">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('portfolio.index') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:underline mb-6 inline-flex items-center gap-1">
            ← Kembali ke Portofolio
        </a>

        <div class="bg-white dark:bg-gray-900 rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-800 mb-12">
            <div class="aspect-video overflow-hidden bg-gray-200 dark:bg-gray-700">
                @if($portfolio->thumbnail)
                <img src="{{ Storage::url($portfolio->thumbnail) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center text-7xl bg-gradient-to-br from-purple-100 to-cyan-100 dark:from-purple-900/30 dark:to-cyan-900/30">
                    {{ $portfolio->service?->icon ?? '🎨' }}
                </div>
                @endif
            </div>

            <div class="p-8 md:p-12">
                @if($portfolio->service)
                <span class="text-xs text-purple-600 dark:text-purple-400 font-semibold uppercase tracking-wider">{{ $portfolio->service->name }}</span>
                @endif

                <h1 class="font-display font-black text-4xl md:text-5xl text-gray-900 dark:text-white mt-3 mb-6">
                    {{ $portfolio->title }}
                </h1>

                @if($portfolio->client_name)
                <p class="text-gray-600 dark:text-gray-400 mb-6"><strong>Klien:</strong> {{ $portfolio->client_name }}</p>
                @endif

                @if($portfolio->description)
                <div class="prose dark:prose-invert max-w-none mb-8">
                    <p class="text-gray-600 dark:text-gray-400">{{ $portfolio->description }}</p>
                </div>
                @endif

                @if($portfolio->tags)
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach($portfolio->tags as $tag)
                    <span class="bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 text-xs px-3 py-1.5 rounded-full">
                        {{ $tag }}
                    </span>
                    @endforeach
                </div>
                @endif

                @if($portfolio->project_url || $portfolio->youtube_url)
                <div class="flex flex-col sm:flex-row gap-4">
                    @if($portfolio->project_url)
                    <a href="{{ $portfolio->project_url }}" target="_blank"
                       class="gradient-bg text-white font-bold px-8 py-3 rounded-xl hover:opacity-90 transition-all inline-flex items-center gap-2 justify-center">
                        🔗 Lihat Project
                    </a>
                    @endif

                    @if($portfolio->youtube_url)
                    <a href="{{ $portfolio->youtube_url }}" target="_blank"
                       class="glass border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white font-bold px-8 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all inline-flex items-center gap-2 justify-center">
                        ▶️ Lihat Video
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- Related Projects --}}
        @if($relatedPortfolios->isNotEmpty())
        <div>
            <h2 class="font-display font-black text-2xl text-gray-900 dark:text-white mb-6">Proyek Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPortfolios as $item)
                <a href="{{ route('portfolio.show', $item->slug) }}" class="group rounded-3xl overflow-hidden bg-gray-50 dark:bg-gray-900 card-hover border border-gray-100 dark:border-gray-800">
                    <div class="aspect-video overflow-hidden bg-gray-200 dark:bg-gray-700">
                        @if($item->thumbnail)
                        <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-5xl">{{ $item->service?->icon ?? '🎨' }}</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-gray-900 dark:text-white">{{ $item->title }}</h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="text-center mt-12">
            <p class="text-gray-600 dark:text-gray-400 mb-6">Tertarik dengan proyek kami?</p>
            <a href="{{ route('contact.create') }}" class="gradient-bg text-white font-bold px-8 py-4 rounded-2xl hover:opacity-90 transition-all inline-flex items-center gap-2">
                💬 Mulai Proyek Anda
            </a>
        </div>
    </div>
</section>

@endsection
