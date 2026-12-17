<x-app-layout>

    <div class="py-10" style="background-color: #FFF9EF; min-height: 100vh;">

        <div class="max-w-6xl mx-auto px-6">

            <h1 class="text-3xl font-bold mb-2" style="color: #353535;">
                🎤 Eventos K-pop
            </h1>
<a href="{{ route('admin.events.create') }}"
   class="inline-block px-5 py-3 rounded-xl text-white font-bold mb-6"
   style="background-color: #F2A7BB;">
    + Cadastrar evento
</a>
            <p class="text-gray-500 mb-8">
                Descubra encontros, shows e eventos dos seus fandoms favoritos!
            </p>

            @forelse($events as $event)

                <div class="bg-white rounded-2xl shadow-sm p-6 mb-5">
                    @if($event->ticket_url)
    <a href="{{ $event->ticket_url }}"
       target="_blank"
       rel="noopener noreferrer"
       class="inline-block mt-4 px-5 py-2 rounded-xl text-white font-bold"
       style="background-color:#F2A7BB;">
        🎟️ Ver ingressos
    </a>
@endif

                    <h2 class="text-xl font-bold mb-2" style="color: #353535;">
                        {{ $event->title }}
                    </h2>

                    @if($event->group_name)
                        <p class="text-pink-500 font-semibold mb-2">
                            🎵 {{ $event->group_name }}
                        </p>
                    @endif

                    <p class="text-gray-600 mb-1">
                        📅 {{ $event->event_date->format('d/m/Y') }}
                    </p>

                    @if($event->event_time)
                        <p class="text-gray-600 mb-1">
                            🕒 {{ $event->event_time }}
                        </p>
                    @endif

                    <p class="text-gray-600 mb-1">
                        📍 {{ $event->city }}
                        @if($event->location)
                            - {{ $event->location }}
                        @endif
                    </p>

                    @if($event->description)
                        <p class="text-gray-500 mt-3">
                            {{ $event->description }}
                        </p>
                    @endif

                </div>

            @empty

                <div class="bg-white rounded-2xl p-8 text-center shadow-sm">

                    <h2 class="text-xl font-bold mb-3">
                        💗 Ainda não temos eventos!
                    </h2>

                    <p class="text-gray-500">
                        Em breve teremos novidades para a comunidade LUMI.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
