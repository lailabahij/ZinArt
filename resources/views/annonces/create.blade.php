{{-- resources/views/annonces/create.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl bg-white rounded-lg shadow-lg">
    <h1 class="text-3xl font-extrabold mb-8 text-[#CC7722]">Ajouter une annonce</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ route('annonces.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="title" class="block text-gray-800 font-semibold mb-2">
                Titre <span class="text-[#CC7722]">*</span>
            </label>
            <input
                type="text"
                name="title"
                id="title"
                value="{{ old('title') }}"
                required
                placeholder="Entrez le titre de l'annonce"
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#CC7722]"
            />
        </div>

        <div>
            <label for="description" class="block text-gray-800 font-semibold mb-2">Description</label>
            <textarea
                name="description"
                id="description"
                rows="5"
                placeholder="Décrivez votre annonce..."
                class="w-full border border-gray-300 rounded-md px-4 py-2 resize-y focus:outline-none focus:ring-2 focus:ring-[#CC7722]"
            >{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="price" class="block text-gray-800 font-semibold mb-2">Prix</label>
            <input
                type="number"
                step="0.01"
                name="price"
                id="price"
                value="{{ old('price') }}"
                placeholder="Ex: 19.99"
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#CC7722]"
            />
        </div>

        <div>
            <label for="category_id" class="block text-gray-800 font-semibold mb-2">
                Catégorie <span class="text-[#CC7722]">*</span>
            </label>
            <select
                name="category_id"
                id="category_id"
                required
                class="w-full border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#CC7722]"
            >
                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>
                    -- Sélectionnez une catégorie --
                </option>

                {{-- Exemple de catégories statiques --}}
                <option value="1" {{ old('category_id') == 1 ? 'selected' : '' }}>Les Chaussures</option>
                <option value="2" {{ old('category_id') == 2 ? 'selected' : '' }}>Artisanat</option>
                <option value="3" {{ old('category_id') == 3 ? 'selected' : '' }}>La musique</option>
                <option value="4" {{ old('category_id') == 4 ? 'selected' : '' }}>Vêtement</option>
                <option value="5" {{ old('category_id') == 5 ? 'selected' : '' }}>Accessoires</option>
                <option value="6" {{ old('category_id') == 6 ? 'selected' : '' }}>Décoration</option>

                {{-- Catégories dynamiques --}}
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="image" class="block text-gray-800 font-semibold mb-2">Image</label>
            <input
                type="file"
                name="image"
                id="image"
                accept="image/*"
                class="w-full text-gray-700"
            />
        </div>

        <button
            type="submit"
            class="w-full bg-[#CC7722] hover:bg-[#b0651c] text-white font-semibold py-3 rounded-md transition duration-300"
        >
            Ajouter
        </button>
    </form>
</div>
@endsection
