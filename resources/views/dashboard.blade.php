<x-app-layout>

    <div class="min-h-screen py-8" style="background-color: #FFF9EF;">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="rounded-3xl p-8 mb-8 shadow-sm"
                 style="background: linear-gradient(120deg, #F2A7BB, #B9A7D9);">

                <h1 class="text-4xl font-bold text-white">
                    Bem-vindo à LUMI! ✨
                </h1>

                <p class="text-white mt-3 text-lg">
                    Um mundo de fãs, amizades e música.
                </p>

                <p class="text-white mt-4">
                    Olá, {{ auth()->user()->name }}!
                </p>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2">

                    <h2 class="text-2xl font-bold mb-5">
                        🌷 Comunidade
                    </h2>

<div class="bg-white rounded-2xl p-6 shadow-sm mb-6">

    <h3 class="font-bold text-lg mb-3">
        O que está acontecendo no mundo K-pop?
    </h3>

    <form method="POST" action="{{ route('posts.store') }}">
        @csrf

        <textarea
            name="content"
            class="w-full rounded-xl border-gray-200"
            rows="3"
            maxlength="3000"
            placeholder="Compartilhe algo com a comunidade..."
            required></textarea>

        @error('content')
            <p class="text-red-500 text-sm">{{ $message }}</p>
        @enderror

        <button
            type="submit"
            class="mt-3 px-6 py-2 rounded-xl text-white font-bold"
            style="background-color: #F2A7BB;">
            Publicar 💗
        </button>
    </form>

</div>
                   @forelse($posts as $post)

    <div class="bg-white rounded-2xl p-6 shadow-sm mb-4">

        <h3 class="font-bold text-lg">
            {{ $post->user->username ?? $post->user->name }}
        </h3>

        <p class="text-gray-400 text-xs mb-3">
            {{ $post->created_at->format('d/m/Y H:i') }}
        </p>

        <p class="text-gray-700 whitespace-pre-line">
            {{ $post->content }}
        </p>
        <form method="POST" action="{{ route('posts.like', $post) }}">
    @csrf

        <button type="submit" class="mt-3 text-pink-500 font-semibold">
        💗 Curtir ({{ $post->likes()->count() }})
        </button>
        </form>

    </div>

@empty

    <div class="bg-white rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold mb-2">💗 Comunidade LUMI</h3>

        <p class="text-gray-500">
            Ainda não temos publicações. Seja a primeira pessoa a compartilhar algo!
        </p>
    </div>

@endforelse

                </div>

                <div class="space-y-6">

                    <div class="bg-white rounded-2xl p-6 shadow-sm">

                        <h2 class="text-xl font-bold mb-4">
                            🎧 Meus fandoms
                        </h2>

                        @forelse(auth()->user()->fandoms as $fandom)

                            <div class="rounded-xl p-3 mb-2"
                                 style="background-color: #FFF0F4;">
                                {{ $fandom->name }}
                            </div>

                        @empty

                            <p class="text-gray-500 text-sm">
                                Você ainda não escolheu seus fandoms.
                            </p>

                        @endforelse

                    </div>

                    <div class="bg-white rounded-2xl p-6 shadow-sm">

                        <h2 class="text-xl font-bold mb-4">
                            🎤 Eventos
                        </h2>

<p class="text-gray-500 text-sm mb-4">
    Descubra shows, encontros de fãs e festivais!
</p>

<a href="{{ route('events.index') }}"
   class="inline-block px-4 py-2 rounded-xl text-white font-bold"
   style="background-color: #F2A7BB;">
    Explorar eventos 🎤
</a>

<a href="{{ route('admin.events.create') }}"
   class="block mt-3 text-sm font-semibold"
   style="color: #B9A7D9;">
    + Cadastrar evento
</a>
                    </div>

                    <div class="rounded-2xl p-6 text-center"
                         style="background-color: #A8DCC5;">

                        <p class="font-bold">
                            One world. Many fandoms. One community.
                        </p>

                        <p class="mt-2 text-2xl">🌎💗</p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
