@extends('layouts.app')
@section('title', 'Berita Darun Najah Al-’Irfany Jember')
@section('content')

<!-- HERO / TITLE -->
<section class="relative bg-gradient-to-r from-green-600 to-green-500 pb-40 px-4 pt-72">
    <div class="absolute inset-0 opacity-20">
        <!-- Background pattern/image placeholder -->

    </div>
    <div class="max-w-6xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800"> BERITA TERKINI PP DARUN NAJAH<br />
        AL-’IRFANY JEMBER</h1>
        {{-- <p class="text-xl text-white">Mengenal lebih dekat sejarah, visi misi, dan struktur organisasi madrasah</p> --}}
    </div>
</section>

<!-- FILTER -->
<section class="max-w-7xl mx-auto px-4 mt-8 flex flex-col md:flex-row gap-4 justify-between">
  <div class="flex items-center gap-2 border border-green-500 rounded-lg px-4 py-2 w-fit">
    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
      viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
    </svg>
    <span class="text-sm font-medium">September 2025</span>
  </div>

  <div class="relative w-full md:w-72">
    <input
      type="text"
      placeholder="Cari Kegiatan Disini"
      class="w-full border border-green-500 rounded-lg pl-10 pr-4 py-2 focus:outline-none"
    />
    <svg class="w-5 h-5 text-green-600 absolute left-3 top-1/2 -translate-y-1/2"
      fill="none" stroke="currentColor" stroke-width="2"
      viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
    </svg>
  </div>
</section>

<!-- TERAKHIR DI POSTING -->
<section class="max-w-7xl mx-auto px-4 mt-12">
  <h2 class="text-xl font-bold mb-6">Terakhir di Posting</h2>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- CARD -->
    <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
      <img src="/images/berita1.jpg" class="w-full h-48 object-cover" />
      <div class="p-4">
        <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
          NEWS
        </span>
        <h3 class="font-semibold text-base mb-2">
          Santri MA Darun Najah Gelar Khataman Al-Qur’an Menjelang Tahun Ajaran Baru
        </h3>
        <p class="text-sm text-gray-600 mb-3">
          Keluarga besar MA Darun Najah melaksanakan khataman Al-Qur’an bersama...
        </p>
        <a href="{{ route('detail-berita') }}" class="text-green-600 text-sm font-medium hover:underline">
          Baca Selengkapnya
        </a>
      </div>
    </article>
    <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
      <img src="/images/berita1.jpg" class="w-full h-48 object-cover" />
      <div class="p-4">
        <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
          NEWS
        </span>
        <h3 class="font-semibold text-base mb-2">
          Santri MA Darun Najah Gelar Khataman Al-Qur’an Menjelang Tahun Ajaran Baru
        </h3>
        <p class="text-sm text-gray-600 mb-3">
          Keluarga besar MA Darun Najah melaksanakan khataman Al-Qur’an bersama...
        </p>
        <a href="#" class="text-green-600 text-sm font-medium hover:underline">
          Baca Selengkapnya
        </a>
      </div>
    </article>

    <!-- DUPLIKASI CARD -->
    <!-- copy card di atas -->
  </div>
</section>

<!-- BULAN AGUSTUS -->
<section class="max-w-7xl mx-auto px-4 mt-14">
  <h2 class="text-xl font-bold mb-6">Bulan Agustus</h2>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- CARD -->
    <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
      <img src="/images/berita2.jpg" class="w-full h-48 object-cover" />
      <div class="p-4">
        <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
          NEWS
        </span>
        <h3 class="font-semibold text-base mb-2">
          Santri MA Darun Najah Gelar Khataman Al-Qur’an
        </h3>
        <p class="text-sm text-gray-600 mb-3">
          Kegiatan khataman Al-Qur’an sebagai penutup semester...
        </p>
        <a href="#" class="text-green-600 text-sm font-medium hover:underline">
          Baca Selengkapnya
        </a>
      </div>
    </article>
  </div>
</section>

<!-- PAGINATION -->
<section class="max-w-7xl mx-auto px-4 my-12">
  <div class="flex justify-center items-center gap-2 text-sm">
    <a href="#" class="px-3 py-1 rounded hover:bg-gray-200">&lt;</a>
    <a href="#" class="px-3 py-1 rounded bg-green-600 text-white">1</a>
    <a href="#" class="px-3 py-1 rounded hover:bg-gray-200">2</a>
    <a href="#" class="px-3 py-1 rounded hover:bg-gray-200">3</a>
    <span>...</span>
    <a href="#" class="px-3 py-1 rounded hover:bg-gray-200">5</a>
    <a href="#" class="px-3 py-1 rounded hover:bg-gray-200">&gt;</a>
  </div>
</section>

@endsection
