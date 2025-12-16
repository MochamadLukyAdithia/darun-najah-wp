@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-green-600 to-green-500 pb-40 px-4 pt-72">
    <div class="absolute inset-0 opacity-20">
        <!-- Background pattern/image placeholder -->
    </div>
    <div class="max-w-6xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">Profil MA Darun Najah</h1>
        <p class="text-xl text-gray-800">Mengenal lebih dekat sejarah, visi misi, dan struktur organisasi madrasah</p>
    </div>
</section>

<!-- Sejarah Singkat Section -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-8 items-center">    
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Sejarah Singkat</h2>
                <p class="text-gray-600 leading-relaxed">
                    {!! $sejarah->deskripsi !!}
                </p>
            </div>
            <div>
                <img src="{{ $sejarah->gambar ? asset('storage/' . $sejarah->gambar) : null }}" alt="MA Darun Najah" 
                     class="w-full h-96 object-cover rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Visi Kami Section -->
<section class="py-16 px-4 bg-yellow-50">
    <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Visi Kami</h2>
        <p class="text-lg text-gray-700 italic max-w-4xl mx-auto">
            "Menjadi lembaga pendidikan Islam yang unggul dalam prestasi, berlandaskan Al-Qur'an dan Sunnah, 
            serta melahirkan generasi yang berakhlak mulia, cerdas, dan mandiri."
        </p>
    </div>
</section>

<!-- Misi Kami Section -->
<section class="py-16 px-4 bg-yellow-50"> 
    <div class="max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-12">Misi Kami</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Misi 1 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Membentuk karakter santri yang beriman, bertakwa, berakhlak mulia, dan berjiva mandiri.
                </p>
            </div>

            <!-- Misi 2 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Menciptakan lingkungan pesantren yang Islami dan berwawasan luas.
                </p>
            </div>

            <!-- Misi 3 -->
            <div class="bg-white p-8 rounded-lg shadow-md text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <p class="text-gray-700">
                    Mengembangkan minat, bakat, serta keterampilan santri.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Dewan Pengasuh Section -->
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Dewan Pengasuh</h2>
            <p class="text-gray-600">Jajaran Dewan Pengasuh Pondok</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Pengasuh 1 -->
            @foreach($pengasuh as $p)
                <div class="text-center">
                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_lengkap }}" 
                        class="w-40 h-52 object-cover rounded-lg shadow-lg mx-auto mb-4">
                    <h3 class="font-bold text-gray-800">{{ $p->nama_lengkap }}</h3>
                    <p class="text-sm text-gray-600">{{ $p->jabatan }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 px-4 bg-green-100">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Mari Bergabung Bersama Kami</h2>
        <p class="text-gray-700 mb-8">
            MA Darun Najah berkomitmen untuk mencetak generasi Qur'ani yang cerdas, berakhlak mulia, dan mandiri. 
            Mari bergabung menjadi bagian dari keluarga besar Darun Najah Patrang Jember.
        </p>
        <div class="flex justify-center gap-4">
            <a href="mailto:{{ config('app.email') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 bg-white text-gray-700 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                Kirim Email
            </a>
            <a href="https://wa.me/{{ config('app.whatsapp') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection