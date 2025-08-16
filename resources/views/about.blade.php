@extends('welcome')

@section('content')

@push('head')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet" />
<style>
  .font-playfair {
    font-family: 'Playfair Display', serif;
  }
</style>
@endpush

<div class="mb-10">
    <video
      controls
      autoplay
      muted
      loop
      class="w-full h-[400px] object-cover rounded-lg shadow"
      style="height: 100vh;">
      <source src="{{ asset('video/vide1.mp4') }}" type="video/mp4" />
      Votre navigateur ne supporte pas la lecture de vidéos.
    </video>
</div>

<br><br>

<!-- SECTION 1 -->
<div class="w-full bg-white dark:bg-[#161615] dark:text-[#EDEDEC] mb-6">
  <div class="flex flex-col lg:flex-row h-auto">
    <div class="lg:w-1/2 bg-cover bg-center min-h-[256px] h-[400px]"
         style="background-image: url('images/ART1.jpg');"></div>
    <div class="lg:w-1/2 flex items-center justify-center p-6 lg:p-20 shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d]">
        <p class="text-[16px] leading-7 text-[#5A5853] dark:text-[#BEBDB7] max-w-md font-playfair tracking-wide">
            <strong class="text-2xl text-[#A46200]">L'art de vivre marocain</strong><br>
            Le mode de vie au Maroc est un art empreint d’hospitalité chaleureuse, de convivialité sincère et d’un profond respect des traditions ancestrales. Chaque foyer raconte une histoire riche en couleurs, parfums envoûtants et objets authentiques façonnés avec passion.
        </p>
    </div>
  </div>
</div>

<!-- SECTION 2 -->
<div class="w-full bg-white dark:bg-[#161615] dark:text-[#EDEDEC] mb-6">
  <div class="flex flex-col lg:flex-row-reverse h-auto">
    <div class="lg:w-1/2 bg-cover bg-center min-h-[256px] h-[400px]"
         style="background-image: url('images/Acc.jpg');"></div>
    <div class="lg:w-1/2 flex items-center justify-center p-6 lg:p-20 shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d]">
        <p class="text-[16px] leading-7 text-[#5A5853] dark:text-[#BEBDB7] max-w-md font-playfair tracking-wide">
            <strong class="text-2xl text-[#A46200]">Les accessoires traditionnels</strong><br>
            Les accessoires marocains, tels que les babouches finement travaillées, les sacs en cuir patinés et les bijoux berbères délicatement ouvragés, sont des trésors artisanaux transmis avec amour à travers les générations.
        </p>
    </div>
  </div>
</div>

<!-- SECTION 3 -->
<div class="w-full bg-white dark:bg-[#161615] dark:text-[#EDEDEC] mb-6">
  <div class="flex flex-col lg:flex-row h-auto">
    <div class="lg:w-1/2 bg-cover bg-center min-h-[256px] h-[400px]"
         style="background-image: url('images/dec.jpg');"></div>
    <div class="lg:w-1/2 flex items-center justify-center p-6 lg:p-20 shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d]">
        <p class="text-[16px] leading-7 text-[#5A5853] dark:text-[#BEBDB7] max-w-md font-playfair tracking-wide">
            <strong class="text-2xl text-[#A46200]">La décoration marocaine</strong><br>
            La décoration marocaine allie avec finesse motifs géométriques raffinés, zelliges éclatants, lanternes artisanales et bois sculpté minutieusement, pour créer une atmosphère chaleureuse et élégante dans chaque intérieur.
        </p>
    </div>
  </div>
</div>

<!-- SECTION 4 -->
<div class="w-full bg-white dark:bg-[#161615] dark:text-[#EDEDEC] mb-6">
  <div class="flex flex-col lg:flex-row-reverse h-auto">
    <div class="lg:w-1/2 bg-cover bg-center min-h-[256px] h-[400px]"
         style="background-image: url('images/clothing.jpg');"></div>
    <div class="lg:w-1/2 flex items-center justify-center p-6 lg:p-20 shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d]">
        <p class="text-lg leading-8  dark:text-[#FFC879] max-w-md font-playfair tracking-wide drop-shadow-md">
            <strong class="text-2xl text-[#A46200]">Les vêtements traditionnels</strong><br>
            Djellabas, caftans et gandouras incarnent plus que des habits : ils sont l’expression sublime de l’élégance, du raffinement et du respect des traditions, portés avec fierté lors des fêtes et cérémonies.
        </p>
    </div>
  </div>
</div>

<!-- SECTION 6 -->
<div class="w-full bg-white dark:bg-[#161615] dark:text-[#EDEDEC] mb-6">
  <div class="flex flex-col lg:flex-row-reverse h-auto">
    <div class="lg:w-1/2 bg-cover bg-center min-h-[256px] h-[400px]"
         style="background-image: url('images/cho.jpg');"></div>
    <div class="lg:w-1/2 flex items-center justify-center p-6 lg:p-20 shadow-[inset_0_0_0_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0_0_0_1px_#fffaed2d]">
        <p class="text-[16px] leading-7 text-[#5A5853] dark:text-[#BEBDB7] max-w-md text-right font-playfair tracking-wide">
            <strong class="text-2xl text-[#A46200]">Les chaussures traditionnelles marocaines</strong><br>
            Babouches et charbils reflètent l’élégance du patrimoine marocain. Fabriquées artisanalement en cuir souple, souvent ornées de broderies minutieuses, elles accompagnent les moments festifs avec authenticité et raffinement.
        </p>
    </div>
  </div>
</div>

<!-- SECTION ABOUT -->
<div class="w-full bg-gradient-to-r from-yellow-50 to-yellow-100 dark:from-yellow-900 dark:to-yellow-800 dark:text-yellow-50 py-20 px-6 lg:px-20 rounded-lg shadow-lg mt-10">
  <div class="max-w-4xl mx-auto text-center">
    <h2 class="text-4xl font-extrabold mb-6 text-yellow-800 dark:text-yellow-300 font-playfair">À propos de ZinArt</h2>
    <p class="text-lg text-yellow-700 dark:text-yellow-200 leading-relaxed max-w-3xl mx-auto font-playfair tracking-wide">
      ZinArt célèbre avec passion l’artisanat et le riche patrimoine culturel marocain. À travers des vidéos immersives, images évocatrices et descriptions authentiques, nous partageons la beauté et la diversité des traditions marocaines,
      des vêtements raffinés aux accessoires et décorations faits main.
    </p>
    <p class="mt-6 text-md text-yellow-600 dark:text-yellow-300 max-w-2xl mx-auto italic font-playfair tracking-wide">
      Notre mission : préserver cet héritage précieux et le faire rayonner dans le monde entier.
    </p>
  </div>
</div>

@endsection
