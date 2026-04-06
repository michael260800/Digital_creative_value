{{-- footer.blade.php --}}
<footer class="bg-gray-900 text-gray-300 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-10">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="text-3xl">🎨</div>
                    <span class="font-display font-black text-xl text-white">DCV</span>
                </div>
                <p class="text-sm text-gray-500">Solusi kreatif digital untuk mahasiswa dan corporate.</p>
            </div>

            <div>
                <h3 class="font-bold text-white mb-4">Navigasi</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-white">Home</a></li>
                    <li><a href="{{ route('portfolio.index') }}" class="text-gray-500 hover:text-white">Portofolio</a></li>
                    <li><a href="{{ route('contact.create') }}" class="text-gray-500 hover:text-white">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-white mb-4">Kontak</h3>
                <ul class="space-y-2 text-sm text-gray-500">
                    <li>📧 hello@dcv.id</li>
                    <li>📱 0895-343-346-237</li>
                    <li>📍 Muntilan, Magelang</li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-white mb-4">Jam Operasional</h3>
                <p class="text-sm text-gray-500">Senin–Minggu<br>08.00–22.00 WIB</p>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; 2024 Digital Creative Value. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-gray-300">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-300">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>
