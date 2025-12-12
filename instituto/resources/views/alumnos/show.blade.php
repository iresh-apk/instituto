<x-layouts.layout>
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Detalles del Alumno</h1>

        <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="font-semibold text-gray-600">ID:</span>
                    <p class="text-lg">{{ $alumno->id }}</p>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">DNI:</span>
                    <p class="text-lg">{{ $alumno->dni }}</p>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Nombre:</span>
                    <p class="text-lg">{{ $alumno->nombre }}</p>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Apellidos:</span>
                    <p class="text-lg">{{ $alumno->apellidos }}</p>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Email:</span>
                    <p class="text-lg">{{ $alumno->email }}</p>
                </div>
                <div>
                    <span class="font-semibold text-gray-600">Fecha de Nacimiento:</span>
                    <p class="text-lg">{{ $alumno->f_nac->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="flex gap-4 mt-6">
                <a href="{{ route('alumnos.edit', $alumno) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('alumnos.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </div>
</x-layouts.layout>
