<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Materias</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-gray-800 text-center">Gestor de Calificaciones</h1>

        <div class="bg-white p-6 rounded-lg shadow-md mb-8 border-l-4 border-blue-600">
            <h2 class="text-lg font-bold mb-4">Añadir Nueva Materia</h2>
            <form action="{{ route('subjects.store') }}" method="POST" class="flex gap-4">
                @csrf
                <input type="text" name="name" placeholder="Nombre de la materia (Ej: Programación)" required 
                       class="flex-1 border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700 transition">
                    + Crear Materia
                </button>
            </form>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-4">Materia</th>
                        <th class="p-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $subject)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-4 font-medium text-lg text-gray-700">{{ $subject->name }}</td>
                        <td class="p-4 text-right flex justify-end gap-2">
                            <a href="{{ route('subjects.show', $subject) }}" class="text-blue-600 font-bold hover:underline py-1 px-3">
                                Ver Notas →
                            </a>
                            <form action="{{ route('subjects.destroy', $subject) }}" method="POST" onsubmit="return confirm('¿Borrar materia y todas sus notas?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-sm italic">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="p-10 text-center text-gray-400 italic">No hay materias registradas. ¡Crea la primera arriba!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>