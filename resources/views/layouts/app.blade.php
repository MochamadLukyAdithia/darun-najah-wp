<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('logo.png') }}" type="image/x-icon">
    <title>{{ config('app.name', 'Pondok Darun Najah') }} - @yield('title')</title>
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet" />  --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
  
    
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Island+Moments&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
      .material-symbols-outlined {
        font-variation-settings:
          'FILL' 0,
          'wght' 500,
          'GRAD' 0,
          'opsz' 24;
      }

      .font-island {
        font-family: 'Island Moments', cursive;
      }
      .font-poppins {
        font-family: 'Poppins', sans-serif;
      }
      .swiper {
        width: 100%;
        height: auto;
        padding-bottom: 50px; 
      }
      .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: flex-start;
      }
      
      .burger-line {
        transition: all 0.3s;
      }
      .burger-menu[aria-expanded="true"] .burger-line:nth-child(2) {
        opacity: 0;
      }
      .burger-menu[aria-expanded="true"] .burger-line:nth-child(1) {
        transform: translateY(4px) rotate(45deg);
      }
      .burger-menu[aria-expanded="true"] .burger-line:nth-child(3) {
        transform: translateY(-4px) rotate(-45deg);
      }
      /* Custom animation for hero image (Opsional) */
      @keyframes float {
          0% { transform: translateY(0px); }
          50% { transform: translateY(-10px); }
          100% { transform: translateY(0px); }
      }
      .animate-float {
          animation: float 4s ease-in-out infinite;
      }
    </style>
  </head>
  <body class="bg-[#F9F9F9] overflow-x-hidden font-poppins">

<x-header/>

    <main>
      @yield('content')
    </main>

    <x-footer/>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>

      function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const button = document.querySelector('.burger-menu');
        const isExpanded = button.getAttribute('aria-expanded') === 'true';

        menu.classList.toggle('hidden');
        button.setAttribute('aria-expanded', !isExpanded);
      }
      

      document.addEventListener('DOMContentLoaded', () => {
        const openModal = document.getElementById('openModal');
        const closeModal = document.getElementById('closeModal');
        const modal = document.getElementById('myModal');
        const modalContent = document.getElementById('modalContent');
      
        if (openModal && modal && closeModal && modalContent) {
            openModal.addEventListener('click', () => {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            });
        
            const closeHandler = () => {
                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300); // Sesuaikan dengan durasi transisi
            };
        
            closeModal.addEventListener('click', closeHandler);
        
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeHandler();
                }
            });
            
             // Menutup modal dengan tombol ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeHandler();
                }
            });
        }
      });
      

 
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 30,
    grabCursor: true,          // cursor tangan (UX bagus)
    mousewheel: {
      forceToAxis: true,      // scroll horizontal saja
      sensitivity: 1,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 4,
        spaceBetween: 30,
      },
    },
  });


    </script>
    @yield('scripts')

  </body>
</html>