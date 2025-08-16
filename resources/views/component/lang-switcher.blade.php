<!-- resources/views/components/lang-switcher.blade.php -->

@php
    $availableLocales = [
        'fr' => '🇫🇷 Français',
        'ar' => '🇲🇦 العربية',
        'tz' => 'ⵣⴰⵢⵔ ⵜⴰⵎⴰⵣⵉⵖⵜ', // Amazigh
    ];
@endphp

<div class="relative text-sm">
    <button onclick="document.getElementById('langMenu').classList.toggle('hidden')"
            class="flex items-center px-3 py-1.5 border border-white/40 hover:border-white/80 rounded-full text-white shadow-sm">
        🌐 {{ strtoupper(app()->getLocale()) }}
        <svg class="ml-1 w-4 h-4 fill-white" viewBox="0 0 20 20"><path d="M5.5 7l4.5 4.5L14.5 7h-9z"/></svg>
    </button>

    <div id="langMenu"
         class="absolute right-0 mt-2 w-40 bg-white text-black rounded shadow-lg hidden z-50">
        @foreach ($availableLocales as $locale => $label)
            <a href="{{ route('lang.switch', $locale) }}"
               class="block px-4 py-2 text-sm hover:bg-gray-100 @if(app()->getLocale() == $locale) font-semibold bg-gray-100 @endif">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

<script>
    document.addEventListener('click', function (e) {
        const btn = document.querySelector('[onclick*="langMenu"]');
        const menu = document.getElementById('langMenu');
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>
