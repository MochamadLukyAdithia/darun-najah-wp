@extends('layouts.app')
@section('title', 'Berita Darun Najah Al-Irfany Jember')
@section('content')

<!-- HERO / TITLE -->
<x-hero>
    BERITA TERKINI PP DARUN NAJAH<br />
        AL-'IRFANY JEMBER
</x-hero>

<!-- FILTER -->
<section class="max-w-7xl mx-auto px-4 mt-8">
  <div class="flex flex-col md:flex-row gap-4 justify-between">
    <!-- Date Filter -->
    <div class="flex items-center gap-2 border border-green-500 rounded-lg px-4 py-2 w-fit">
      <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
      </svg>
      <input 
        type="month" 
        id="bulanFilter"
        value="{{ request('bulan') }}"
        class="text-sm font-medium border-none focus:outline-none focus:ring-0 bg-transparent cursor-pointer"
      />
    </div>

    <!-- Search Input -->
    <div class="flex gap-2 w-full md:w-auto">
      <div class="relative flex-1 md:w-72">
        <input
          type="text"
          id="searchInput"
          value="{{ request('search') }}"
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
      
      <!-- Reset Button -->
      <button 
        id="resetBtn"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition font-medium hidden"
      >
        Reset
      </button>
    </div>
  </div>
</section>

<!-- TERAKHIR DI POSTING -->
<section class="max-w-7xl mx-auto px-4 mt-12">
  <h2 class="text-xl font-bold mb-6" id="sectionTitle">Terakhir di Posting</h2>
  
  <!-- Loading Indicator -->
  <div id="loadingIndicator" class="hidden text-center py-12">
    <svg class="animate-spin h-10 w-10 text-green-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    <p class="text-gray-500 mt-4">Memuat berita...</p>
  </div>

  <!-- Berita Container -->
  <div id="beritaContainer">
    @if($berita->count() > 0)
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($berita as $item)
      <!-- CARD -->
      <article class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden">
        <img src="{{ asset('storage/' . $item->image) }}" class="w-full h-48 object-cover" />
        <div class="p-4">
          <div class="flex items-center justify-between mb-3">
            <span class="inline-block bg-yellow-200 text-xs font-semibold px-3 py-1 rounded-full">
              NEWS
            </span>

            <span class="inline-block text-xs font-light px-3 py-1 rounded-full text-gray-500">
              {{ $item->created_at->translatedFormat('d F Y') }}
            </span>
          </div>

          <h3 class="font-semibold text-base mb-2">
            {{ $item->title }}
          </h3>
          <p class="text-sm text-gray-600 mb-3">
            {{ Str::limit(strip_tags($item->content), 120) }}
          </p>
          <a href="{{ route('detail-berita', ['id' => $item->id_news]) }}" class="text-green-600 text-sm font-medium hover:underline">
            Baca Selengkapnya
          </a>
        </div>
      </article>
      @endforeach
    </div>
    @else
    <div class="text-center py-12">
      <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <p class="text-gray-500 text-lg">Tidak ada berita yang ditemukan</p>
    </div>
    @endif
  </div>
</section>

<!-- PAGINATION -->
<section class="max-w-7xl mx-auto px-4 my-12">
   <div class="mt-12 pagination-green" id="paginationContainer">
      {{ $berita->appends(request()->query())->onEachSide(1)->links() }}
   </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bulanFilter = document.getElementById('bulanFilter');
    const searchInput = document.getElementById('searchInput');
    const resetBtn = document.getElementById('resetBtn');
    const beritaContainer = document.getElementById('beritaContainer');
    const paginationContainer = document.getElementById('paginationContainer');
    const sectionTitle = document.getElementById('sectionTitle');
    const loadingIndicator = document.getElementById('loadingIndicator');
    
    let searchTimeout;

    // Function to fetch berita
    function fetchBerita(page = 1) {
        const bulan = bulanFilter.value;
        const search = searchInput.value;
        
        // Show loading
        loadingIndicator.classList.remove('hidden');
        beritaContainer.classList.add('opacity-50');
        
        // Build URL with parameters
        const params = new URLSearchParams();
        if (bulan) params.append('bulan', bulan);
        if (search) params.append('search', search);
        if (page > 1) params.append('page', page);
        
        const url = `{{ route('berita') }}?${params.toString()}`;
        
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
            updateTitle(search, bulan);
            
            // Update content
            beritaContainer.innerHTML = data.html;
            paginationContainer.innerHTML = data.pagination;
            
            // Hide loading
            loadingIndicator.classList.add('hidden');
            beritaContainer.classList.remove('opacity-50');
            
            // Show/hide reset button
            if (bulan || search) {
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
            beritaContainer.classList.remove('opacity-50');
        });
    }
    
    // Update section title
    function updateTitle(search, bulan) {
        if (search) {
            sectionTitle.textContent = `Hasil Pencarian "${search}"`;
        } else if (bulan) {
            const date = new Date(bulan + '-01');
            const monthName = date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            sectionTitle.textContent = `Berita Bulan ${monthName}`;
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
                fetchBerita(page);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    }
    
    // Date filter change event
    bulanFilter.addEventListener('change', function() {
        fetchBerita();
    });
    
    // Search input with debounce
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            fetchBerita();
        }, 500); // Wait 500ms after user stops typing
    });
    
    // Reset button
    resetBtn.addEventListener('click', function() {
        bulanFilter.value = '';
        searchInput.value = '';
        fetchBerita();
    });
    
    // Initial pagination handlers
    attachPaginationHandlers();
});
</script>

@endsection