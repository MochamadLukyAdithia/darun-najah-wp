@extends('layouts.app')
@section('title', 'Artikel PP Darun Najah Al-’Irfany Jember')
@section('content')
<section class="bg-white">

    <!-- HERO -->
    {{-- <div class="max-w-6xl mx-auto px-4">
        <div class="relative rounded-2xl overflow-hidden">
            <img 
                src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?q=80&w=1920"
                alt="Artikel"
                class="w-full h-56 object-cover"
            />
            <div class="absolute inset-0 bg-green-700/80 flex items-center justify-center">
                <h1 class="text-white text-center text-xl md:text-2xl font-bold px-6">
                    ARTIKEL YANG DITERBITKAN OLEH PP<br/>
                    DARUN NAJAH AL-IRFANY JEMBER
                </h1>
            </div>
        </div>
    </div> --}}
    <section class="relative bg-gradient-to-r from-green-600 to-green-500 pb-40 px-4 pt-72">
    <div class="absolute inset-0 opacity-20">
        <!-- Background pattern/image placeholder -->

    </div>
    <div class="max-w-6xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800"> ARTIKEL YANG DITERBITKAN OLEH PP<br/>
                    DARUN NAJAH AL-IRFANY JEMBER</h1>
        {{-- <p class="text-xl text-white">Mengenal lebih dekat sejarah, visi misi, dan struktur organisasi madrasah</p> --}}
    </div>
</section>

    <!-- FILTER -->
    <div class="max-w-6xl mx-auto px-4 mt-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <!-- Tahun -->
            <button class="flex items-center gap-2 border border-green-600 text-green-700 px-4 py-2 rounded-lg w-fit">
                <span class="material-symbols-outlined text-base">calendar_month</span>
                Tahun 2025
            </button>

            <!-- Search -->
            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-green-600">
                    search
                </span>
                <input
                    type="text"
                    placeholder="Cari Artikel Disini"
                    class="w-full pl-10 pr-4 py-2 border border-green-600 rounded-lg focus:outline-none"
                />
            </div>

        </div>
    </div>

    <!-- LIST ARTIKEL -->
    <div class="max-w-6xl mx-auto px-4 mt-10">
        <h2 class="text-xl font-bold mb-6">Terakhir di Posting</h2>

        <div class="space-y-8">

            <!-- ITEM -->
            <div class="flex gap-4">
                <img 
                    src="https://via.placeholder.com/80"
                    alt="Author"
                    class="w-20 h-20 rounded-full object-cover"
                />
                <div>
                    <p class="text-sm text-gray-500 mb-1">Terbit : 28 April 2025</p>
                    <a href="{{ route('detail-artikel') }}">
                    <h3 class="font-semibold hover:text-green-700 cursor-pointer underline">
                        Aplikasi Spotify sebagai Sarana Dakwah Streaming dalam Nilai-Nilai HAM
                        Islam dan Demokrasi Dikalangan Milenial
                    </h3>
                    </a>
                    <p class="text-sm text-gray-600 mt-1">
                        Penerbit : CENDEKIA Jurnal Penelitian dan Pengkajian Ilmiah
                        (Jilid 2 Terbitan 4 (622-629))
                    </p>
                    <p class="text-sm text-gray-600">
                        Oleh Muhammad Erfan Muktasim Billah, Suwardi Suwardi, Mahfudz Sidiq
                    </p>
                </div>
            </div>

            <!-- ITEM -->
            <div class="flex gap-4">
                <img 
                    src="https://via.placeholder.com/80"
                    alt="Author"
                    class="w-20 h-20 rounded-full object-cover"
                />
                <div>
                    <p class="text-sm text-gray-500 mb-1">Terbit : 28 April 2025</p>
                    <h3 class="font-semibold hover:text-green-700 cursor-pointer">
                        Merdeka Belajar Dalam Perspektif Islam
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Penerbit : Institut Agama Islam Al Qolam Malang
                    </p>
                    <p class="text-sm text-gray-600">
                        Oleh Muhammad Erfan Muktasim Billah
                    </p>
                </div>
            </div>

            <!-- ITEM -->
            <div class="flex gap-4">
                <img 
                    src="https://via.placeholder.com/80"
                    alt="Author"
                    class="w-20 h-20 rounded-full object-cover"
                />
                <div>
                    <p class="text-sm text-gray-500 mb-1">Terbit : 28 April 2025</p>
                    <h3 class="font-semibold hover:text-green-700 cursor-pointer">
                        Konsep New Normal dalam Perspektif Hukum Islam
                    </h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Penerbit : Nizham Journal of Islamic Studies
                    </p>
                    <p class="text-sm text-gray-600">
                        Oleh Muhammad Erfan Muktasim Billah
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center items-center gap-3 mt-12 mb-16">
        <button class="px-3 py-1 text-gray-500">&lt;</button>
        <button class="px-3 py-1 text-green-700 font-semibold border-b-2 border-green-700">1</button>
        <button class="px-3 py-1">2</button>
        <button class="px-3 py-1">3</button>
        <button class="px-3 py-1">4</button>
        <span class="px-3 py-1">5...</span>
        <button class="px-3 py-1 text-gray-500">&gt;</button>
    </div>

</section>
@endsection
