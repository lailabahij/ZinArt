<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Zyn Art - @yield('title', 'Accueil')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet" />

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col">

<header class="bg-[#CC7722] text-white shadow-md border-t border-white/20 px-6 py-4">
    <div class="container mx-auto max-w-6xl flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center space-x-3">
            <img src="/images/ZINART.svg" alt="Logo ZinArt" class="w-10 h-10 object-contain" />
            <p class="font-[Poppins] text-xl font-semibold tracking-wide">ZinArt</p>
        </div>

        <!-- Navigation -->
        <nav class="flex items-center space-x-6 text-sm font-medium">

            <a href="{{ route('annonces.index') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-home"></i> Accueil
            </a>

            <a href="{{ route('about') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-info-circle"></i> About
            </a>

            <a href="{{ route('contact') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-envelope"></i> Contact
            </a>
            <a href="{{ route('annonces.create') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-plus"></i> Ajouter une annonce
            </a>
            <!-- Langue Dropdown -->
            <div class="relative">
                <button id="langMenuBtn" class="flex items-center gap-2 hover:underline" onclick="toggleLangMenu()">
                    <i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
                <div id="langMenu" class="absolute right-0 mt-2 w-44 bg-white text-black rounded-md shadow-lg hidden z-50 overflow-hidden">
                    <a href="{{ route('lang.switch', 'fr') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇫🇷 Français</a>
                    <a href="{{ route('lang.switch', 'ar') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇲🇦 العربية</a>
                    <a href="{{ route('lang.switch', 'tz') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🟠 ⴰⵣⵡⴰⵖ Amazigh</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-gray-100">🇬🇧 English</a>
                </div>
            </div>

            @auth
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 hover:underline">
                <i class="fas fa-user"></i>
                {{ Auth::user()->name }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 hover:underline">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </button>
            </form>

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


        </nav>

    </div>
</header>

<main class="container mx-auto max-w-6xl px-6 flex-grow">
    @yield('content')
</main>


<script>
    function toggleLangMenu() {
        const menu = document.getElementById('langMenu');
        if(menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
        } else {
            menu.classList.add('hidden');
        }
    }

    // Fermer le menu langue si clic en dehors
    document.addEventListener('click', function(e) {
        const langBtn = document.getElementById('langMenuBtn');
        const langMenu = document.getElementById('langMenu');
        if(langMenu && langBtn && !langBtn.contains(e.target) && !langMenu.contains(e.target)) {
            langMenu.classList.add('hidden');
        }
    });
</script>

</body>
</html>
