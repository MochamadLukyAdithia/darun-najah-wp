@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- @dd($banner->gambar) --}}
    <div class="absolute flex justify-center w-full ml-20 -top-10 -z-10">
        <div class="bg-[#BAF5BC] w-80 h-80 rounded-full"></div>
    </div>
    <div class="relative pt-52">
        <div
            class="absolute -bottom-0 bg-[#FEC00F] w-20 h-20 -left-14 rounded-full"
        >
    </div>
        <section id="hero" class="mx-auto relative max-w-7xl px-10 py-10">
            <div
                class="flex flex-col-reverse md:flex-row justify-between items-center">
                <div class="flex flex-col gap-[20px] md:w-1/2">
                    <h1 class="font-semibold pt-10 md:pt-0">
                        Selamat Datang di Website Resmi
                    </h1>
                    <h2 class="text-3xl font-black">
                        Pondok Pesantran <br />
                        Darun Najah Al-’Irfany Jember
                    </h2>
                    <p>
                        Bersama MA Darun Najah, mari wujudkan <br />
                        generasi berilmu, berakhlak mulia, dan <br />siap menghadapi masa
                        depan
                    </p>
                    <a
                        href="#"
                        class="bg-[#08CB00] text-white px-14 rounded-2xl py-4 w-fit hover:bg-green-700 transition-colors"
                        >Baca Profil Pesantren</a
                    >
                </div>
               <img
                    src="{{ asset('storage/' . ($banner->gambar ?? 'assets/images/hero-image.png')) }}"
                    class="w-full max-w-[32rem] h-80 object-cover rounded-xl animate-float shadow-xl"
                    alt="Hero Image Pesantren"
                />

            </div>
        </section>
    </div>
<section id="promo" class="bg-[#CDF7CB] w-full py-14 mt-10">
    <div
        class="flex flex-col md:flex-row items-start px-10 md:px-0 md:items-center gap-12 justify-center mx-auto"
    >
        <div class="flex items-center gap-4">
            <div class="bg-[#FEC00FC7] rounded-full w-fit p-4 flex-shrink-0">
                <img src="{{ asset('assets/icons/statistik/lembaga.svg') }}" width="25" alt="Icon Institusi" />
            </div>
            <div class="flex flex-col">
                <h3 class="font-black text-2xl">{{ $statistik->lembaga_pendidikan ?? '-' }}</h3>
                <p>Lembaga Pendidikan</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="bg-[#FEC00FC7] rounded-full w-fit p-4 flex-shrink-0">
                <img src="{{ asset('assets/icons/statistik/santri.svg') }}" width="25               " alt="Icon Santri" />
            </div>
            <div class="flex flex-col">
                <h3 class="font-black text-2xl">
                    {{ ($statistik->santri_putra ?? 0) + ($statistik->santri_putri ?? 0) }}
                </h3>
                <p>Santri Aktif</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="bg-[#FEC00FC7] rounded-full w-fit p-4 flex-shrink-0">
                <img src="{{ asset('assets/icons/statistik/pengajar.svg') }}" width="25"  alt="Icon Tendik" />
            </div>
            <div class="flex flex-col">
                <h3 class="font-black text-2xl">{{ $statistik->pengajar ?? '-' }}</h3>
                <p>Tendik & Pendidik</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="bg-[#FEC00FC7] rounded-full w-fit p-4 flex-shrink-0">
                <img src="{{ asset('assets/icons/statistik/ekskul.svg') }}" width="25" alt="Icon Ekskul" />
            </div>
            <div class="flex flex-col">
                <h3 class="font-black text-2xl">{{ $statistik->ekstra_kurikuler ?? '-' }}</h3>
                <p>Ekstrakurikuler</p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="bg-[#FEC00FC7] rounded-full w-fit p-4 flex-shrink-0">
                <img src="{{ asset('assets/icons/statistik/usaha.svg') }}" width="25" alt="Icon Usaha" />
            </div>
            <div class="flex flex-col">
                <h3 class="font-black text-2xl">{{ $statistik->unit_usaha ?? '-' }}</h3>
                <p>Unit Usaha</p>
            </div>
        </div>
    </div>
