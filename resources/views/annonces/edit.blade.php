@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#fdf6f0] py-10 px-4">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-extrabold text-[#CC7722] mb-8">Modifier l'annonce</h1>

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

        <form action="{{ route('annonces.update', $annonce) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-800 font-semibold mb-2">Titre</label>
                <input type="text" name="title" value="{{ old('title', $annonce->title) }}"
                       class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#CC7722]" required>
            </div>

            <div>
                <label class="block text-gray-800 font-semibold mb-2">Description</label>
                <textarea name="description" rows="5"
                          class="w-full border border-gray-300 rounded-md px-4 py-2 resize-y focus:outline-none focus:ring-2 focus:ring-[#CC7722]">{{ old('description', $annonce->description) }}</textarea>
            </div>

            <div>
                <label class="block text-gray-800 font-semibold mb-2">Image</label>
                <input type="file" name="image" class="block w-full text-sm text-gray-600">
                @if($annonce->image)
                    <img src="{{ asset('storage/' . $annonce->image) }}" class="mt-3 w-40 h-40 object-cover rounded border">
                @endif
            </div>

            <div>
                <label class="block text-gray-800 font-semibold mb-2">Prix (€)</label>
                <input type="number" name="price" value="{{ old('price', $annonce->price) }}"
                       class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-[#CC7722]">
            </div>

            <div>
                <label class="block text-gray-800 font-semibold mb-2">Catégorie</label>
                <select name="category_id"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#CC7722]" required>
                    <option value="">-- Sélectionner --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $annonce->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="w-full bg-[#CC7722] hover:bg-[#b0651c] text-white font-semibold py-3 rounded-md transition duration-300">
                Mettre à jour
            </button>
        </form>
    </div>
</div>
@endsection
