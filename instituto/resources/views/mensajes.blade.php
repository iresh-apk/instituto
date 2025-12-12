<x-layouts.layout>
    <div class="h-full flex justify-center items-center">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h1 class="text-2xl font-bold mb-6 text-center">Enviar Mensaje</h1>
            
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('mensajes') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Asunto</label>
                    <input type="text" name="asunto" class="w-full p-3 border rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Mensaje</label>
                    <textarea name="mensaje" rows="5" class="w-full p-3 border rounded" required></textarea>
                </div>
                <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded hover:bg-blue-600">
                    Enviar
                </button>
            </form>
        </div>
    </div>
</x-layouts.layout>
