<footer class="bg-[#F0F0F0] text-[#1B1D21] pt-16 pb-8 mt-20">
  <div class="container mx-auto px-10">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
      <!-- Kolom Logo dan Alamat -->
      <div class="lg:col-span-2">
        <div class="flex items-center gap-3 mb-4">
          <div class="flex gap-4 items-center justify-center">
            <img src="{{ asset('logo.png') }}" alt="Logo" width="80" />
            <div class="flex flex-col">
              <p class="font-island">Pondok Pesantren</p>
              <h1 class="font-black text-xm text-[#1FE926]">DARUN NAJAH AL-'IRFANY</h1>
              <h1 class="text-sm">Jember - Jawa Timur</h1>
            </div>
          </div>
        </div>

          <div class="text-sm text-[#1B1D21] space-y-2">
 <div class="flex items-start gap-3">
  <span class="material-symbols-outlined text-green-600 mt-1">location_on</span>

  @php
      // Default alamat jika gmaps kosong atau tidak valid
      $defaultAddress = 'Jalan Dr. Soebandi Gg. Kurma No. 01<br/>Link. Patrang Tengah';
      $gmaps = $socials?->gmaps ?? null;

      // Cek apakah gmaps ada dan berisi "embed"
      $isValidEmbed = $gmaps && str_contains($gmaps, 'embed');
  @endphp

  @if ($isValidEmbed)
      <div class="w-full max-w-xs">
        <iframe
          src="{{ $gmaps }}"
          class="w-full h-32 rounded-lg border"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>

      
      </div>
  @else
      <p class="text-sm">{!! $defaultAddress !!}</p>
  @endif
</div>




        <div class="flex items-center gap-3 mt-3">
            <span class="material-symbols-outlined text-green-600">call</span>
            <p>+62 89624314435</p>
        </div>

        <div class="flex items-center gap-3 mt-3">
            <span class="material-symbols-outlined text-green-600">mail</span>
            <p>ppdanai01@gmail.com</p>
        </div>

        </div>
      </div>

      <!-- Kolom Link Cepat -->
      <div>
        <h3 class="font-semibold mb-3">Link Cepat</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="{{ route('home') }}" class="hover:text-[#25A244]">Beranda</a></li>
          <li><a href="{{ route('profil-pesantren') }}" class="hover:text-[#25A244]">Profil</a></li>
          <li><a href="{{ route('pendidikan') }}" class="hover:text-[#25A244]">Pendidikan</a></li>
          <li><a href="{{ route('berita') }}" class="hover:text-[#25A244]">Berita</a></li>
          <li><a href="{{ route('kontak') }}" class="hover:text-[#25A244]">Kontak Kami</a></li>
        </ul>
      </div>

      <!-- Kolom Kegiatan -->
      <div>
        <h3 class="font-semibold mb-3">Kegiatan</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="{{route('berita')}}" class="hover:text-[#25A244]">Santri Mengajar</a></li>
          <li><a href="{{route('berita')}}" class="hover:text-[#25A244]">Kajian Akhlak</a></li>
          <li><a href="{{route('berita')}}" class="hover:text-[#25A244]">Program Tahfidz</a></li>
          <li><a href="{{route('berita')}}" class="hover:text-[#25A244]">Majelis Dzikir</a></li>
        </ul>
      </div>

      <!-- Kolom Sosial Media -->
      <div>
        <h3 class="font-semibold mb-3">Ikuti Kami</h3>
        <div class="flex gap-4">
          <a href="{{ $socials->facebook }}"><img src="{{ asset('assets/icons/footer/facebook.svg') }}" alt="Facebook"  sizes="36"/></a>
          <a href="{{ $socials->instagram }}"><img src="{{ asset('assets/icons/footer/instagram.svg') }}" alt="Instagram" sizes="36" /></a>
          <a href="{{ $socials->youtube }}"><img src="{{ asset('assets/icons/footer/youtube.svg') }}" alt="YouTube" sizes="36" /></a>
          <a href="{{ $socials->shopee }}"><img src="{{ asset('assets/icons/footer/shopee.svg') }}" alt="Shopee" sizes="36" /></a>
        </div>
      </div>
    </div>

    <div class="border-t border-gray-300  pt-6 text-center text-sm">
      <p>&copy; {{ date('Y') }} Pondok Pesantren Darun Najah Al-'Irfany. All rights reserved.</p>
    </div>
  </div>
</footer>
