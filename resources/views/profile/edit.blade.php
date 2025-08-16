<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-saffron leading-tight">
            {{ __('Paramètres du profil') }}
        </h2>


    <div class="py-8 px-4 max-w-4xl mx-auto space-y-12 bg-saffron bg-opacity-10">

        {{-- Section : Mise à jour du mot de passe --}}
        <section class="bg-white shadow-sm rounded-lg p-6 border border-saffron">
            <header class="mb-4">
                <h2 class="text-xl font-semibold text-saffron">
                    {{ __('Modifier le mot de passe') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Assurez-vous d’utiliser un mot de passe long et aléatoire pour sécuriser votre compte.') }}
                </p>
            </header>

            <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                @csrf
                @method('put')

                <div>
                    <x-input-label for="current_password" :value="__('Mot de passe actuel')" />
                    <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Nouveau mot de passe')" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button class="bg-saffron hover:bg-orange-600">{{ __('Enregistrer') }}</x-primary-button>
                    @if (session('status') === 'password-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600">{{ __('Modifié avec succès.') }}</p>
                    @endif
                </div>
            </form>
        </section>

        {{-- Section : Informations du profil --}}
        <section class="bg-white shadow-sm rounded-lg p-6 border border-saffron">
            <header class="mb-4">
                <h2 class="text-xl font-semibold text-saffron">
                    {{ __('Informations du profil') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __("Mettez à jour vos informations de profil et votre adresse email.") }}
                </p>
            </header>

            <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                @csrf
            </form>

            <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('patch')

                <div>
                    <x-input-label for="name" :value="__('Nom')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mt-2 text-sm text-gray-800">
                            {{ __('Votre adresse e-mail n’est pas vérifiée.') }}
                            <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-saffron">
                                {{ __('Cliquez ici pour renvoyer l’email de vérification.') }}
                            </button>
                            @if (session('status') === 'verification-link-sent')
                                <p class="mt-2 font-medium text-sm text-green-600">
                                    {{ __('Un nouveau lien de vérification a été envoyé à votre adresse e-mail.') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button class="bg-saffron hover:bg-orange-600">{{ __('Enregistrer') }}</x-primary-button>
                    @if (session('status') === 'profile-updated')
                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600">{{ __('Modifié avec succès.') }}</p>
                    @endif
                </div>
            </form>
        </section>

        {{-- Section : Supprimer le compte --}}
        <section class="bg-white shadow-sm rounded-lg p-6 border border-red-300">
            <header class="mb-4">
                <h2 class="text-xl font-semibold text-red-700">
                    {{ __('Supprimer le compte') }}
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées.') }}
                </p>
            </header>

            <x-danger-button
                class="bg-saffron hover:bg-orange-600"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            >{{ __('Supprimer le compte') }}</x-danger-button>

            <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Êtes-vous sûr de vouloir supprimer votre compte ?') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ __('Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées. Veuillez saisir votre mot de passe pour confirmer.') }}
                    </p>

                    <div class="mt-6">
                        <x-input-label for="password" value="{{ __('Mot de passe') }}" class="sr-only" />
                        <x-text-input
                            id="password"
                            name="password"
                            type="password"
                            class="mt-1 block w-3/4"
                            placeholder="{{ __('Mot de passe') }}"
                        />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>

                    <div class="mt-6 flex justify-end">
                        <x-secondary-button x-on:click="$dispatch('close')">
                            {{ __('Annuler') }}
                        </x-secondary-button>
                        <x-danger-button class="ms-3 bg-saffron hover:bg-orange-600">
                            {{ __('Supprimer le compte') }}
                        </x-danger-button>
                    </div>
                </form>
            </x-modal>
        </section>
    </div>
</x-slot>
</x-app-layout>
