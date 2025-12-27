@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
{{-- @dd($sosmed) --}}
<!-- Hubungi Kami Section -->
<section class="py-16 px-4 bg-white pt-72">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 text-center mb-12">Hubungi Kami</h1>
        
        <!-- Contact Cards Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Email Card -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-green-500 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Email Resmi</h3>
                <a href='mailto:{{ $sosmed->email }}' class="text-green-600 font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->email }}
                </a>
                <p class="text-sm text-gray-600">Untuk kerja sama dan informasi resmi</p>
            </div>

            <!-- WhatsApp Card -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-green-500 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">WhatsApp</h3>
                <a href="https://wa.me/{{ $sosmed->whatsapp }}" target="_blank" class="text-green-600 font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->whatsapp }}
                </a>
                <p class="text-sm text-gray-600">Untuk konsultasi dan informasi cepat</p>
            </div>

            <!-- Alamat Card -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-green-500 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Alamat Yayasan</h3>
                <p class="text-green-600 font-semibold mb-2">MA Darun Najah Al'Irfany</p>
                <p class="text-sm text-gray-600">Jalan Dr. Soebandi Gg. Kurma No. 01</p>
            </div>

            <!-- Jam Operasional Card -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-green-500 hover:shadow-lg transition">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-3">Jam Operasional</h3>
                <p class="text-green-600 font-semibold mb-2">Senin - Jumat : 08:00 - 17:00</p>
                <p class="text-sm text-gray-600">Konsultasi dan layanan informasi offline</p>
            </div>
        </div>
    </div>
</section>

<!-- Media Sosial Section -->
<section class="py-16 px-4 bg-green-50">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 text-center mb-12">Media Sosial Kami</h2>
        
        <!-- Social Media Cards Grid -->
        <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-6">
            <!-- Instagram Card -->
            <div class="bg-white rounded-2xl p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 via-pink-500 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Instagram</h3>
                <a href="https://instagram.com/{{ $sosmed->instagram }}" target="_blank" class="text-green-600 text-sm font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->instagram }}
                </a>
                <p class="text-xs text-gray-600">Kegiatan dan update pondok</p>
            </div>

            <!-- Facebook Card -->
            <div class="bg-white rounded-2xl p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Facebook</h3>
                <a href="https://facebook.com/{{ $sosmed->facebook }}" target="_blank" class="text-green-600 text-sm font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->facebook }}
                </a>
                <p class="text-xs text-gray-600">Seputar informasi pondok</p>
            </div>

            <!-- Youtube Card -->
            <div class="bg-white rounded-2xl p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Youtube</h3>
                <a href="https://youtube.com/@{{ $sosmed->youtube }}" target="_blank" class="text-green-600 text-sm font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->youtube }}
                </a>
                <p class="text-xs text-gray-600">Video profil dan kegiatan pondok</p>
            </div>

            <!-- Tiktok Card -->
            <div class="bg-white rounded-2xl p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Tiktok</h3>
                <a href="https://tiktok.com/@{{ $sosmed->tiktok }}" target="_blank" class="text-green-600 text-sm font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->tiktok }}
                </a>
                <p class="text-xs text-gray-600">Dokumentasi kegiatan pondok</p>
            </div>

            <!-- Shopee Card -->
            <div class="bg-white rounded-2xl p-8 text-center hover:shadow-xl transition">
                <div class="w-16 h-16 bg-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7.5 21h-3c-.825 0-1.5-.675-1.5-1.5v-9c0-.825.675-1.5 1.5-1.5h3c.825 0 1.5.675 1.5 1.5v9c0 .825-.675 1.5-1.5 1.5zm6 0h-3c-.825 0-1.5-.675-1.5-1.5v-9c0-.825.675-1.5 1.5-1.5h3c.825 0 1.5.675 1.5 1.5v9c0 .825-.675 1.5-1.5 1.5zm6 0h-3c-.825 0-1.5-.675-1.5-1.5v-9c0-.825.675-1.5 1.5-1.5h3c.825 0 1.5.675 1.5 1.5v9c0 .825-.675 1.5-1.5 1.5zM12 6.5c-1.933 0-3.5-1.567-3.5-3.5S10.067-.5 12-.5s3.5 1.567 3.5 3.5S13.933 6.5 12 6.5z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Shopee</h3>
                <a href="https://shopee.co.id/{{ $sosmed->shopee }}" target="_blank" class="text-green-600 text-sm font-semibold hover:text-green-700 block mb-2">
                    {{ $sosmed->shopee }}
                </a>
                <p class="text-xs text-gray-600">Produk dan hasil karya santri</p>
            </div>
        </div>
    </div>
</section>
@endsection