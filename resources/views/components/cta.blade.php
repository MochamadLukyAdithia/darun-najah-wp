<section class="py-10 px-4  ">
    <div class="max-w-5xl mx-auto">
        <div class="bg-[#CDF7CB] rounded-2xl shadow-md px-8 py-10 text-center">
            
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                Mari Bergabung Bersama Kami
            </h2>

            <p class="text-gray-700 max-w-3xl mx-auto mb-8">
                MA Darun Najah berkomitmen untuk mencetak generasi Qur'ani yang cerdas,
                berakhlak mulia, dan mandiri. Mari bergabung menjadi bagian dari
                keluarga besar Darun Najah Patrang Jember.
            </p>

            <div class="flex justify-center gap-4 flex-wrap">
                <!-- Email -->
                <a href="mailto:{{ $socials->email }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-white
                          text-gray-700 rounded-full border
                          hover:bg-gray-50 transition font-medium">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    Kirim Email
                </a>

                <!-- WhatsApp -->
                <a href="https://wa.me/{{ $socials->whatsapp }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-6 py-3
                          bg-green-500 text-white rounded-full
                          hover:bg-green-600 transition font-medium">
                  <img
    src="{{ asset('assets/icons/cta/whatsapp.svg') }}"
    class="w-5 h-5"
    alt="WhatsApp"
/>
                    WhatsApp
                </a>
            </div>

        </div>
    </div>
</section>