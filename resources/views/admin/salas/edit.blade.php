@extends('layouts.admin.app')

@section('title', 'Editar sala')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('admin.salas.index') }}"
            class="text-[#214653] hover:text-[#0F9BA8]">
            ← Volver a salas
        </a>

        <h2 class="text-3xl font-bold text-[#102A36] mt-4">
            Editar {{ $sala->nombre_sala }}
        </h2>

        <p class="text-gray-500 mt-2">
            Modifica los datos o la distribución de butacas de la sala.
        </p>
    </div>

    @if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow p-8">

        <form action="{{ route('admin.salas.update', $sala) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">Nombre de la sala</label>
                    <input type="text" name="nombre_sala"
                        value="{{ old('nombre_sala', $sala->nombre_sala) }}" required
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#0F9BA8]">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">Tipo de sala</label>
                    <select name="tipo_sala" required class="w-full border rounded-lg p-3">
                        <option value="2D" {{ old('tipo_sala', $sala->tipo_sala) == '2D' ? 'selected' : '' }}>2D</option>
                        <option value="3D" {{ old('tipo_sala', $sala->tipo_sala) == '3D' ? 'selected' : '' }}>3D</option>
                        <option value="VIP" {{ old('tipo_sala', $sala->tipo_sala) == 'VIP' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">Filas (1 a 6)</label>
                    <input type="number" id="inputFilas" name="filas"
                        value="{{ old('filas', $sala->filas) }}" min="1" max="6" required
                        oninput="actualizarMapa()"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">Columnas (1 a 8)</label>
                    <input type="number" id="inputColumnas" name="columnas"
                        value="{{ old('columnas', $sala->columnas) }}" min="1" max="8" required
                        oninput="actualizarMapa()"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold text-[#214653] mb-2">Estado</label>
                    <select name="estado" required class="w-full border rounded-lg p-3">
                        <option value="activa" {{ old('estado', $sala->estado ?? 'activa') == 'activa' ? 'selected' : '' }}>Activa</option>
                        <option value="inactiva" {{ old('estado', $sala->estado ?? 'activa') == 'inactiva' ? 'selected' : '' }}>Inactiva</option>
                    </select>
                </div>

                <div class="flex items-end pb-3">
                    <p class="text-sm text-[#214653]">
                        Capacidad calculada: <strong id="totalCapacidad" class="text-lg text-[#102A36]">{{ $sala->capacidad }}</strong> asientos
                    </p>
                </div>

                {{-- Mapa de butacas interactivo --}}
                <div class="md:col-span-2 mt-2 rounded-xl border border-gray-200 bg-white p-6">
                    <h3 class="mb-5 text-lg font-bold text-[#102A36]">
                        Mapa de la sala <span class="text-sm font-normal text-gray-500">(haz clic en un asiento para desactivarlo)</span>
                    </h3>

                    {{-- Pantalla --}}
                    <div class="mb-8 rounded-lg bg-[#214653] p-3 text-center text-sm font-bold tracking-[0.3em] text-white shadow-inner">
                        P A N T A L L A
                    </div>

                    <input type="hidden" name="asientos_bloqueados" id="inputBloqueados"
                        value='@json(old("asientos_bloqueados") ? json_decode(old("asientos_bloqueados")) : ($sala->asientos_bloqueados ?? []))'>

                    <div id="previewMapa" class="space-y-3"></div>

                    {{-- Leyenda --}}
                    <div class="mt-7 flex flex-wrap justify-center gap-5 text-xs text-gray-600">
                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-[#0F9BA8]"></span>
                            Disponible
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded bg-gray-400"></span>
                            Desactivado
                        </div>
                    </div>
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.salas.index') }}"
                    class="px-6 py-3 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Cancelar
                </a>
                <button type="submit"
                    class="bg-[#0F9BA8] hover:bg-[#0c828d] text-white px-6 py-3 rounded-lg transition">
                    Actualizar sala
                </button>
            </div>

        </form>

    </div>

</div>

<script>
    const letras = ['A', 'B', 'C', 'D', 'E', 'F'];
    let bloqueados = new Set(JSON.parse(document.getElementById('inputBloqueados').value || '[]'));

    function toggleAsiento(codigo) {
        if (bloqueados.has(codigo)) {
            bloqueados.delete(codigo);
        } else {
            bloqueados.add(codigo);
        }
        actualizarMapa();
    }

    function actualizarMapa() {
        const filas = Math.min(6, Math.max(1, parseInt(document.getElementById('inputFilas').value) || 1));
        const cols = Math.min(8, Math.max(1, parseInt(document.getElementById('inputColumnas').value) || 1));

        const validos = new Set();
        for (let f = 0; f < filas; f++) {
            for (let c = 1; c <= cols; c++) {
                const cod = letras[f] + c;
                if (bloqueados.has(cod)) validos.add(cod);
            }
        }
        bloqueados = validos;

        document.getElementById('inputBloqueados').value = JSON.stringify([...bloqueados]);
        document.getElementById('totalCapacidad').textContent = (filas * cols) - bloqueados.size;

        const contenedor = document.getElementById('previewMapa');
        contenedor.innerHTML = '';

        for (let f = 0; f < filas; f++) {
            let html = `<div class="flex items-center justify-center gap-2">`;
            html += `<span class="w-6 text-center text-sm font-bold text-[#102A36]">${letras[f]}</span>`;

            for (let c = 1; c <= cols; c++) {
                const codigo = letras[f] + c;
                const estaBloqueado = bloqueados.has(codigo);
                const clases = estaBloqueado ?
                    'bg-gray-400 text-white hover:bg-gray-500' :
                    'bg-[#0F9BA8] text-white hover:bg-[#0c828d]';

                html += `<button type="button" onclick="toggleAsiento('${codigo}')" title="Asiento ${codigo}"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg text-xs font-semibold transition ${clases}">
                    ${c}
                </button>`;
            }

            html += `</div>`;
            contenedor.innerHTML += html;
        }
    }

    actualizarMapa();
</script>

@endsection