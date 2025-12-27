@extends('layouts.app')
@section('title', 'Berita Darun Najah Al-’Irfany Jember')
@section('content')

<!-- HERO -->
<x-hero>
    BERITA TERKINI PP DARUN NAJAH<br />
        AL-’IRFANY JEMBER
</x-hero>

<!-- FILTER -->
{{-- <section class="max-w-7xl mx-auto px-4 mt-8 flex flex-col md:flex-row gap-4 justify-between">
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
</section> --}}

<!-- DETAIL BERITA -->
<section class="max-w-4xl mx-auto px-4 mt-12">
  <!-- META -->
  <div class="flex items-center justify-between mb-6">
    <span class="inline-block bg-yellow-200 text-xs font-semibold px-4 py-1 rounded-full">
      NEWS
    </span>
    <span class="text-sm text-gray-500">
      Diposting {{ $berita->created_at->format('d M Y') }}
    </span>
  </div>

  <!-- JUDUL -->
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-8">
    {{ $berita->title }}
  </h2>

  <!-- GAMBAR UTAMA -->
  <img
    src="{{ asset('storage/' . $berita->image) }}"
    alt="Upacara HUT RI"
    class="w-full rounded-2xl mb-8"
  />
<!-- ISI BERITA -->
<div class="prose max-w-none text-gray-700 text-sm md:text-base text-justify leading-relaxed">
  {{ $berita->content }}
</div>

</section>

<!-- BACA BERITA LAINNYA -->
<section class="max-w-7xl mx-auto px-4 mt-16 mb-20">
  <h3 class="text-xl font-bold mb-8">Baca Berita Lainnya</h3>
  
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($beritaLainnya as $item)
    <!-- CARD -->
    <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
      <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-48 object-cover" />
      <div class="p-4">
        <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
          NEWS
        </span>
        <h4 class="font-semibold text-base mb-2">
          {{ $item->title }}
        </h4>
        <p class="text-sm text-gray-600 mb-3">
            {{ Str::limit(strip_tags($item->content), 120) }}
        </p>
        <a href="{{ route('detail-berita', ['id' => $item->id_news]) }}" class="text-green-600 text-sm font-medium hover:underline">
          Baca Selengkapnya
        </a>
      </div>
    </article>

    @endforeach
    <!-- duplikasi card -->
  </div>

  <!-- BUTTON -->
  <div class="flex justify-center mt-10">
    <a
      href="{{ route('berita') }}"
      class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-full font-semibold transition"
    >
      Lebih Banyak
    </a>
  </div>
</section>

@endsection