</section>
    <section id="mengenal" class="container mx-auto px-10 mt-20">
        <div
            class="flex flex-col md:flex-row items-center gap-10 md:gap-20 relative justify-between"
        >
            <div class="flex flex-col gap-6 md:w-1/2 relative">
                <div
                    class="bg-[#1FE9264A]/60 w-16 h-16 -left-6 -mt-4 absolute -z-10 rounded-full"
                ></div>
                <h2 class="text-[#2F327D] font-bold text-3xl">
                    Pondok Pesantren Darun Najah <br />
                    Al-’Irfany Jember
                </h2>
                <p class="text-[#696984]">
                    Mengenal lebih dekat MA Darun Najah. Yayasan Pondok Pesantren Darun
                    Najah Al 'Irfany yang beralamat di Jl. Dr. Soebandi Gg. Kurma No.
                    01, Lingkungan Patrang Tengah, Kecamatan Patrang, Kabupaten Jember,
                    merupakan lembaga pendidikan Islam yang berkomitmen mencetak
                    generasi berilmu, berakhlak, dan berwawasan keislaman.
                </p>
            </div>
            <div class="relative md:w-1/2">
                <div
                    class="bg-[#F4C467] w-40 h-40 rounded-2xl -ml-4 -z-10 -mt-4 absolute"
                ></div>
                <div
                    class="bg-[#08CB0033]/70 w-40 h-40 rounded-2xl -ml-4 -bottom-4 -right-4 -z-10 -mt-4 absolute"
                ></div>

                <iframe
                    class="rounded-xl shadow-lg w-full md:h-[400px] aspect-video sm:h-[200px]"
                    src="https://www.youtube.com/embed/z8WN3OE1aPc"
                    title="YouTube video player - Pondok Darun Najah"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </section>

    <section class="bg-[#32E25D1F]/40 mt-20 relative w-full h-fit pb-20 pt-10">
        <div
            class="bg-[#FEC00F] w-20 h-20 rounded-full absolute bottom-0 -left-10 hidden md:block"
        ></div>
        <div
            class="bg-[#FEC00F] w-20 h-20 rounded-full absolute bottom-0 -right-10 hidden md:block"
        ></div>
        <div class="flex justify-center container mx-auto px-10">
            {{-- <img src="{{ asset('assets/icons/Elips.svg') }}" alt="Dekorasi Elips" class="absolute -z-10" /> --}}
            <div class="mt-10 flex flex-col gap-10 items-center">
                <h2 class="font-semibold text-xl">Pendaftaran PPDB</h2>
                <h1 class="font-bold text-3xl text-center">
                    Informasi Seputar Penerimaan Santri Baru <br />
                    Tahun 2025 - 2026
                </h1>
                <button
                    id="openModal"
                    class="bg-[#08CB00] cursor-pointer px-20 text-md text-white py-4 rounded-md hover:bg-green-600 transition shadow-lg"
                >
                    Klik Di Sini
                </button>
            </div>
        </div>
    </section>

    <div
        id="myModal"
        class="hidden fixed inset-0 bg-black/20 bg-opacity-50 flex items-center justify-center z-50 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-title"
    >
        <div
            class="bg-white rounded-lg shadow-2xl max-w-3xl w-full relative transform scale-95 opacity-0 transition-all duration-300"
            id="modalContent"
        >
            <button
                id="closeModal"
                class="absolute top-0 right-0 m-4 text-gray-800 bg-white rounded-full p-2 hover:bg-gray-100 transition-colors text-2xl font-bold leading-none"
                aria-label="Close modal"
            >
                &times;
            </button>
            <img src="{{ asset('assets/images/PSB.jpg') }}" alt="Poster PSB" class="rounded-lg w-full h-auto object-contain" />
        </div>
    </div>
<section id="pengasuh" class="mt-20 container mx-auto px-10">
    <h2 class="text-center text-2xl font-bold mb-4">Dewan Pengasuh</h2>
    <p class="text-center text-gray-500 mb-8">
        Jajaran Dewan Pengasuh Pondok
    </p>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">

            @foreach ($pengasuh as $p)
                <div class="swiper-slide flex flex-col gap-2 items-center text-center">
                    <img
                        src="{{ asset('storage/' . $p['gambar']) }}"
                        class="rounded-md w-52 h-72 object-cover shadow-lg"
                        alt="Foto {{ $p['nama_lengkap'] }}"
                    />
                    <p class="mt-2"><b>{{ $p['nama_lengkap'] }}</b></p>
                    <p class="text-sm text-gray-600">{{ $p['jabatan'] }}</p>
                </div>
            @endforeach

        </div>

        <div class="swiper-pagination"></div>
    </div>
