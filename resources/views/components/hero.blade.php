<section class="relative bg-gradient-to-r from-green-600 to-green-500 pb-40 px-4 pt-72">
    <div class="absolute inset-0 opacity-50">
        <!-- Background pattern/image placeholder -->
          <img
                src="{{ asset('/assets/images/hero-bg.png') }}"
                class="w-full h-full object-cover"
                alt="Detail Artikel"
            />
    </div>
    <div class="max-w-6xl mx-auto text-center relative z-10">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">{{$slot}}</h1>
    </div>
</section>
