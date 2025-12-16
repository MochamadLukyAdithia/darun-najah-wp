@extends('layouts.app')
@section('title', 'Berita Darun Najah Al-’Irfany Jember')
@section('content')

<!-- HERO -->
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

<!-- DETAIL BERITA -->
<section class="max-w-4xl mx-auto px-4 mt-12">
  <!-- META -->
  <div class="flex items-center justify-between mb-6">
    <span class="inline-block bg-yellow-200 text-xs font-semibold px-4 py-1 rounded-full">
      NEWS
    </span>
    <span class="text-sm text-gray-500">
      Diposting 17 - 09 - 2025
    </span>
  </div>

  <!-- JUDUL -->
  <h2 class="text-2xl md:text-3xl font-bold text-center mb-8">
    Santri Darun Najah Gelar Upacara HUT RI 2025 ke-80 dengan Khidmat
  </h2>

  <!-- GAMBAR UTAMA -->
  <img
    src="/images/berita-detail.jpg"
    alt="Upacara HUT RI"
    class="w-full rounded-2xl mb-8"
  />

  <!-- ISI BERITA -->
  <div class="text-gray-700 leading-relaxed space-y-5 text-sm md:text-base">
    <p>
      Pada 17 Agustus 2025, seluruh santri dan dewan guru Yayasan Pondok
      Pesantren Darun Najah melaksanakan upacara peringatan Hari Ulang Tahun
      Republik Indonesia ke-80 di halaman madrasah.
    </p>

    <p>
      Upacara berlangsung dengan khidmat, dipimpin oleh salah satu santri
      sebagai komandan upacara. Seluruh peserta, mulai dari santri putra,
      santri putri, hingga para ustadz dan ustadzah, mengikuti rangkaian acara
      dengan penuh semangat nasionalisme.
    </p>

    <p>
      Kepala MA Darun Najah, Ibu Anistatul Musrifah, S.Pd.I, bertindak sebagai
      pembina upacara. Dalam amanatnya, beliau menyampaikan pentingnya
      meneladani perjuangan para pahlawan serta mengisi kemerdekaan dengan
      prestasi dan pengabdian.
    </p>

    <p>
      Selain upacara, acara juga dimeriahkan dengan lomba-lomba khas 17
      Agustus seperti balap karung, tarik tambang, dan cerdas cermat antar
      santri. Kegiatan ini semakin mempererat ukhuwah Islamiyah sekaligus
      menumbuhkan jiwa nasionalisme.
    </p>

    <p>
      Dengan semangat kebersamaan, Yayasan Pondok Pesantren Darun Najah
      berkomitmen untuk terus mendidik generasi muda yang memiliki ilmu,
      iman, dan cinta tanah air.
    </p>
  </div>
</section>

<!-- BACA BERITA LAINNYA -->
<section class="max-w-7xl mx-auto px-4 mt-16 mb-20">
  <h3 class="text-xl font-bold mb-8">Baca Berita Lainnya</h3>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- CARD -->
    <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
      <img src="/images/berita1.jpg" class="w-full h-48 object-cover" />
      <div class="p-4">
        <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full mb-3">
          NEWS
        </span>
        <h4 class="font-semibold text-base mb-2">
          Santri MA Darun Najah Gelar Khataman Al-Qur’an
        </h4>
        <p class="text-sm text-gray-600 mb-3">
          Keluarga besar MA Darun Najah melaksanakan khataman Al-Qur’an...
        </p>
        <a href="#" class="text-green-600 text-sm font-medium hover:underline">
          Baca Selengkapnya
        </a>
      </div>
    </article>

    <!-- duplikasi card -->
  </div>

  <!-- BUTTON -->
  <div class="flex justify-center mt-10">
    <a
      href="#"
      class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-full font-semibold transition"
    >
      Lebih Banyak
    </a>
  </div>
</section>

@endsection
