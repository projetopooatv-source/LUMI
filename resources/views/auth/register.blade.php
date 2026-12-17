<x-guest-layout>

    <div style="background: #FFF9EF; min-height: 100vh; padding: 30px 15px;">

        <div style="max-width: 550px; margin: auto;">

            <div style="text-align: center; margin-bottom: 25px;">
                <h1 style="font-size: 48px; font-weight: bold; color: #D982A0;">LUMI</h1>
                <p style="color: #777;">ONE WORLD. MANY FANDOMS. ONE COMMUNITY.</p>
                <h2 style="font-size: 25px; font-weight: bold; margin-top: 15px; color: #353535;">
                    Crie sua conta!
                </h2>
                <p style="color: #777;">Faça parte da nossa comunidade K-pop.</p>
            </div>

            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px #00000010;">

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nome completo" />
                        <x-text-input id="name" class="block mt-1 w-full"
                            type="text" name="name" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="username" value="Nome de usuário" />
                        <x-text-input id="username" class="block mt-1 w-full"
                            type="text" name="username" :value="old('username')" required />
                        <x-input-error :messages="$errors->get('username')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="email" value="E-mail" />
                        <x-text-input id="email" class="block mt-1 w-full"
                            type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="date_of_birth" value="Data de nascimento" />
                        <x-text-input id="date_of_birth" class="block mt-1 w-full"
                            type="date" name="date_of_birth" :value="old('date_of_birth')" required />
                        <x-input-error :messages="$errors->get('date_of_birth')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="country" value="País" />
                        <x-text-input id="country" class="block mt-1 w-full"
                            type="text" name="country" :value="old('country')" required />
                        <x-input-error :messages="$errors->get('country')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="state" value="Estado" />
                        <x-text-input id="state" class="block mt-1 w-full"
                            type="text" name="state" :value="old('state')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="city" value="Cidade" />
                        <x-text-input id="city" class="block mt-1 w-full"
                            type="text" name="city" :value="old('city')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="preferred_language" value="Idioma preferido" />

                        <select name="preferred_language" id="preferred_language"
                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                            <option value="pt_BR" {{ old('preferred_language', 'pt_BR') == 'pt_BR' ? 'selected' : '' }}>Português</option>
                            <option value="en" {{ old('preferred_language') == 'en' ? 'selected' : '' }}>English</option>
                            <option value="ko" {{ old('preferred_language') == 'ko' ? 'selected' : '' }}>한국어</option>
                            <option value="ja" {{ old('preferred_language') == 'ja' ? 'selected' : '' }}>日本語</option>
                            <option value="es" {{ old('preferred_language') == 'es' ? 'selected' : '' }}>Español</option>
                        </select>

                        <x-input-error :messages="$errors->get('preferred_language')" />
                    </div>

                    <div class="mt-6">
                        <h3 style="font-weight: bold; color: #353535; font-size: 18px;">
                            Seus fandoms favoritos ✨
                        </h3>

                        <p class="text-sm text-gray-500 mb-3">
                            Escolha quantos grupos quiser!
                        </p>

                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($fandoms as $fandom)
                                <label class="flex items-center gap-2 text-sm p-2 rounded-lg"
                                    style="background: #FFF9EF;">
                                    <input type="checkbox"
                                        name="fandom_ids[]"
                                        value="{{ $fandom->id }}"
                                        {{ in_array($fandom->id, old('fandom_ids', [])) ? 'checked' : '' }}>
                                    {{ $fandom->name }}
                                </label>
                            @endforeach
                        </div>

                        <x-input-error :messages="$errors->get('fandom_ids')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password" value="Senha" />
                        <x-text-input id="password" class="block mt-1 w-full"
                            type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password_confirmation" value="Confirmar senha" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password" name="password_confirmation" required />
                    </div>

                    <div class="mt-6">
                        <x-primary-button class="w-full justify-center"
                            style="background-color: #D982A0; padding: 12px;">
                            Criar minha conta
                        </x-primary-button>
                    </div>

                    <p class="text-center text-sm mt-5">
                        Já possui uma conta?
                        <a href="{{ route('login') }}" class="font-bold" style="color: #D982A0;">
                            Entrar
                        </a>
                    </p>

                </form>

            </div>

            <p style="text-align: center; color: #999; font-size: 13px; margin-top: 20px;">
                LUMI — Feito para fãs, conectado pelo K-pop.
            </p>

        </div>
    </div>

</x-guest-layout>