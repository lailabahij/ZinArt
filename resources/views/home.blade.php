

@extends('welcome')

@section('content')

<section class="bg-[#CC7722] py-20 px-6 md:px-16 lg:px-32">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-12">

      <!-- Texte à gauche -->
      <div class="text-center md:text-left">
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight animate__animated animate__fadeInDown">
          L'âme du <span class="text-yellow-300">patrimoine marocain</span> entre vos mains
        </h1>
        <p class="text-lg text-white/90 mb-8 max-w-xl animate__animated animate__fadeInUp">
          Découvrez, vendez ou achetez des objets anciens et précieux, témoins de notre histoire et de nos traditions millénaires.
        </p>
        <a href="#produits"
           class="bg-white text-[#CC7722] font-semibold px-6 py-3 rounded-full text-lg hover:bg-gray-200 transition-all animate__animated animate__fadeInUp">
          Explorer maintenant
        </a>
      </div>

      <!-- Diaporama image à droite -->
      <div class="relative p-4 bg-white rounded-3xl shadow-2xl animate__animated animate__fadeInRight overflow-hidden" style="height: 400px;">
        <div id="slider" class="flex transition-transform duration-700 h-full">
          <img src="{{ asset('storage/Decoration/image1.jpg') }}" alt="Image 1" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
          <img src="{{ asset('storage/Clothing/image3.jpg') }}" alt="Image 2" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
          <img src="{{ asset('storage/les Chaussures/image4.jpg') }}" alt="Image 3" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
          <img src="{{ asset('storage/Music/image3.jpg') }}" alt="Image 4" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
          <img src="{{ asset('storage/Handicrafts/image1.jpg') }}" alt="Image 4" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
          <img src="{{ asset('storage/Accessories/image2.jpg') }}" alt="Image 4" class="w-full flex-shrink-0 h-[350px] object-cover rounded-2xl" />
        </div>
      </div>

    </div>
  </section>

  <script>
    const slider = document.getElementById('slider');
    const totalImages = slider.children.length;
    let index = 0;

    setInterval(() => {
      index = (index + 1) % totalImages;
      slider.style.transform = `translateX(-${index * 100}%)`;
    }, 3000); // toutes les 3 secondes
  </script>





<div class="container mx-auto px-4 py-8">
    <!-- Champ de recherche -->
    <div class="mb-8 text-center">
        <input
            id="searchInput"
            type="text"
            placeholder="Rechercher un produit..."
            class="w-full max-w-lg px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring focus:ring-indigo-400"
        >
    </div>
    <!--Title-->
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold mb-2"><span class="text-yellow-300">Explorez </span> catégories</h1>
        <p class="text-gray-700 max-w-xl mx-auto">
            Chaque objet raconte une histoire, chaque catégorie révèle un pan de notre riche patrimoine marocain.
        </p>
    </div>
    <!-- Liste des catégories -->
    <div  id="produits" id="categoriesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="category-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition p-0">
            <img src="{{ asset('storage/Clothing/image2.jpg') }}" alt="Caftans marocains" class="object-cover" style="width: 100%; height: 200px;">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-1">Vêtement traditionnel marocain</h2>
                <p class="text-gray-600 text-sm mb-3">Découvrez les caftans, djellabas et tenues traditionnelles riches en couleurs et motifs.</p>
                <a href="{{ route('annonces.index') }}"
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
                <a href="{{ route('annonces.index') }}"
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
                <a href="{{ route('annonces.index') }}"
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
                <a href="{{ route('annonces.index') }}"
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
                <a href="{{ route('annonces.index') }}"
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
                <a href="{{ route('annonces.index') }}"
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
