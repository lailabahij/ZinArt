<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <footer class="w-full bg-[#CC7722] text-white mt-12 px-6 py-12 font-sans">

            <div class="container mx-auto max-w-6xl grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Newsletter -->
                <div>
                    <h2 class="text-2xl font-bold mb-5">Newsletter</h2>
                    <p class="mb-6">Restez informé(e) des dernières créations et expositions ZynArt</p>
                    <form class="flex flex-col sm:flex-row gap-4">
                        <input type="email" placeholder="E-mail" class="w-full px-4 py-3 rounded-md text-gray-900 focus:outline-none" />
                        <button type="submit" class="bg-white text-orange-600 font-semibold px-6 py-3 rounded-md hover:bg-gray-200 transition">S’abonner</button>
                    </form>
                </div>

                <!-- Contact -->
                <div>
                    <h2 class="text-2xl font-bold mb-5">Contactez-nous</h2>
                    <p class="mb-3"><i class="fas fa-phone mr-2"></i><a href="tel:+33612345678" class="underline hover:text-gray-200">+33 6 12 34 56 78</a></p>
                    <p class="mb-3"><i class="fas fa-envelope mr-2"></i><a href="mailto:contact@zynart.com" class="underline hover:text-gray-200">contact@zynart.com</a></p>
                    <p><i class="fas fa-map-marker-alt mr-2"></i>23 rue de l’Art Contemporain<br>75010 Paris, France</p>
                </div>

                <!-- Réseaux sociaux -->
                <div>
                    <h2 class="text-2xl font-bold mb-5">Suivez ZynArt</h2>
                    <div class="flex flex-col gap-2 text-lg">
                        <a href="#" aria-label="Instagram" class="hover:text-pink-300 transition"><i class="fab fa-instagram mr-2"></i>Instagram</a>
                        <a href="#" aria-label="Facebook" class="hover:text-blue-400 transition"><i class="fab fa-facebook mr-2"></i>Facebook</a>
                        <a href="#" aria-label="Twitter" class="hover:text-cyan-400 transition"><i class="fab fa-twitter mr-2"></i>Twitter</a>
                    </div>
                </div>

            </div>

            <div class="text-center text-sm text-white/70 mt-12">
                &copy; {{ date('Y') }} ZynArt. Tous droits réservés.
            </div>

        </footer>

