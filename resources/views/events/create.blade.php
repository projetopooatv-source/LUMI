<x-app-layout>
    <div class="py-10" style="background-color:#FFF9EF; min-height:100vh;">
        <div class="max-w-3xl mx-auto px-6">
            <h1 class="text-3xl font-bold mb-6" style="color:#353535;">
                Cadastrar evento 🎤
            </h1>

            <form method="POST" action="{{ route('admin.events.store') }}"
                class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                @csrf

                <input name="title" required placeholder="Nome do evento"
                    class="w-full rounded-xl border-gray-200">

                <input name="group_name" placeholder="Grupo ou fandom"
                    class="w-full rounded-xl border-gray-200">

                <label class="block">Data</label>
                <input type="date" name="event_date" required
                    class="w-full rounded-xl border-gray-200">

                <label class="block">Horário</label>
                <input type="time" name="event_time"
                    class="w-full rounded-xl border-gray-200">

                <input name="city" required placeholder="Cidade"
                    class="w-full rounded-xl border-gray-200">

                <input name="location" placeholder="Local do evento"
                    class="w-full rounded-xl border-gray-200">

                <textarea name="description" rows="4" placeholder="Descrição"
                    class="w-full rounded-xl border-gray-200"></textarea>

                <button class="px-6 py-3 rounded-xl text-white font-bold"
                    style="background:#F2A7BB;">
                    Salvar evento 💗
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
