<x-guest-layout>
    <div style="background: #FFF9EF; min-height: 100vh; padding: 35px 20px;">

        <div style="max-width: 430px; margin: auto;">

            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="font-size: 48px; font-weight: bold; color: #D982A0;">
                    LUMI
                </h1>

                <p style="color: #353535;">
                    Seu mundo K-pop começa aqui!
                </p>
            </div>

            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px #00000010;">

                <h2 style="font-size: 25px; font-weight: bold; color: #353535; text-align: center;">
                    Bem-vindo de volta!
                </h2>

                <p style="text-align: center; color: #777; margin-bottom: 25px;">
                    Entre na sua conta para continuar.
                </p>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div>
                        <x-input-label for="email" value="E-mail" />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                        />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="password" value="Senha" />

                        <x-text-input
                            id="password"
                            class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                        />

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-300"
                            >

                            <span class="ms-2 text-sm text-gray-600">
                                Lembrar de mim
                            </span>
                        </label>
                    </div>

                    <div class="mt-6">
                        <button
                            type="submit"
                            style="width: 100%; background: #D982A0; color: white; padding: 12px; border-radius: 10px; font-weight: bold;"
                        >
                            Entrar
                        </button>
                    </div>

                </form>

                <p style="text-align: center; margin-top: 22px; color: #555;">
                    Ainda não tem conta?

                    <a href="{{ route('register') }}" style="color: #D982A0; font-weight: bold;">
                        Cadastre-se
                    </a>
                </p>

            </div>

            <p style="text-align: center; margin-top: 20px; color: #999; font-size: 13px;">
                Feito para fãs, conectado pelo K-pop.
            </p>

        </div>
    </div>
</x-guest-layout>