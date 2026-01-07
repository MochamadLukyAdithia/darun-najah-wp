<header class="bg-white fixed top-0 w-full z-50 shadow-sm">
  <div class="container mx-auto px-4 lg:px-28 py-3 sm:py-4 md:py-6">
    <nav
      class="flex items-center w-full justify-between py-3 gap-4"
      role="navigation"
      aria-label="Main navigation"
    >
      <div class="flex gap-2 sm:gap-3 items-center min-w-0 flex-1 lg:flex-initial">
        <img
          src="{{ asset('logo.png') }}"
          alt="Logo Pondok Pesantren Darun Najah Al-'Irfany"
          width="80"
          height="80"
          class="flex-shrink-0 w-12 h-12 sm:w-16 sm:h-16  md:w-20 md:h-20"
        />
        <div class="flex flex-col min-w-0 flex-1">
          <p class="font-island text-xs Fsm:text-sm truncate">Pondok Pesantren</p>
          <h1 class="font-black text-xs sm:text-sm md:text-base lg:text-xl text-[#1FE926] leading-tight">
            DARUN NAJAH AL-'IRFANY
          </h1>
          <p class="text-[10px] sm:text-xs md:text-sm text-gray-600 truncate">Jember - Jawa Timur</p>
        </div>
      </div>

      <ul class="hidden lg:flex items-center gap-6" role="menubar">
        @php
          $currentPath = Request::path() == '/' ? '/' : '/' . Request::path();
        @endphp

        {{-- Beranda --}}
        @php $isHomeActive = $currentPath == '/'; @endphp
        <li>
          <a href="/"
            class="@if($isHomeActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
                    @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif transition-colors"
            >Beranda</a
          >
        </li>

        {{-- Profil --}}
        @php $isProfileActive = $currentPath == '/profile'; @endphp
        <li>
          <a href="/profile"
            class="@if($isProfileActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
                    @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif transition-colors"
            >Profil</a
          >
        </li>

        {{-- Pendidikan --}}
        @php $isPendidikanActive = $currentPath == '/pendidikan'; @endphp
        <li>
          <a href="/pendidikan"
            class="@if($isPendidikanActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
                    @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif transition-colors"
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
            <a href="/berita"
            class="@if($isBeritaActive) 
                    bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538]
                   @else 
                    text-gray-700 px-4 py-2 hover:text-[#25A244] 
                   @endif
                   flex items-center gap-1 transition-colors"
          >
            {{ $rubrikLabel }}
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-[2px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </a>

          {{-- Dropdown Menu --}}
          <ul
            class="absolute left-0 top-full opacity-0 invisible
                   group-hover:opacity-100 group-hover:visible
                   transition-all duration-300 ease-out
                   bg-white shadow-lg rounded-lg mt-1 w-40 py-2"
          >
            <li>
              <a href="/berita"
                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-[#25A244] transition-colors"
              >
                Berita
              </a>
            </li>
            <li>
              <a href="/artikel"
                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-[#25A244] transition-colors"
              >
                Artikel
              </a>
            </li>
          </ul>
        </li>

        {{-- PPDB --}}
        @php $isPPDBActive = $currentPath == '/ppdb'; @endphp
        <li>
          <a href="/ppdb" 
            class="@if($isPPDBActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
                    @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif transition-colors"
            >PPDB</a
          >
        </li>

        {{-- Kontak Kami --}}
        @php $isKontakActive = $currentPath == '/kontak'; @endphp
        <li>
          <a href="/kontak"
            class="@if($isKontakActive) bg-[#25A244] px-4 py-2 text-white rounded-full hover:bg-[#1e8538] 
                    @else text-gray-700 px-4 py-2 hover:text-[#25A244] @endif transition-colors"
            >Kontak Kami</a
          >
        </li>
      </ul>

      <button 
        type="button" 
        class="lg:hidden flex flex-col justify-center items-center w-10 h-10 flex-shrink-0 focus:outline-none focus:ring-2 focus:ring-[#25A244] rounded burger-menu" 
        onclick="toggleMobileMenu()"
        aria-label="Toggle mobile menu"
      >
        <span class="burger-line w-6 h-0.5 bg-gray-600 block transition-all"></span>
        <span class="burger-line w-6 h-0.5 bg-gray-600 block mt-1.5 transition-all"></span>
        <span class="burger-line w-6 h-0.5 bg-gray-600 block mt-1.5 transition-all"></span>
      </button>
    </nav>
  </div>

  {{-- Mobile Menu --}}
  <div class="lg:hidden mobile-menu hidden bg-white border-t border-gray-200" id="mobileMenu">
    <div class="container mx-auto px-4 py-4">
      <ul class="space-y-2">
        <li><a href="/" class="block @if($isHomeActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Beranda</a></li>
        <li><a href="/profile" class="block @if($isProfileActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Profil</a></li>
        <li><a href="/pendidikan" class="block @if($isPendidikanActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Pendidikan</a></li>
        <li><a href="/berita" class="block @if($isBeritaActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Berita</a></li>
        <li><a href="/artikel" class="block @if($currentPath == '/artikel') bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Artikel</a></li>
        <li><a href="/ppdb" class="block @if($isPPDBActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">PPDB</a></li>
        <li><a href="/kontak" class="block @if($isKontakActive) bg-[#25A244] text-white @else text-gray-700 hover:text-[#25A244] @endif px-4 py-3 rounded-lg transition-colors">Kontak Kami</a></li>
      </ul>
    </div>
  </div>
</header>