<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Notas - {{ $subject->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Materia: {{ $subject->name }}</h1>
            <a href="{{ route('subjects.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">← Volver</a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-8">
            <table class="w-full text-left">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-3">Tipo de Actividad</th>
                        <th class="p-3 text-center">Grado / Nota</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Comentario</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subject->activities as $activity)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 font-semibold">{{ $activity->type }}</td>
                        <td class="p-3 text-center bg-blue-50 font-bold text-blue-700">{{ $activity->grade }}</td>
                        <td class="p-3">{{ $activity->date }}</td>
                        <td class="p-3 text-gray-500 italic">{{ $activity->comment ?? 'Sin nota' }}</td>
                        <td class="p-3 flex justify-center gap-2">
                            <form action="{{ route('activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('¿Eliminar esta calificación?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 text-xs">Borrar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-10 text-center text-gray-400">Aún no has registrado notas para esta materia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-8 rounded-lg shadow-inner border-2 border-dashed border-gray-300">
            <h2 class="text-xl font-bold mb-4 text-blue-800">Añadir Nueva Calificación</h2>
            <form action="{{ route('subjects.activities.store', $subject) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600">Tipo</label>
                    <input type="text" name="type" placeholder=" " required class="border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600">Calificación</label>
                    <input type="number" step="0.1" name="grade" placeholder=" " required class="border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600">Fecha de Actividad</label>
                    <input type="date" name="date" required class="border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-600">Comentario</label>
                    <input type="text" name="comment" placeholder=" " class="border p-2 rounded focus:ring-2 focus:ring-blue-400 outline-none">
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition">
                        Guardar Calificación
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>