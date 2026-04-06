{{-- navbar.blade.php --}}
<nav class="sticky top-0 z-40 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200/10 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">
            <div class="flex items-center gap-2">
                <div class="text-2xl">🎨</div>
                <span class="font-display font-black text-xl text-gray-900 dark:text-white hidden sm:block">DCV</span>
            </div>

            <div class="hidden md:flex items-center gap-10">
                <a href="{{ route('home') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">Home</a>
                <a href="#services" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">Layanan</a>
                <a href="{{ route('portfolio.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">Portofolio</a>
                <a href="{{ route('contact.create') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">Kontak</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ $waUrl ?? '#' }}" target="_blank" class="gradient-bg text-white font-bold px-4 py-2.5 rounded-lg hover:opacity-90 transition-all text-sm">Chat</a>
            </div>
        </div>
    </div>
</nav>
