@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 bg-[#f5f0e6] min-h-screen">
    <h1 class="text-3xl font-extrabold mb-8 text-[#CC7722]">Liste des produits</h1>

    @auth
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('annonces.create') }}"
           class="bg-[#CC7722] hover:bg-[#b3631c] text-white p-4 rounded-lg shadow-md transition transform hover:scale-105 flex items-center justify-center text-center font-semibold text-sm">
            ➕ Ajouter une annonce
        </a>
        <a href="{{ route('user.annonces') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105 flex items-center justify-center text-center font-semibold text-sm">
            📄 Mes annonces
        </a>
        <a href="{{ route('user.encheres') }}"
           class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105 flex items-center justify-center text-center font-semibold text-sm">
            ⚡ Mes enchères
        </a>
        <a href="{{ route('user.offres') }}"
           class="bg-green-600 hover:bg-green-700 text-white p-4 rounded-lg shadow-md transition transform hover:scale-105 flex items-center justify-center text-center font-semibold text-sm">
            🎯 Mes offres
        </a>
    </div>
@endauth

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-8" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if($annonces->count())
        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($annonces as $annonce)
                <li class="bg-white rounded-lg shadow-lg p-6 flex flex-col justify-between hover:shadow-2xl transition">
                    <div>
                        <img src="{{ $annonce->image ? asset('storage/' . $annonce->image) : 'https://via.placeholder.com/300x200?text=Pas+d\'image' }}"
                             alt="{{ $annonce->title }}"
                             class="w-full h-48 md:h-56 lg:h-64 object-cover rounded-lg mb-6 border border-gray-300 shadow-sm transition-transform duration-300 hover:scale-105" />

                        <h2 class="text-xl font-bold mb-2 text-[#CC7722]">{{ $annonce->title }}</h2>

                        <p class="text-gray-700 mb-4">{{ Str::limit($annonce->description, 120) }}</p>
                        <p class="font-semibold text-gray-900 mb-1">
                            Prix : <span class="text-[#CC7722]">{{ $annonce->price ?? 'N/A' }} €</span>
                        </p>
                        <p class="font-semibold text-gray-900 mb-4">
                            Catégorie : <span class="text-[#CC7722]">{{ $annonce->category->name ?? 'Non définie' }}</span>
                        </p>
                    </div>

                    <div class="mt-auto space-x-3 flex flex-wrap">
                        <a href="{{ route('annonces.show', $annonce) }}"
                           class="inline-block bg-[#CC7722] hover:bg-[#b3631c] text-white px-4 py-2 rounded shadow-sm transition text-sm font-medium">
                            Voir détails
                        </a>

                        {{-- Afficher Modifier/Supprimer seulement si connecté et propriétaire --}}
                        @auth
                            @if(auth()->user()->id === $annonce->user_id)
                                <a href="{{ route('annonces.edit', $annonce) }}"
                                   class="inline-block bg-yellow-400 hover:bg-yellow-500 text-gray-900 px-4 py-2 rounded shadow-sm transition text-sm font-medium">
                                    Modifier
                                </a>

                                <form action="{{ route('annonces.destroy', $annonce) }}" method="POST"
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette annonce ?');"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow-sm transition text-sm font-medium">
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-10">
            {{ $annonces->links() }}
        </div>
    @else
        <p class="text-gray-600 italic">Aucune annonce trouvée.</p>
    @endif
</div>
@endsection
