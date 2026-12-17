<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-bold text-gray-800">
            ✨ Meu perfil LUMI
        </h2>
        <p class="text-sm text-gray-500">
            Personalize seu cantinho na comunidade K-pop!
        </p>
    </header>

    @if ($user->avatar)
        <div class="flex items-center gap-4">
            <img src="{{ asset('storage/' . $user->avatar) }}"
                 class="w-24 h-24 rounded-full object-cover border-4 border-pink-200">
            <span class="text-sm text-gray-600">Sua foto atual</span>
        </div>
    @endif

    <form method="post" action="{{ route('profile.update') }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label class="block font-semibold text-gray-700">Foto de perfil</label>
            <input type="file" name="avatar" accept="image/*"
                   class="mt-2 block w-full text-sm">
            <x-input-error :messages="$errors->get('avatar')" class="mt-2"/>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Nome</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   class="w-full rounded-xl border-pink-200 mt-1">
            <x-input-error :messages="$errors->get('name')" class="mt-2"/>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Nome de usuário</label>
            <input type="text" name="username"
                   value="{{ old('username', $user->username) }}"
                   class="w-full rounded-xl border-pink-200 mt-1">
            <x-input-error :messages="$errors->get('username')" class="mt-2"/>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">E-mail</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   class="w-full rounded-xl border-pink-200 mt-1">
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Biografia</label>
            <textarea name="bio" rows="4" maxlength="500"
                      placeholder="Conte um pouquinho sobre você e seus fandoms..."
                      class="w-full rounded-xl border-pink-200 mt-1">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error :messages="$errors->get('bio')" class="mt-2"/>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700">Cidade</label>
                <input type="text" name="city"
                       value="{{ old('city', $user->city) }}"
                       class="w-full rounded-xl border-pink-200 mt-1">
            </div>

            <div>
                <label class="block font-semibold text-gray-700">Estado</label>
                <input type="text" name="state"
                       value="{{ old('state', $user->state) }}"
                       class="w-full rounded-xl border-pink-200 mt-1">
            </div>
        </div>

        <div>
            <label class="block font-semibold text-gray-700">País</label>
            <input type="text" name="country"
                   value="{{ old('country', $user->country) }}"
                   class="w-full rounded-xl border-pink-200 mt-1">
        </div>

        <div>
            <label class="block font-semibold text-gray-700">Idioma preferido</label>
            <select name="preferred_language"
                    class="w-full rounded-xl border-pink-200 mt-1">
                <option value="pt_BR" @selected(old('preferred_language', $user->preferred_language) == 'pt_BR')>Português</option>
                <option value="en" @selected(old('preferred_language', $user->preferred_language) == 'en')>Inglês</option>
                <option value="ko" @selected(old('preferred_language', $user->preferred_language) == 'ko')>Coreano</option>
                <option value="es" @selected(old('preferred_language', $user->preferred_language) == 'es')>Espanhol</option>
            </select>
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_private" value="0">
            <input type="checkbox" name="is_private" value="1"
                   @checked(old('is_private', $user->is_private))
                   class="rounded border-pink-300 text-pink-500">
            <label class="text-gray-700">
                🔒 Quero manter meu perfil privado
            </label>
        </div>

        <x-input-error :messages="$errors->get('is_private')" class="mt-2"/>

        <div class="flex items-center gap-4">
            <button type="submit"
                    class="px-6 py-3 rounded-xl bg-pink-400 hover:bg-pink-500 text-white font-bold transition">
                Salvar alterações ✨
            @if (session('status') === 'profile-updated')
                <span class="text-green-600 font
@endif
  </div>
    </form>
</section>