</section>
    <section id="berita" class="bg-[#32E25D1F] w-full h-fit pb-10 mt-14">
        <div class="flex flex-col gap-2 items-center justify-center pt-10 container mx-auto px-10">
            <h2 class="text-[#2F327D] text-2xl font-bold">
                Berita Terbaru Pesantren
            </h2>
            <p class="text-[#696984] text-center mb-8">
                Temukan informasi terbaru seputar kegiatan, prestasi, dan aktivitas di
                MA Darun Najah.
            </p>
        </div>
        <div class="mt-10 container mx-auto px-10">
            <div class="grid md:grid-cols-2 gap-10">
                <div class="flex flex-col gap-4">
                    <img
                        src="{{ asset('assets/images/quran.jpg') }}"
                        class="w-full h-60 object-cover object-top rounded-xl shadow-lg"
                        alt="Santri Khataman Al-Qur’an"
                    />
                    <p
                        class="bg-[#F4C467] px-4 py-2 rounded-full text-[#252641] w-fit font-bold text-xs"
                    >
                        NEWS
                    </p>
                    <h3 class="text-2xl text-[#252641] font-semibold">
                        Santri MA Darun Najah Gelar Khataman Al-Qur’an Menjelang Tahun
                        Ajaran Baru
                    </h3>
                    <p class="text-[#696984]">
                        Keluarga besar MA Darun Najah melaksanakan khataman Al-Qur’an
                        bersama sebagai penutup kegiatan semester.
                    </p>
                    <a href="#" class="text-[#696984] hover:text-[#25A244] transition-colors"><u>Baca Selengkapnya</u></a>
                </div>
                
                <div class="flex flex-col justify-between gap-8">
                    
                    <div class="flex flex-col sm:flex-row gap-4 border-b pb-4">
                        <div class="relative flex-shrink-0">
                            <img
                                src="{{ asset('assets/images/hari-santr.png') }}"
                                alt="Peringatan Hari Santri"
                                class="w-full sm:w-52 h-32 rounded-xl object-cover shadow-md"
                            />
                            <p
                                class="absolute top-2 right-2 bg-[#F4C467] px-3 py-1 rounded-full text-[#252641] w-fit font-bold text-xs"
                            >
                                PERS RELEASE
                            </p>
                        </div>
                        <div class="flex flex-col gap-2 sm:w-96">
                            <p class="font-medium text-[#252641]">
                                Peringatan Hari Santri Nasional di MA Darun Najah Berlangsung
                                Meriah
                            </p>
                            <p class="text-[#696984] text-sm">
                                Dalam rangka Hari Santri Nasional, MA Darun Najah menggelar
                                upacara, lomba keagamaan, serta pentas seni Islami.
                            </p>
                            <a href="#" class="text-[#696984] text-xs hover:text-[#25A244] transition-colors"><u>Baca Selengkapnya</u></a>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4 border-b pb-4">
                        <div class="relative flex-shrink-0">
                            <img
                                src="{{ asset('assets/images/speech.jpg') }}"
                                alt="Santri Lomba Pidato"
                                class="w-full sm:w-52 h-32 rounded-xl object-cover shadow-md"
                            />
                            <p
                                class="absolute top-2 right-2 bg-[#F4C467] px-3 py-1 rounded-full text-[#252641] w-fit font-bold text-xs"
                            >
                                PERS RELEASE
                            </p>
                        </div>
                        <div class="flex flex-col gap-2 sm:w-96">
                            <p class="font-medium text-[#252641]">
                                Santri Darun Najah Raih Juara Lomba Pidato Bahasa Arab Tingkat
                                Kabupaten
                            </p>
                            <p class="text-[#696984] text-sm">
                                Salah satu santri MA Darun Najah berhasil meraih juara 1 lomba
                                pidato Bahasa Arab tingkat Kabupaten Jember.
                            </p>
                            <a href="#" class="text-[#696984] text-xs hover:text-[#25A244] transition-colors"><u>Baca Selengkapnya</u></a>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="relative flex-shrink-0">
                            <img
                                src="{{ asset('assets/images/pelatihan.jpg') }}"
                                alt="Pelatihan Kewirausahaan"
                                class="w-full sm:w-52 h-32 rounded-xl object-cover shadow-md"
                            />
                            <p
                                class="absolute top-2 right-2 bg-[#F4C467] px-3 py-1 rounded-full text-[#252641] w-fit font-bold text-xs"
                            >
                                PERS RELEASE
                            </p>
                        </div>
                        <div class="flex flex-col gap-2 sm:w-96">
                            <p class="font-medium text-[#252641]">
                                Pesantren Darun Najah Adakan Pelatihan Kewirausahaan untuk
                                Santri
                            </p>
                            <p class="text-[#696984] text-sm">
                                Untuk membekali santri dengan keterampilan hidup, MA Darun
                                Najah mengadakan pelatihan kewirausahaan sederhana seperti
                                tata boga.
                            </p>
                            <a href="#" class="text-[#696984] text-xs hover:text-[#25A244] transition-colors"><u>Baca Selengkapnya</u></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="pendidikan" class="mt-20 container mx-auto px-10">
        <div
            class="grid grid-cols-1 gap-10 md:gap-20 md:grid-cols-2 justify-between items-center"
        >
            <div class="flex flex-col gap-4">
                <p class="text-[#C70000] font-semibold">LEMBAGA PENDIDIKAN</p>
                <h2 class="font-bold text-3xl text-[#252641]">Formal & Non Formal</h2>
                <p class="text-[#696984]">
                    Lembaga Pendidikan yang ada di bawah naungan Pondok Pesantren Darun
                    Najah Al-’Irfany Jember:
                </p>
                <div class="flex flex-wrap gap-4 mt-4">
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">MA Darun Najah</span>
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">MTS</span>
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">Madin</span>
                    <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">TK</span>
                </div>
            </div>
            
           <div class="grid grid-cols-2 gap-x-10 gap-y-6 justify-items-center md:justify-items-start">
                @foreach ($lembaga as $item)
                    <img 
                        src="{{ asset('storage/' . $item['gambar']) }}" 
                        class="w-32 h-auto object-contain" 
                        alt="Logo {{ $item['id_lembaga'] }}" 
                    />
                @endforeach
            </div>

        </div>
    </section>
    
@endsection

@section('scripts')
    @endsection