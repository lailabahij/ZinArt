<x-app-layout>
    <x-slot name="header">
        <p>Bienvenue :{{ Auth::user()->name }} </p>
    </x-slot>

  
</x-app-layout>
