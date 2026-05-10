<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login — Inventory</title>
  <script src="https://cdn.tailwindcss.com"></script>
   <style>
    /* Overlay to darken background image */
    .bg-overlay::before{
      content:"";
      position:absolute;
      inset:0;
      background: linear-gradient(180deg, rgba(0,0,0,.55), rgba(0,0,0,.70));
      z-index:0;
    }

    .screen-border{
      position:absolute; inset:10px;
      border:1px solid rgba(255,255,255,.12);
      z-index: 1;
      pointer-events:none;
    }

  </style>
</head>

<body class="min-h-screen bg-cover bg-center"
      style="background-image:url('{{ asset('images/BatStateU-1.png') }}');">

<div class="absolute inset-0 bg-black/70"></div>

<div class="relative z-10 flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white/80 rounded-2xl shadow-2xl p-8">

    <!-- BSU LOGO -->
    <div class="flex flex-col items-center mb-4">
        <img src="{{ asset('images/bsu-logo.png') }}"
             class="w-16 h-16 mb-2"
             alt="BSU Logo">

        <h1 class="text-2xl font-bold text-gray-900 text-center">
            Inventory System
        </h1>
        <p class="text-gray-600 text-center text-sm">
            Research Management Services
        </p>
    </div>

    <form method="POST" action="{{ url('/login') }}">
        @csrf

        @if ($errors->has('credentials'))
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                {{ $errors->first('credentials') }}
            </div>
        @endif

        <label class="block text-gray-700 font-medium mb-1">Username</label>
        <input
            name="username"
            value="{{ old('username') }}"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-4 @error('username') border-red-500 @enderror"
            placeholder="Enter username"
        >

        <label class="block text-gray-700 font-medium mb-1">Password</label>
        <div class="relative mb-4">
            <input
                id="password"
                type="password"
                name="password"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10"
                placeholder="Enter password"
            >
            <button type="button" aria-label="Show password" onclick="togglePassword()"
                    class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-600 hover:text-gray-900">
                <svg id="pw-eye" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>

        <button type="submit" class="w-full bg-orange-600 text-white py-2 rounded-lg font-bold hover:bg-orange-500 transition">
            LOGIN
        </button>
    </form>

    <a href="{{ url('/') }}"
       class="block text-center mt-4 text-gray-600 hover:text-gray-900 font-medium">
       ← Back to Landing
    </a>

</div>

<script>
    function togglePassword(){
        const pw = document.getElementById('password');
        const eye = document.getElementById('pw-eye');
        if(!pw) return;
        if(pw.type === 'password'){
            pw.type = 'text';
            // eye-off icon
            eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.428"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"/>';
        } else {
            pw.type = 'password';
            eye.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />\n                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
    }
</script>

</body>

</html>