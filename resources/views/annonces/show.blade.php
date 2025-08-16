@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Titre de l'annonce -->
    <h1 class="text-3xl font-bold text-[#CC7722] mb-6">{{ $annonce->title }}</h1>

    <div class="bg-white p-6 rounded shadow-lg space-y-6">
        <!-- Bouton Favori -->
        <div>
            <form action="#" method="POST" class="inline-block">
                @csrf
                <button type="submit"
                        class="bg-pink-100 text-pink-600 hover:bg-pink-200 px-4 py-2 rounded-full shadow-md text-sm">
                    ❤️ Ajouter aux favoris
                </button>
            </form>
        </div>

        <!-- Image principale de l'annonce -->
        <img src="{{ $annonce->image ? asset('storage/' . $annonce->image) : 'https://via.placeholder.com/600x400?text=Pas+d\'image' }}"
             alt="{{ $annonce->title }}"
             class="w-full h-64 object-cover rounded border-2 border-orange-400 shadow-md">

        <!-- Bloc contenant infos et image de location -->
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Texte à gauche -->
            <div class="flex-1 space-y-2">
                <p class="text-gray-700"><strong>Description :</strong> {{ $annonce->description }}</p>
                <p class="text-gray-700"><strong>Prix :</strong> {{ $annonce->price ?? 'N/A' }} €</p>
                <p class="text-gray-700"><strong>Catégorie :</strong> {{ $annonce->category->name ?? 'Non définie' }}</p>
                <p class="text-sm text-gray-500">Publié le {{ $annonce->created_at->format('d/m/Y à H:i') }}</p>
            </div>

           <!-- Image de location à droite -->
<!-- Bloc localisation stylisé -->
<div class="flex-shrink-0 w-full md:w-[320px] bg-gradient-to-br from-orange-50 to-orange-100 border-2 border-orange-300 rounded-xl shadow-lg p-5">
    <div class="flex items-center justify-center mb-3">
        <svg class="w-8 h-8 text-orange-500 mr-2" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 9s6-4.686 6-9a6 6 0 10-12 0c0 4.314 6 9 6 9z"/>
        </svg>
        <h3 class="text-lg font-semibold text-orange-700">Localisation</h3>
    </div>
    <img src="/images/lc.jpg"
         alt="Carte de localisation"
         class="rounded-lg border border-orange-300 shadow-inner w-full h-40 object-cover mb-2">
    <p class="text-sm text-gray-600">Ce produit est situé à <strong>Casablanca</strong> (ou autre lieu dynamique).</p>
</div>

        </div>

        <!-- Bouton Retour -->
        <div>
            <a href="{{ route('annonces.index') }}"
               class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">
                ⬅️ Retour à la liste des annonces
            </a>
        </div>
    </div>
</div>
@endsection
