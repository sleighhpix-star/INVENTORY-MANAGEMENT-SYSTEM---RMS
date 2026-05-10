<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Inventory Count — RMS</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    .bg-overlay::before{
      content:"";
      position:absolute;
      inset:0;
      background: linear-gradient(180deg, rgba(41, 40, 40, 0.55), rgba(30, 29, 29, 0.75));
      z-index:0;
    }

    .screen-border{
      position:absolute; inset:10px;
      border:1px solid rgba(255,255,255,.12);
      z-index: 1;
      pointer-events:none;
    }

    .subtitle-line{
      height: 2px;
      width: min(640px, 78vw);
      margin: 14px auto 0;
      background: rgb(248, 116, 51);
    }
  </style>
</head>

<body class="min-h-screen">
  <main
    class="relative min-h-screen bg-center bg-cover bg-no-repeat bg-overlay"
    style="background-image:url('{{ asset('images/BatStateU-1.png') }}');"
  >
    <div class="screen-border"></div>

    <!-- TOP BAR -->
    <header class="relative z-10 px-6 md:px-10 pt-6 flex items-start justify-between">
      
      <!-- Left: Logo + Title -->
      <div class="flex items-center gap-4">
        
        <!-- Bigger Logo -->
        <img
          src="{{ asset('images/bsu-logo.png') }}"
          alt="Batangas State University"
          class="w-20 h-20 md:w-24 md:h-24 rounded-full bg-white/95 p-1"
        />

        <!-- University Name -->
        <div class="leading-tight">
          <!-- Times New Roman -->
          <div class="text-white text-2xl md:text-3xl font-bold"
               style="font-family: 'Times New Roman', Times, serif;">
            Batangas State University
          </div>

          <!-- Arial Red Subtitle -->
          <div class="text-red-600 text-sm md:text-base font-bold"
               style="font-family: Arial, Helvetica, sans-serif;">
            The National Engineering University
          </div>
        </div>
      </div>

      <!-- LOGIN -->
      <a
        href="{{ url('/login') }}"
        class="inline-flex items-center justify-center px-10 py-3 rounded-full
               bg-orange-600 hover:bg-orange-500 text-white font-extrabold
               tracking-wide shadow-lg shadow-black/20 transition"
      >
        LOGIN
      </a>
    </header>

    <!-- CENTER CONTENT -->
    <section class="relative z-10 flex items-center justify-center px-6">
      <div class="w-full max-w-5xl text-center mt-16 md:mt-24">
        <h1 class="font-extrabold leading-none">
          <span class="block text-white text-6xl sm:text-7xl md:text-8xl drop-shadow-[0_10px_30px_rgba(0,0,0,.35)]">
            INVENTORY
          </span>
          <span class="block text-orange-600 text-6xl sm:text-7xl md:text-8xl mt-2 drop-shadow-[0_10px_30px_rgba(0,0,0,.35)]">
            SYSTEM
          </span>
        </h1>

        <p class="mt-8 text-white/90 text-base sm:text-lg md:text-xl uppercase font-bold tracking-widest">
          Research Management Services
        </p>
        <div class="subtitle-line"></div>
      </div>
    </section>

    <footer class="absolute bottom-0 left-0 right-0 z-10 px-6 md:px-10 pb-5">
      <div class="mt-3 h-px bg-white/10"></div>
    </footer>

  </main>
</body>
</html>
