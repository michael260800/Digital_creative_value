{{-- resources/views/portfolio/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Portofolio – Digital Creative Value')

@section('content')

<section class="py-20 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="font-display font-black text-4xl md:text-5xl text-gray-900 dark:text-white mb-4">
                Portofolio Kami
            </h1>
            <p class="text-gray-500 dark:text-gray-400">Lihat hasil karya kami untuk berbagai klien.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($portfolios as $item)
            <a href="{{ route('portfolio.show', $item->slug) }}" class="group rounded-3xl overflow-hidden bg-gray-50 dark:bg-gray-900 card-hover border border-gray-100 dark:border-gray-800">
                <div class="aspect-video overflow-hidden bg-gray-200 dark:bg-gray-700">
                    @if($item->thumbnail)
                    <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-5xl bg-gradient-to-br from-purple-100 to-cyan-100 dark:from-purple-900/30 dark:to-cyan-900/30">
                        {{ $item->service?->icon ?? '🎨' }}
                    </div>
                    @endif
                </div>
                <div class="p-5">
                    @if($item->service)
                    <span class="text-xs text-purple-600 dark:text-purple-400 font-semibold">{{ $item->service->name }}</span>
                    @endif
                    <h3 class="font-bold text-gray-900 dark:text-white mt-1 mb-2">{{ $item->title }}</h3>
                    @if($item->client_name)
                    <p class="text-xs text-gray-400">Klien: {{ $item->client_name }}</p>
                    @endif
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-400">Portofolio sedang diupdate...</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if(method_exists($portfolios, 'links'))
        <div class="flex justify-center">
            {{ $portfolios->links() }}
        </div>
        @endif
    </div>
</section>

@endsection
