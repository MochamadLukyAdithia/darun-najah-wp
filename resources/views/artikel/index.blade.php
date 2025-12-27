@extends('layouts.app')
@section('title', 'Artikel PP Darun Najah Al-Irfany Jember')
@section('content')

<section class="">
<x-hero>
    ARTIKEL YANG DITERBITKAN OLEH PP<br/>
    DARUN NAJAH AL-IRFANY JEMBER
</x-hero>
            
    <!-- FILTER -->
    <div class="max-w-6xl mx-auto px-4 mt-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <!-- Tahun -->
            <div class="flex items-center gap-2 border border-green-600 text-green-700 px-4 py-2 rounded-lg w-fit">
                <span class="material-symbols-outlined text-base">calendar_month</span>
                <input 
                    type="number" 
                    id="tahunFilter"
                    value="{{ request('tahun', date('Y')) }}"
                    min="2000"
                    max="{{ date('Y') }}"
                    class="w-20 border-none focus:outline-none focus:ring-0 bg-transparent font-medium"
                    placeholder="Tahun"
                />
            </div>

            <!-- Search -->
            <div class="flex gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-80">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-green-600">
                        search
                    </span>
                    <input
                        type="text"
                        id="searchInput"
                        value="{{ request('search') }}"
                        placeholder="Cari Artikel Disini"
                        class="w-full pl-10 pr-4 py-2 border border-green-600 rounded-lg focus:outline-none"
                    />
                </div>

                <!-- Reset Button -->
                <button 
                    id="resetBtn"
                    class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-medium hidden"
                >
                    Reset
                </button>
            </div>

        </div>
    </div>

    <!-- LIST ARTIKEL -->
    <div class="max-w-6xl mx-auto px-4 mt-10">
        <h2 class="text-xl font-bold mb-6" id="sectionTitle">Terakhir di Posting</h2>

        <!-- Loading Indicator -->
        <div id="loadingIndicator" class="hidden text-center py-12">
            <svg class="animate-spin h-10 w-10 text-green-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="text-gray-500 mt-4">Memuat artikel...</p>
        </div>

        <!-- Artikel Container -->
        <div id="artikelContainer">
            @if($artikel->count() > 0)
            <div class="space-y-8">
                @foreach($artikel as $item)
                <!-- ITEM -->
                <div class="flex gap-4">
                    <img 
                        src="{{ asset('storage/' . $item->gambar) }}"
                        alt="Author"
                        class="w-20 h-20 rounded-full object-cover"
                    />
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Terbit : {{ $item->published_date->translatedFormat('d F Y') }}</p>
                        <a href="{{ route('detail-artikel', ['id' => $item->id_article]) }}">
                            <h3 class="font-semibold hover:text-green-700 cursor-pointer underline">
                                {{ $item->title }}
                            </h3>
                        </a>
                        <p class="text-sm text-gray-600 mt-1">
                            Penerbit : {{ $item->publisher }}
                        </p>
                        <p class="text-sm text-gray-600">
                            Oleh {{ $item->writer }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-gray-500 text-lg">Tidak ada artikel yang ditemukan</p>
            </div>
            @endif
        </div>

        <!-- Pagination -->
        <div class="mt-12 pagination-green" id="paginationContainer">
            {{ $artikel->appends(request()->query())->onEachSide(1)->links() }}
        </div>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tahunFilter = document.getElementById('tahunFilter');
    const searchInput = document.getElementById('searchInput');
    const resetBtn = document.getElementById('resetBtn');
    const artikelContainer = document.getElementById('artikelContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    const sectionTitle = document.getElementById('sectionTitle');
    const loadingIndicator = document.getElementById('loadingIndicator');
    
    let searchTimeout;

    // Function to fetch artikel
    function fetchArtikel(page = 1) {
        const tahun = tahunFilter.value;
        const search = searchInput.value;
        
        // Show loading
        loadingIndicator.classList.remove('hidden');
        artikelContainer.classList.add('opacity-50');
        
        // Build URL with parameters
        const params = new URLSearchParams();
        if (tahun) params.append('tahun', tahun);
        if (search) params.append('search', search);
        if (page > 1) params.append('page', page);
        
        const url = `{{ route('artikel') }}?${params.toString()}`;
        
        // Update browser URL without refresh
        window.history.pushState({}, '', url);
        
        // Fetch data
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Update title
            updateTitle(search, tahun);
            
            // Update content
            artikelContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;
            
            // Hide loading
            loadingIndicator.classList.add('hidden');
            artikelContainer.classList.remove('opacity-50');
            
            // Show/hide reset button
            if (tahun != '{{ date('Y') }}' || search) {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
            
            // Attach pagination click handlers
            attachPaginationHandlers();
        })
        .catch(error => {
            console.error('Error:', error);
            loadingIndicator.classList.add('hidden');
            artikelContainer.classList.remove('opacity-50');
        });
    }
    
    // Update section title
    function updateTitle(search, tahun) {
        if (search) {
            sectionTitle.textContent = `Hasil Pencarian "${search}"`;
        } else if (tahun && tahun != '{{ date('Y') }}') {
            sectionTitle.textContent = `Artikel Tahun ${tahun}`;
        } else {
            sectionTitle.textContent = 'Terakhir di Posting';
        }
    }
    
    // Attach pagination handlers
    function attachPaginationHandlers() {
        const paginationLinks = paginationContainer.querySelectorAll('a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page') || 1;
                fetchArtikel(page);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    }
    
    // Tahun filter change event
    tahunFilter.addEventListener('change', function() {
        fetchArtikel();
    });
    
    // Search input with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetchArtikel();
        }, 500); // Wait 500ms after user stops typing
    });
    
    // Reset button
    resetBtn.addEventListener('click', function() {
        tahunFilter.value = '{{ date('Y') }}';
        searchInput.value = '';
        fetchArtikel();
    });
    
    // Initial pagination handlers
    attachPaginationHandlers();
});
</script>

@endsection