@extends('layouts.app')

@section('title', 'PPDB 2025/2026')

@section('content')
<script src="{{ asset('assets/js/popup.js') }}"></script>
{{-- @dd($dokumen->file_path); --}}
<!-- Hero Section -->
<section class="relative bg-green-100 py-10 pb-20 pt-60">
    <div class="max-w-6xl mx-auto text-center justify-center items-center">
        <!-- Logo -->
           <div class="flex gap-3 items-center justify-center">
        <img
          src="{{ asset('logo.png') }}" 
          alt="Logo Pondok Pesantren Darun Najah Al-'Irfany"
          width="80"
          height="80"
          class="flex-shrink-0"
        />
        <div class="flex flex-col min-w-0 mb-6">
          <p class="font-island text-sm sm:text-base">Pondok Pesantren</p>
          <h1 class="font-black text-sm md:text-xl text-[#1FE926] leading-tight">
            DARUN NAJAH AL-'IRFANY
          </h1>
          <p class="text-xs sm:text-sm text-gray-600">Jember - Jawa Timur</p>
        </div>
      </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">INFORMASI PPDB PERIODE 2025/2026</h1>
    </div>
</section>

<!-- Poster PPDB Section 1 -->

<section class="py-16 px-4 bg-white">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-center">
            <img src="{{ 'storage/' . $banner->last()->gambar ? asset('storage/' . $banner->last()->gambar) : null }}" 
                 alt="Poster PPDB Santri Baru 2025-2026" 
                 class="w-full max-w-md rounded-2xl shadow-2xl hover:shadow-3xl transition">
        </div>
    </div>
</section>
<!-- POPUP POSTER PSB -->
<div
    id="psbPopup"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70"
>
    <div class="relative max-w-4xl w-full mx-4">

        <!-- CLOSE BUTTON -->
        <button
            id="closePopup"
            class="absolute -top-4 -right-4 bg-black/70 text-white w-10 h-10 rounded-full flex items-center justify-center text-xl hover:bg-red-600 transition z-10"
        >
            ✕
        </button>

        <!-- IMAGE -->
        <img
            src="{{ asset('storage/' . $banner?->first()?->gambar) }}"
            alt="Poster PSB"
            class="w-full rounded-xl shadow-2xl"
        >
    </div>
</div>


<!-- Poster PPDB Section 2 (PSB) -->
<section class="py-16 px-4 bg-green-50">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-center">
            <img src="{{ 'storage/' . $banner?->first()?->gambar ? asset('storage/' . $banner?->first()?->gambar) : null }}" 
                 alt="PSB Penerimaan Santri Baru" 
                 class="w-full rounded-2xl shadow-2xl hover:shadow-3xl transition">
        </div>
    </div>
</section>

<!-- Formulir Pendaftaran Section -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="relative">
                <div class="absolute inset-0 bg-green-200 rounded-full blur-3xl opacity-30"></div>
                <div class="relative bg-green-100 rounded-full p-12 text-center">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Formulir Pendaftaran</h2>
                    <h3 class="text-2xl font-bold text-gray-800 mb-8">Penerimaan Santri Baru</h3>
                    
                    <a href="{{ asset('storage/' . $dokumen?->file_path) }}" 
                       download
                       class="inline-block px-8 py-4 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition shadow-lg">
                        Download File Formulir
                    </a>
                </div>
            </div>

            <!-- Right Content - Form Preview -->
            <div class="relative">
                <div class="bg-gradient-to-br from-green-50 to-white p-6 rounded-2xl shadow-xl">
                  <div class="w-full h-[500px] flex items-center justify-center">
    <iframe 
        src="{{ asset('storage/' . $dokumen?->file_path) }}#toolbar=0" 
        class="w-full h-full border rounded"
        
        style="overflow:auto;">
    </iframe>
</div>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- <x-cta /> --}}
<!-- CTA Section -->
{{-- <section class="py-16 px-4 bg-green-100">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Mari Bergabung Bersama Kami</h2>
        <p class="text-gray-700 mb-8">
            MA Darun Najah berkomitmen untuk mencetak generasi Qur'ani yang cerdas, berakhlak mulia, dan mandiri. 
            Mari bergabung menjadi bagian dari keluarga besar Darun Najah Patrang Jember.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="mailto:{{ config('app.email') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 bg-white text-gray-700 rounded-lg hover:bg-gray-50 transition shadow-md">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                Kirim Email
            </a>
            <a href="https://wa.me/{{ config('app.whatsapp') }}" 
               target="_blank"
               class="inline-flex items-center gap-2 px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition shadow-md">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                WhatsApp
            </a>
        </div>
    </div>
</section> --}}

<!-- Info Tambahan Section (Optional) -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Alur Pendaftaran</h2>
        
        <div class="grid md:grid-cols-4 gap-6">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    1
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Download Formulir</h3>
                <p class="text-sm text-gray-600">Unduh formulir pendaftaran dan isi dengan lengkap</p>
            </div>

            <!-- Step 2 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    2
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Lengkapi Berkas</h3>
                <p class="text-sm text-gray-600">Siapkan dokumen persyaratan yang dibutuhkan</p>
            </div>

            <!-- Step 3 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    3
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Serahkan Berkas</h3>
                <p class="text-sm text-gray-600">Datang ke kantor atau kirim via online</p>
            </div>

            <!-- Step 4 -->
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    4
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Verifikasi</h3>
                <p class="text-sm text-gray-600">Tunggu proses verifikasi dan pengumuman</p>
            </div>
        </div>
    </div>
</section>

<!-- Syarat Pendaftaran Section -->
<section class="py-16 px-4 bg-gray-50">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Syarat Pendaftaran</h2>
        
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Syarat Umum -->
                <div>
                    <h3 class="text-xl font-bold text-green-600 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Syarat Umum
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Beragama Islam</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Lulusan SMP/MTs sederajat</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Sehat jasmani dan rohani</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Sanggup mengikuti peraturan pondok</span>
                        </li>
                    </ul>
                </div>

                <!-- Berkas -->
                <div>
                    <h3 class="text-xl font-bold text-green-600 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                        </svg>
                        Berkas Persyaratan
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Fotocopy Ijazah/SKL (2 lembar)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Fotocopy KK (2 lembar)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Fotocopy Akta Kelahiran (2 lembar)</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-green-500 mt-1">•</span>
                            <span>Pas foto 3x4 (4 lembar)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection