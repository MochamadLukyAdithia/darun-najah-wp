@extends('layouts.app')
@section('title', 'Artikel PP Darun Najah Al-’Irfany Jember')
@section('content')
{{-- @dd($artikel) --}}
<section class="">

    <!-- HERO -->

<x-hero>
   ARTIKEL YANG DITERBITKAN OLEH PP<br/>
                    DARUN NAJAH AL-IRFANY JEMBER
</x-hero>


    <!-- FILTER -->
    {{-- <div class="max-w-6xl mx-auto px-4 mt-10">
        <div class="flex flex-col md:flex-row md:justify-between gap-4">

            <button class="flex items-center gap-2 border border-green-600 text-green-700 px-4 py-2 rounded-lg w-fit">
                <span class="material-symbols-outlined text-base">calendar_month</span>
                Tahun 2025
            </button>

            <div class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-green-600">
                    search
                </span>
                <input
                    type="text"
                    placeholder="Cari Kegiatan Disini"
                    class="w-full pl-10 pr-4 py-2 border border-green-600 rounded-lg focus:outline-none"
                />
            </div>

        </div>
    </div> --}}

    <!-- META -->
    <div class="max-w-6xl mx-auto px-4 mt-10 flex justify-between items-center">
        <span class="bg-yellow-400 text-sm font-semibold px-4 py-1 rounded-full">
            Artikel
        </span>
        <span class="text-sm text-gray-500">
            Terbit : 28 April 2025
        </span>
    </div>

    <!-- JUDUL -->
    <div class="max-w-4xl mx-auto px-4 mt-6 text-center">
        <h2 class="text-xl md:text-2xl font-bold underline leading-relaxed">
            {{ $artikel->title }}
        </h2>
        <p class="text-sm text-gray-600 mt-3">
            Oleh {{ $artikel->writer }}
        </p>
    </div>

    <!-- PDF VIEWER -->
    <div class="max-w-5xl mx-auto px-4 mt-10">
        <div class="border rounded-lg overflow-hidden shadow">
            <div class="bg-gray-100 flex justify-between items-center px-4 py-2 text-sm">
                <span class="font-medium">
                    {{ $artikel->title }}
                </span>
                <a href="{{ asset('storage/' . $artikel->article) }}" download class="flex items-center gap-1 text-orange-600 font-semibold">
                    <span class="material-symbols-outlined text-base">download</span>
                    Download
                </a>
            </div>

            <!-- iframe pdf -->
            <iframe
                src="{{ asset('storage/' . $artikel->article) }}#toolbar=0"
                class="w-full h-[600px]"
            ></iframe>
        </div>
    </div>

    <!-- BUTTON KEMBALI -->
    <div class="flex justify-center mt-12 mb-20">
        <a
            href="{{ route('artikel') }}"
            class="bg-green-500 hover:bg-green-600 text-white px-12 py-3 rounded-full font-semibold transition"
        >
            Kembali
        </a>
    </div>

</section>

@endsection
