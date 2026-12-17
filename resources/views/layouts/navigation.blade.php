<nav x-data="{ open: false }" class="bg-white border-b border-pink-100 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <div class="flex items-center gap-8">

                <a href="{{ route('dashboard') }}"
                   class="text-3xl font-black"
                   style="color:#F2A7BB;">
                    LUMI ✨
                </a>

                <div class="hidden sm:flex items-center gap-6">

                    <a href="{{ route('dashboard') }}"
                       class="font-semibold text-gray-600 hover:text-pink-400">
                        🏠 Início
                    </a>

                    <a href="{{ route('events.index') }}"
                       class="font-semibold text-gray-600 hover:text-pink-400">
                        🎤 Eventos
                    </a>

                </div>

            </div>

            <div class="hidden sm:flex items-center gap-4">

                <span class="text-gray-600">
                    Olá, {{ Auth::user()->username ?? Auth::user()->name }}
                </span>

                <a href="{{ route('profile.edit') }}"
                   class="font-semibold"
                   style="color:#B9A7D9;">
                    👤 Meu perfil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="font-semibold text-pink-500">
                        Sair
                    </button>
                </form>

            </div>

            <div class="flex items-center sm:hidden">

                <button @click="open = !open"
                        class="p-2 rounded-lg text-pink-500">
                    ☰
                </button>

            </div>

        </div>

    </div>

    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-3">

        <a href="{{ route('dashboard') }}" class="block text-gray-600">
            🏠 Início
        </a>

        <a href="{{ route('events.index') }}" class="block text-gray-600">
            🎤 Eventos
        </a>

        <a href="{{ route('profile.edit') }}" class="block text-gray-600">
            👤 Meu perfil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-pink-500 font-semibold">
                Sair da conta
            </button>
        </form>

    </div>

</nav>
