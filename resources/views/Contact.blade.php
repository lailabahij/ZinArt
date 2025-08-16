@extends('welcome')

@section('content')
<div class="relative min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-50 via-yellow-50 to-white p-6 overflow-hidden">

  <!-- Décoration en fond -->
  <div class="absolute inset-0 bg-[url('/images/contact-bg.svg')] bg-no-repeat bg-right opacity-10 pointer-events-none"></div>

  <div class="bg-white rounded-2xl shadow-3xl w-full max-w-6xl p-10 flex flex-col md:flex-row gap-12 z-10">

    <!-- Formulaire -->
    <div class="w-full md:w-1/2">
      <h2 class="text-4xl font-extrabold mb-10 text-center text-[#CC7722] drop-shadow-sm">Contactez-nous</h2>
      <form action="#" method="POST" class="space-y-6">
        @csrf
        <div>
          <label for="name" class="block mb-2 text-sm font-medium text-[#CC7722] tracking-wide">Nom complet</label>
          <input type="text" id="name" name="name" required placeholder="Votre nom"
            class="w-full px-4 py-3 border border-[#CC7722] rounded-md focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition shadow-sm hover:shadow-md" />
        </div>

        <div>
          <label for="email" class="block mb-2 text-sm font-medium text-[#CC7722] tracking-wide">Email</label>
          <input type="email" id="email" name="email" required placeholder="Votre email"
            class="w-full px-4 py-3 border border-[#CC7722] rounded-md focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition shadow-sm hover:shadow-md" />
        </div>

        <div>
          <label for="subject" class="block mb-2 text-sm font-medium text-[#CC7722] tracking-wide">Sujet</label>
          <input type="text" id="subject" name="subject" required placeholder="Sujet du message"
            class="w-full px-4 py-3 border border-[#CC7722] rounded-md focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition shadow-sm hover:shadow-md" />
        </div>

        <div>
          <label for="message" class="block mb-2 text-sm font-medium text-[#CC7722] tracking-wide">Message</label>
          <textarea id="message" name="message" rows="5" required placeholder="Votre message..."
            class="w-full px-4 py-3 border border-[#CC7722] rounded-md focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition resize-none shadow-sm hover:shadow-md"></textarea>
        </div>

        <button type="submit"
          class="w-full bg-[#CC7722] text-white py-3 rounded-md hover:bg-[#e07b27] transition duration-300 font-semibold text-lg shadow-sm hover:shadow-md">
          Envoyer
        </button>
      </form>

    </div>

    <!-- Infos -->
    <div class="w-full md:w-1/2 flex flex-col justify-center space-y-10 text-[#CC7722]">

      <h3 class="text-2xl font-bold text-center drop-shadow-sm">Ou contactez-nous directement</h3>

      <div class="flex items-center gap-5">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-[#CC7722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h2l3.6 7.59a1 1 0 01-.26 1.11l-2.9 2.9a16.05 16.05 0 006.6 6.6l2.9-2.9a1 1 0 011.11-.26L19 19v2a2 2 0 01-2 2C9.716 23 1 14.284 1 4a2 2 0 012-2z" />
        </svg>
        <span class="text-lg font-medium"><a href="tel:+212600000000" class="hover:underline">+212 600 000 000</a></span>
      </div>

      <div class="flex items-center gap-5">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-[#CC7722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path d="M3 5l9 6 9-6M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
        </svg>
        <span class="text-lg font-medium"><a href="mailto:contact@example.com" class="hover:underline">contact@example.com</a></span>
      </div>

      <div class="flex items-center gap-5">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-[#CC7722]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5 9 6.343 9 8s1.343 3 3 3z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 22c4.418 0 8-7 8-10a8 8 0 10-16 0c0 3 3.582 10 8 10z" />
        </svg>
        <span class="text-lg font-medium">123 Rue de la Culture, Casablanca, Maroc</span>
      </div>

      <!-- Réseaux sociaux -->
      <div class="pt-6">
        <h4 class="text-xl font-semibold mb-3 drop-shadow-sm">Suivez-nous</h4>
        <div class="flex gap-6 justify-center md:justify-start">
          <!-- Facebook -->
          <a href="#" class="hover:scale-110 transition-transform" aria-label="Facebook">
            <svg class="w-9 h-9 text-[#CC7722]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M22 12a10 10 0 10-11.5 9.9v-7H8v-2.9h2.5V9.5c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.3.2 2.3.2v2.5h-1.3c-1.3 0-1.7.8-1.7 1.6v1.9h2.9L17 14.9h-2.4v7A10 10 0 0022 12z" />
            </svg>
          </a>
          <!-- Twitter -->
          <a href="#" class="hover:scale-110 transition-transform" aria-label="Twitter">
            <svg class="w-9 h-9 text-[#CC7722]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0022.4.36a9.1 9.1 0 01-2.88 1.1A4.52 4.52 0 0016.1 0c-2.5 0-4.5 2.2-4.5 4.9 0 .4 0 .8.1 1.2-3.7-.2-7-2-9.2-4.9a5 5 0 00-.6 2.5c0 1.7.9 3.2 2.2 4a4.3 4.3 0 01-2-.6v.1c0 2.4 1.7 4.4 4 4.9a4.5 4.5 0 01-2 .1c.6 2 2.4 3.4 4.5 3.5a9.1 9.1 0 01-5.7 2c-.4 0-.8 0-1.1-.1a13.1 13.1 0 007 2" />
            </svg>
          </a>
          <!-- Instagram -->
          <a href="#" class="hover:scale-110 transition-transform" aria-label="Instagram">
            <svg class="w-9 h-9 text-[#CC7722]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.9.3 2.4.5a4.8 4.8 0 011.7 1.1 4.8 4.8 0 011.1 1.7c.2.5.4 1.2.5 2.4.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.9-.5 2.4a4.8 4.8 0 01-1.1 1.7 4.8 4.8 0 01-1.7 1.1c-.5.2-1.2.4-2.4.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.9-.3-2.4-.5a4.8 4.8 0 01-1.7-1.1 4.8 4.8 0 01-1.1-1.7c-.2-.5-.4-1.2-.5-2.4C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.9.5-2.4a4.8 4.8 0 011.1-1.7 4.8 4.8 0 011.7-1.1c.5-.2 1.2-.4 2.4-.5 1.3-.1 1.7-.1 4.9-.1zM12 0C8.7 0 8.3 0 7 .1 5.8.1 4.9.3 4.2.6 3.3 1 2.6 1.5 2 2.2c-.7.7-1.2 1.4-1.6 2.4-.3.7-.5 1.6-.5 2.8C0 8.3 0 8.7 0 12c0 3.3 0 3.7.1 5 .1 1.2.3 2.1.6 2.8.4 1 .9 1.7 1.6 2.4.7.7 1.4 1.2 2.4 1.6.7.3 1.6.5 2.8.6 1.3.1 1.7.1 5 .1s3.7 0 5-.1c1.2-.1 2.1-.3 2.8-.6 1-.4 1.7-.9 2.4-1.6.7-.7 1.2-1.4 1.6-2.4.3-.7.5-1.6.6-2.8.1-1.3.1-1.7.1-5s0-3.7-.1-5c-.1-1.2-.3-2.1-.6-2.8-.4-1-.9-1.7-1.6-2.4-.7-.7-1.4-1.2-2.4-1.6-.7-.3-1.6-.5-2.8-.6C15.7 0 15.3 0 12 0zM12 5.9a6.1 6.1 0 100 12.2 6.1 6.1 0 000-12.2zm0 10.1a3.9 3.9 0 110-7.8 3.9 3.9 0 010 7.8zm6.4-11.8a1.4 1.4 0 11-2.8 0 1.4 1.4 0 012.8 0z"/>
            </svg>
          </a>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
