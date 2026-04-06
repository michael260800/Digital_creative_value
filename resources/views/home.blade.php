{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Digital Creative Value – Animasi, Website & Game Edukasi | Muntilan Magelang')

@section('content')

{{-- HERO SECTION --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-gray-950" id="hero">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-purple-600/20 rounded-full blur-[120px] animate-pulse-slow"></div>
        <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-cyan-500/15 rounded-full blur-[100px] animate-pulse-slow" style="animation-delay:1.5s"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 md:py-40 flex flex-col lg:flex-row items-center gap-12">
        <div class="flex-1 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 glass text-gray-300 text-xs font-semibold px-4 py-2 rounded-full mb-6 border border-purple-500/30 animate-float">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                🔥 Dipercaya 150+ Mahasiswa & 20+ Corporate
            </div>

            <h1 class="font-display font-black text-4xl sm:text-5xl lg:text-6xl xl:text-7xl text-white leading-[1.05] mb-6">
                Deadline Mepet?<br>
                <span class="gradient-text">Kami Siap</span><br>
                <span class="text-white">Bantu Kamu!</span>
            </h1>

            <p class="text-gray-400 text-lg sm:text-xl mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                Animasi 2D/3D, Motion Graphics, Website, hingga Game Edukasi.<br>
                <strong class="text-white">Hasil profesional, harga mahasiswa.</strong>
            </p>

            <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="{{ $waUrl }}" target="_blank"
                   class="group flex items-center justify-center gap-2 gradient-bg text-white font-bold px-7 py-4 rounded-2xl hover:opacity-90 transition-all text-base">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Konsultasi GRATIS Sekarang
                </a>
                <a href="{{ route('portfolio.index') }}"
                   class="flex items-center justify-center gap-2 glass text-white font-semibold px-7 py-4 rounded-2xl border border-white/10">
                    Lihat Portofolio
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center relative" data-aos="fade-left">
            <div class="relative w-72 h-72 md:w-96 md:h-96">
                <div class="absolute inset-8 gradient-bg rounded-3xl rotate-12 opacity-80 blur-sm"></div>
                <div class="absolute inset-8 gradient-bg rounded-3xl -rotate-6 opacity-60"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="glass rounded-3xl p-8 text-center border border-purple-500/30">
                        <div class="text-6xl mb-3 animate-float">🎬</div>
                        <p class="text-white font-bold text-lg">Creative Studio</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS SECTION --}}
<section class="py-16 bg-white dark:bg-gray-900 border-y border-gray-100 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
            @foreach([
                ['number' => $stats['clients'], 'label' => 'Klien Mahasiswa', 'icon' => '🎓'],
                ['number' => $stats['corporate'], 'label' => 'Corporate Client', 'icon' => '🏢'],
                ['number' => $stats['projects'], 'label' => 'Project Selesai', 'icon' => '✅'],
                ['number' => $stats['rating'], 'label' => 'Rating Kepuasan', 'icon' => '⭐'],
            ] as $stat)
            <div class="text-center p-6 rounded-2xl bg-gray-50 dark:bg-gray-800">
                <div class="text-3xl mb-2">{{ $stat['icon'] }}</div>
                <div class="font-display font-black text-3xl md:text-4xl gradient-text">{{ $stat['number'] }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SERVICES SECTION --}}
<section class="py-20 bg-gray-50 dark:bg-gray-950" id="services">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <h2 class="font-display font-black text-3xl sm:text-4xl md:text-5xl text-gray-900 dark:text-white mb-4">
                Layanan Kami
            </h2>
            <p class="text-gray-500 dark:text-gray-400">Dari animasi hingga website. Semua solusi ada di sini.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $index => $service)
            <div class="bg-white dark:bg-gray-900 rounded-3xl p-7 border border-gray-100 dark:border-gray-800">
                <div class="text-4xl mb-3">{{ $service->icon ?? '🎯' }}</div>
                <h3 class="font-display font-bold text-xl text-gray-900 dark:text-white mb-3">{{ $service->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-5">{{ $service->short_description }}</p>

                @if($service->packages->isNotEmpty())
                <p class="text-sm text-purple-600 dark:text-purple-400 font-bold">
                    Mulai Rp {{ number_format($service->packages->min('price'), 0, ',', '.') }}
                </p>
                @endif
            </div>
            @empty
            <p class="text-gray-400 col-span-3 text-center">Layanan sedang diupdate...</p>
            @endforelse
        </div>
    </div>
</section>

{{-- TESTIMONIALS SECTION --}}
<section class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <h2 class="font-display font-black text-3xl sm:text-4xl md:text-5xl text-gray-900 dark:text-white mb-4">
                Testimoni Klien
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-gray-50 dark:bg-gray-800 rounded-3xl p-7 border border-gray-100 dark:border-gray-700">
                <div class="flex mb-3">
                    @for($s=0;$s<$t->rating;$s++)<span class="text-yellow-400">⭐</span>@endfor
                </div>
                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed mb-5">{{ $t->content }}</p>
                <div>
                    <p class="font-bold text-gray-900 dark:text-white text-sm">{{ $t->name }}</p>
                    <p class="text-xs text-gray-500">{{ $t->role }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CLOSING CTA --}}
<section class="py-24 bg-gray-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display font-black text-4xl sm:text-5xl md:text-6xl text-white mb-6">
            Siap Memulai?
        </h2>
        <p class="text-gray-400 text-lg mb-10">Konsultasi GRATIS dan dapatkan penawaran terbaik hari ini.</p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ $waUrl }}" target="_blank"
               class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-bold px-8 py-4 rounded-2xl transition-all">
                💬 Chat WhatsApp
            </a>
            <a href="{{ route('contact.create') }}"
               class="flex items-center justify-center gap-2 glass border border-gray-600 text-white font-bold px-8 py-4 rounded-2xl transition-all">
                📋 Form Konsultasi
            </a>
        </div>
    </div>
</section>

@endsection
