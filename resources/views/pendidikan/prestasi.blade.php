@extends('layouts.app')

@section('title', 'Pendidikan')

@section('content')
<!-- Hero Section -->
<section class="bg-green-100 py-16 px-4 pt-64">
    <div class="max-w-6xl mx-auto text-center">
        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
            </svg>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-800">Prestasi Siswa/i Pondok Pesantren</h1>
    </div>
</section>

<!-- Filter Tabs -->
<section class="py-8 px-4 bg-white">
<div class="flex flex-wrap justify-center gap-4 mb-12">
    <!-- Semua (default aktif) -->
    <button onclick="filterPrestasi('semua')" 
            data-filter="semua"
            class="filter-btn px-8 py-3 bg-green-500 text-white rounded-full font-semibold
                   transition-all duration-300
                   hover:bg-green-600 hover:shadow-lg hover:-translate-y-0.5
                   focus:outline-none focus:ring-2 focus:ring-green-400">
        Semua
    </button>

    <!-- Akademik -->
    <button onclick="filterPrestasi('akademik')" 
            data-filter="akademik"
            class="filter-btn px-8 py-3 bg-white text-green-600 border-2 border-green-500 rounded-full font-semibold
                   transition-all duration-300
                   hover:bg-green-500 hover:text-white hover:shadow-lg hover:-translate-y-0.5
                   focus:outline-none focus:ring-2 focus:ring-green-400">
        Akademik
    </button>

    <!-- Non Akademik -->
    <button onclick="filterPrestasi('non akademik')" 
            data-filter="non akademik"
            class="filter-btn px-8 py-3 bg-white text-green-600 border-2 border-green-500 rounded-full font-semibold
                   transition-all duration-300
                   hover:bg-green-500 hover:text-white hover:shadow-lg hover:-translate-y-0.5
                   focus:outline-none focus:ring-2 focus:ring-green-400">
        Non Akademik
    </button>
</div>
</section>

<!-- Prestasi Cards Grid -->
<section class="py-12 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            @foreach($prestasi as $item)
            <!-- Card Item -->
            <div 
    class="prestasi-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition"
    data-kategori="{{ strtolower($item->kategori) }}"
>
                <!-- Image -->
                <div class="relative h-64 bg-gray-200">
                    <img src="{{ asset('storage/' . $item->gambar) }}" 
                         alt="{{ $item->nama_siswa }}" 
                         class="w-full h-full object-cover">
                </div>
                
                <!-- Content -->
                <div class="p-5">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">{{ $item->nama }}</h3>
                    
                    <!-- Prestasi Info -->
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-gray-800">Prestasi:</span> 
                                    {{ $item->nama_prestasi }}
                                </p>
                            </div>
                        </div>

                        <!-- Penyelenggara Info -->
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                    <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-gray-800">Penyelenggara:</span> 
                                    {{ $item->nama_penyelenggara }}
                                </p>
                            </div>
                        </div>

                        <!-- Tingkat Info -->
                        <div class="flex items-start gap-3">
                            <div class="w-5 h-5 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-gray-800">Tingkat:</span> 
                                    {{ $item->tingkat }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach 

        </div>

        <!-- Pagination (if needed) -->
       <div class="mt-12 pagination-green">
            {{ $prestasi->onEachSide(1)->links() }}
        </div>

    </div>
</section>

<!-- CTA Section -->
<x-cta />
<script>
    document.addEventListener('DOMContentLoaded', () => {
    filterPrestasi('semua');
});
function filterPrestasi(kategori) {
    const buttons = document.querySelectorAll('.filter-btn');
    const cards   = document.querySelectorAll('.prestasi-card');

    /* Reset button style */
    buttons.forEach(btn => {
        btn.classList.remove('bg-green-500', 'text-white');
        btn.classList.add('bg-white', 'text-green-600', 'border-2', 'border-green-500');
    });

    /* Active button */
    const activeBtn = document.querySelector(`[data-filter="${kategori}"]`);
    activeBtn.classList.remove('bg-white', 'text-green-600', 'border-2', 'border-green-500');
    activeBtn.classList.add('bg-green-500', 'text-white');

    /* FILTER CARD */
    cards.forEach(card => {
        const cardKategori = card.dataset.kategori;

        if (kategori === 'semua') {
            card.classList.remove('hidden');
        } else {
            if (cardKategori === kategori) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        }
    });
}
</script>
@endsection