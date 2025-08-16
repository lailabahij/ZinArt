

@extends('welcome')

@section('content')








<div class="container mx-auto px-4 py-8">


    <!-- Liste des catégories -->
    <div  id="produits" id="categoriesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Clothing/image2.jpg') }}" alt="Caftans marocains" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Vêtement traditionnel marocain</h2>
                <p class="text-gray-600 text-sm mb-3">Découvrez les caftans, djellabas et tenues traditionnelles riches en couleurs et motifs.</p>
                <a href="{{ route('categories.show', 1) }}"
                   class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                </a>
            </div>
        </div>

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Music/image3.jpg') }}" alt="Musique et arts populaires" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">La musique et les arts populaires marocains</h2>
                <p class="text-gray-600 text-sm mb-3">Plongez dans les rythmes traditionnels et les arts du folklore marocain.</p>
                <a href="{{ route('categories.show', 2) }}"

                    class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                 </a>
            </div>
        </div>

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Handicrafts/image1.jpg') }}" alt="Artisanat traditionnel marocain" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Artisanat Traditionnel Marocain</h2>
                <p class="text-gray-600 text-sm mb-3">Des poteries aux tapis, découvrez le savoir-faire artisanal du Maroc.</p>
                <a href="{{ route('categories.show', 3) }}"
                   class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                </a>
            </div>
        </div>

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Les Chaussures/image1.jpg') }}" alt="Chaussures traditionnelles marocaines" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Les Chaussures Traditionnelles Marocaines</h2>
                <p class="text-gray-600 text-sm mb-3">Babouches et autres modèles typiques du patrimoine marocain.</p>
                <a href="{{ route('categories.show', 4) }}"
                   class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                </a>
            </div>
        </div>

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Accessories/image1.jpg') }}" alt="Accessoires traditionnels marocains" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Accessoires Traditionnels Marocains</h2>
                <p class="text-gray-600 text-sm mb-3">Bijoux, sacs et articles artisanaux pour compléter vos tenues.</p>
                <a href="{{ route('categories.show', 5) }}"
                   class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                </a>
            </div>
        </div>

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Decoration/image1.jpg') }}" alt="Décoration traditionnelle marocaine" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Décoration Traditionnelle Marocaine</h2>
                <p class="text-gray-600 text-sm mb-3">Objets décoratifs et artisanaux pour embellir votre intérieur.</p>
                <a href="{{ route('categories.show', 6) }}"
                   class="inline-block px-4 py-2 bg-[#CC7722] text-white rounded hover:bg-indigo-700 transition">
                    Voir les produits
                </a>
            </div>
        </div>
    </div>
</div>

<script>
  const searchInput = document.getElementById('searchInput');
  const cards = document.querySelectorAll('.category-card');

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.toLowerCase();

    cards.forEach(card => {
      const title = card.querySelector('h2').textContent.toLowerCase();
      const description = card.querySelector('p').textContent.toLowerCase();

      if (title.includes(query) || description.includes(query)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
</script>

@endsection
