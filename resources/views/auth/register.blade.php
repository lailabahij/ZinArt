<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#CC7722',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-cover bg-center bg-no-repeat min-h-screen" style="background-image: url('/images/moro1.jpg')">

    <!-- Overlay sombre -->
    <div class="bg-black/50 absolute inset-0 z-0"></div>

    <!-- Conteneur principal -->
    <div class="relative z-10 flex items-center justify-center min-h-screen">
        <div class="bg-white bg-opacity-90 p-8 rounded-2xl shadow-2xl w-full max-w-md">
            <h2 class="text-3xl font-bold text-center text-primary mb-6">Créer un compte</h2>

            <!-- Formulaire -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nom complet -->
                <div class="mb-4">
                    <x-input-label for="name" :value="__('Nom complet')" />
                    <x-text-input id="name" class="mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Adresse email')" />
                    <x-text-input id="email" class="mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Mot de passe -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Mot de passe')" />
                    <x-text-input id="password" class="mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirmation -->
                <div class="mb-4">
                    <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                    <x-text-input id="password_confirmation" class="mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Boutons -->
                <div class="flex items-center justify-between mt-6">
                    <a class="text-sm text-gray-600 hover:text-primary" href="{{ route('login') }}">
                        {{ __('Déjà inscrit ? Se connecter') }}
                    </a>

                    <x-primary-button class="bg-primary hover:bg-orange-700 text-white px-6 py-2 rounded-md shadow-sm">
                        {{ __('S’inscrire') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
