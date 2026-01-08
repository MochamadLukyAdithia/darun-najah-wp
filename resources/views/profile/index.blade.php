@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<!-- Hero Section -->
{{-- <section class="relative bg-gradient-to-r from-green-600 to-green-500 pb-40 px-4 pt-72">
    <div class="absolute inset-0 opacity-20">
        <!-- Background pattern/image placeholder -->
    </div>
    <div class="max-w-6xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">Profil MA Darun Najah</h1>
        <p class="text-xl text-gray-800">Mengenal lebih dekat sejarah, visi misi, dan struktur organisasi madrasah</p>
    </div>
</section> --}}
<x-hero>
    Profil Darun Najah Al-'Irfany
</x-hero>


<!-- Sejarah Singkat Section -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-8 items-center">    
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Sejarah Singkat</h2>
                <p class="text-gray-600 leading-relaxed">
                    {!! $sejarah?->deskripsi !!}
                </p>
            </div>
            <div>
                <img src="{{ $sejarah?->gambar ? asset('storage/' . $sejarah->gambar) : null }}" alt="MA Darun Najah" 
                     class="w-full h-96 object-cover rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Visi Kami Section -->
<section class="py-16 px-4 bg-yellow-50">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Visi Kami</h2>
        <p class="text-lg text-gray-700 italic max-w-4xl mx-auto">
            "Luas dalam berilmu, ikhlas dalam beramal, mandiri dalam berjuang, luhur dalam berakhlak"
        </p>
    </div>
</section>

<!-- Misi Kami Section -->
<section class="py-16 px-4 bg-yellow-50"> 
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Misi Kami</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Misi 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Membentuk karakter santri yang beriman, bertakwa, berakhlak mulia, dan berjiva mandiri.
                </p>
            </div>

            <!-- Misi 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Menciptakan lingkungan pesantren yang Islami dan berwawasan luas.
                </p>
            </div>

            <!-- Misi 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Mengembangkan minat, bakat, serta keterampilan santri.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Dewan Pengasuh Section -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Dewan Pengasuh</h2>
            <p class="text-gray-600">Jajaran Dewan Pengasuh Pondok</p>
        </div>

        <!-- Swiper -->
        <div class="swiper mySwiper cursor-grab">
            <div class="swiper-wrapper">

                @foreach($pengasuh as $p)
                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-md p-4 text-center hover:shadow-lg transition">

                            <!-- Image -->
                            <div class="w-full aspect-[3/4] overflow-hidden rounded-lg mb-4">
                                <img 
                                    src="{{ asset('storage/' . $p?->gambar) }}" 
                                    alt="{{ $p?->nama_lengkap }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>

                            <h3 class="font-semibold text-gray-800 text-sm md:text-base">
                                {{ $p?->nama_lengkap }}
                            </h3>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">
                                {{ $p?->jabatan }}
                            </p>
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- Pagination (optional tapi bagus) -->
            <div class="swiper-pagination mt-6"></div>
        </div>

    </div>
</section>


<!-- CTA Section -->
<x-cta />

@endsection