<header class="bg-white fixed top-0 w-full z-50 shadow-sm">
  <div class="w-[90%] md:container md:px-28 md:w-full mx-auto px-4">
    <nav
      class="flex items-center w-full justify-between py-3"
      role="navigation"
      aria-label="Main navigation"
    >
      <div class="flex gap-3 items-center">
        <img
          src="{{ asset('logo.png') }}"
          alt="Logo Pondok Pesantren Darun Najah Al-'Irfany"
          width="80"
          height="80"
          class="flex-shrink-0"
        />
        <div class="flex flex-col min-w-0">
          <p class="font-island text-sm sm:text-base">Pondok Pesantren</p>
          <h1 class="font-black text-sm md:text-xl text-[#1FE926] leading-tight">
            DARUN NAJAH AL-'IRFANY
          </h1>
          <p class="text-xs sm:text-sm text-gray-600">Jember - Jawa Timur</p>
        </div>
      </div>

<ul class="hidden lg:flex items-center gap-6" role="menubar">
  @php
    $currentPath = Request::path() == '/' ? '/' : '/' . Request::path();
  @endphp

  {{-- Beranda --}}
  @php $isHomeActive = $currentPath == '/'; @endphp
  <li>
    <a
      href="/"
      class="@if($isHomeActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
              @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif"
      >Beranda</a
    >
  </li>

  {{-- Profil --}}
  @php $isProfileActive = $currentPath == '/profile'; @endphp
  <li>
    <a
      href="/profile"
      class="@if($isProfileActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
              @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif"
      >Profil</a
    >
  </li>

  {{-- Pendidikan --}}
  @php $isPendidikanActive = $currentPath == '/pendidikan'; @endphp
  <li>
    <a
      href="/pendidikan"
      class="@if($isPendidikanActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
              @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif"
      >Pendidikan</a
    >
  </li>

  {{-- Berita dengan Dropdown --}}
@php
    $currentPath = request()->path();

    if ($currentPath === 'berita') {
        $rubrikLabel = 'Berita';
    } elseif ($currentPath === 'artikel') {
        $rubrikLabel = 'Artikel';
    } else {
        $rubrikLabel = 'Rubrik';
    }

    $isBeritaActive = in_array($currentPath, ['berita', 'artikel']);
@endphp
<li class="relative group">
  <a
    href="/berita"
    class="@if($isBeritaActive) 
            bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538]
           @else 
            text-gray-700 px-4 py-2 hover:text-[#25A244] 
           @endif
           flex items-center gap-1 transition"
  >
    {{ $rubrikLabel }}
    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-[2px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
    </svg>
  </a>

  {{-- Dropdown Menu --}}
  <ul
    class="absolute left-0 top-9 opacity-0 invisible
           group-hover:opacity-100 group-hover:visible
           transition-all duration-300 ease-out
           bg-white shadow-lg rounded-lg mt-1 w-40 py-2"
  >
    <li>
      <a
        href="/berita"
        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-[#25A244]"
      >
        Berita
      </a>
    </li>
    <li>
      <a
        href="/artikel"
        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-[#25A244]"
      >
        Artikel
      </a>
    </li>
  </ul>
</li>




  {{-- PPDB --}}
  @php $isPPDBActive = $currentPath == '/ppdb'; @endphp
  <li>
    <a
      href="/ppdb"
      class="@if($isPPDBActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
              @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif"
      >PPDB</a
    >
  </li>

  {{-- Kontak Kami --}}
  @php $isKontakActive = $currentPath == '/kontak'; @endphp
  <li>
    <a
      href="/kontak"
      class="@if($isKontakActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
              @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif"
      >Kontak Kami</a
    >
  </li>
</ul>


      <div class="hidden md:flex">
        <div class="flex items-center gap-3 border-2 border-[#25A244] pl-4 pr-6 py-2 rounded-full">
      <svg xmlns="http://www.w3.org/2000/svg" 
          width="22" height="22" 
          viewBox="0 0 24 24" 
          fill="none" stroke="#25A244" stroke-width="2" 
          stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>


          <input type="search" placeholder="Pencarian" class="text-black/70 bg-transparent border-none outline-none text-sm w-24" />
        </div>
      </div>

      <button type="button" class="lg:hidden flex flex-col justify-center items-center w-8 h-8 p-1 focus:outline-none burger-menu ml-6" onclick="toggleMobileMenu()">
        <span class="burger-line w-6 h-0.5 bg-gray-600 block"></span>
        <span class="burger-line w-6 h-0.5 bg-gray-600 block mt-1"></span>
        <span class="burger-line w-6 h-0.5 bg-gray-600 block mt-1"></span>
      </button>
    </nav>
  </div>

  {{-- Mobile Menu --}}
  <div class="lg:hidden mobile-menu hidden bg-white border-t border-gray-200 " id="mobileMenu">
    <div class="container mx-auto px-4 py-4">
      <ul class="space-y-3 mb-4">
        {{-- Logika Penentuan Tautan Aktif untuk Mobile --}}
        {{-- Beranda --}}
        <li><a href="/" class="block @if($isHomeActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">Beranda</a></li>
        {{-- Profil --}}
        <li><a href="/profile" class="block @if($isProfileActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">Profil</a></li>
        {{-- Pendidikan --}}
        <li><a href="/pendidikan" class="block @if($isPendidikanActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">Pendidikan</a></li>
        {{-- Berita --}}
        <li><a href="/berita" class="block @if($isBeritaActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">Berita</a></li>
        {{-- PPDB --}}
        <li><a href="/ppdb" class="block @if($isPPDBActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">PPDB</a></li>
        {{-- Kontak Kami --}}
        <li><a href="/kontak" class="block @if($isKontakActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg">Kontak Kami</a></li>
      </ul>

      <div class="flex items-center gap-3 border-2 border-[#25A244] pl-4 pr-6 py-3 rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" 
          width="22" height="22" 
          viewBox="0 0 24 24" 
          fill="none" stroke="#25A244" stroke-width="2" 
          stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
        <input type="search" placeholder="Pencarian" class="text-black/70 bg-transparent border-none outline-none text-sm flex-1" />
      </div>
    </div>
  </div>
      <link href="src/output.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Island+Moments&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</header>