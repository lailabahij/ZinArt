@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Mes Favoris</h1>

        @if($favorites->isEmpty())
            <div class="text-center text-gray-500">
                Vous n'avez ajouté aucune annonce à vos favoris.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($favorites as $annance)
                    <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition">
                        <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $annance->titre }}</h2>
                        <p class="text-gray-600 mb-4">{{ Str::limit($annance->description, 100) }}</p>

                        <div class="flex justify-between items-center">
                            <a href="{{ route('annances.show', $annance->id) }}"
                               class="text-sm text-blue-600 hover:underline">
                                Voir l’annonce
                            </a>

                            <form action="{{ route('favorites.destroy', $annance->id) }}" method="POST"
                                  onsubmit="return confirm('Retirer cette annonce des favoris ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-700 text-sm">
                                    Retirer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
