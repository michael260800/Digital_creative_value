{{-- resources/views/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Hubungi Kami – Digital Creative Value')

@section('content')

<section class="min-h-screen py-20 bg-white dark:bg-gray-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="font-display font-black text-4xl md:text-5xl text-gray-900 dark:text-white mb-4">
                Hubungi Kami
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-lg">
                Isi form di bawah dan tim kami akan menghubungi Anda secepatnya.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-gray-50 dark:bg-gray-900 rounded-3xl p-7 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-3xl mb-3">📧</div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Email</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">hello@dcv.id</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-900 rounded-3xl p-7 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-3xl mb-3">📱</div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">WhatsApp</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">0895-343-346-237</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-900 rounded-3xl p-7 border border-gray-100 dark:border-gray-800 text-center">
                <div class="text-3xl mb-3">📍</div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Lokasi</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm">Muntilan, Magelang</p>
            </div>
        </div>

        <div class="bg-gray-50 dark:bg-gray-900 rounded-3xl p-8 md:p-12 border border-gray-100 dark:border-gray-800">
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Nama Lengkap *
                        </label>
                        <input type="text" name="name" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                               placeholder="Nama Anda">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Email
                        </label>
                        <input type="email" name="email"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                               placeholder="email@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Telepon
                        </label>
                        <input type="tel" name="phone"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                               placeholder="0812-3456-7890">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Universitas/Perusahaan
                        </label>
                        <input type="text" name="university"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                               placeholder="Nama institusi">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Layanan
                        </label>
                        <select name="service_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500">
                            <option value="">Pilih Layanan</option>
                            @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                            Paket
                        </label>
                        <select name="package_id"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500">
                            <option value="">Pilih Paket</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                        Budget
                    </label>
                    <input type="text" name="budget"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                           placeholder="Berapa budget Anda?">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-900 dark:text-white mb-2">
                        Deskripsi Proyek
                    </label>
                    <textarea name="description" rows="5"
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-purple-500"
                              placeholder="Jelaskan kebutuhan Anda..."></textarea>
                </div>

                <button type="submit"
                        class="w-full gradient-bg text-white font-bold py-4 rounded-xl hover:opacity-90 transition-all">
                    Kirim Pesanan & Hubungi WhatsApp
                </button>
            </form>
        </div>
    </div>
</section>

@endsection
