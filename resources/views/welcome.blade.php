<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

       <!-- Tailwind CSS via CDN (temporaire) -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Vite assets -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">
        <header class="w-full bg-[#CC7722] text-white border-t border-white/20 px-6 py-4 font-sans shadow-md mb-6">
    <div class="container mx-auto max-w-6xl flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center space-x-3">
            <img src="/images/ZINART.svg" alt="Logo ZinArt" class="w-10 h-10 object-contain" />
            <p class="font-[Poppins] text-xl font-semibold tracking-wide">ZinArt</p>
        </div>

        <!-- Navigation principale -->
        <nav class="hidden md:flex items-center space-x-6 text-sm font-medium">
            <!-- Lien Accueil -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-home"></i> Accueil
            </a>

            <!-- Lien About -->
            <a href="{{ route('about') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-info-circle"></i> About
            </a>

            <!-- Lien Contact -->
            <a href="{{ route('contact') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-envelope"></i> Contact
            </a>

            <!-- Dropdown langues -->
            <div class="relative">
                <button id="langMenuBtn"
                        class="flex items-center gap-2 hover:underline"
                        onclick="document.getElementById('langMenu').classList.toggle('hidden')">
                    <i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
                </button>

                <div id="langMenu"
                     class="absolute right-0 mt-2 w-44 bg-white text-black rounded-md shadow-lg hidden z-50 overflow-hidden">
                    <a href="{{ route('lang.switch', 'fr') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇫🇷 Français</a>
                    <a href="{{ route('lang.switch', 'ar') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇲🇦 العربية</a>
                    <a href="{{ route('lang.switch', 'tz') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🟠 ⴰⵣⵡⴰⵖ Amazigh</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇬🇧 English</a>
                </div>
            </div>

            <!-- Authentification -->
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 hover:underline font-semibold">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 hover:underline font-semibold">
                        <i class="fas fa-sign-in-alt"></i>  Se connecter
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="flex items-center gap-2 hover:underline font-semibold">
                            <i class="fas fa-user-plus"></i>     S'inscrire
                        </a>
                    @endif
                @endauth
            @endif
        </nav>
    </div>
</header>



          <main class="w-full flex-1">
            @yield('content')
        </main>






        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif
        <div>
            @include('layouts.footer')
        </div>


    </body>

</html>
