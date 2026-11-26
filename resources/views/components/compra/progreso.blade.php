@props([
'paso' => 1,
'funcionId' => null,
'peliculaId' => null,
'asientos' => [],
])

@php
$paso = max(1, min(5, (int) $paso));

$etapas = [
['numero' => 1, 'nombre' => 'Película', 'icono' => 'pelicula'],
['numero' => 2, 'nombre' => 'Asientos', 'icono' => 'asientos'],
['numero' => 3, 'nombre' => 'Confitería', 'icono' => 'confiteria'],
['numero' => 4, 'nombre' => 'Carrito', 'icono' => 'carrito'],
['numero' => 5, 'nombre' => 'Pago', 'icono' => 'pago'],
];

$anchoLinea = match ($paso) {
1 => 'w-0',
2 => 'w-1/4',
3 => 'w-2/4',
4 => 'w-3/4',
5 => 'w-full',
};
@endphp

<section class="mb-5 rounded-2xl border border-gray-100 bg-white px-3 py-3 shadow-sm sm:px-5 sm:py-4">

    {{-- ENCABEZADO --}}
    {{-- ETAPAS Y LÍNEA CONECTORA --}}
    <div class="relative">

        {{-- LÍNEA DE FONDO --}}
        <div class="absolute left-[10%] right-[10%] top-4 h-0.5 bg-gray-200 sm:top-[18px]">

            {{-- LÍNEA DE PROGRESO --}}
            <div class="h-full rounded-full bg-[#F28C45] transition-all duration-500 {{ $anchoLinea }}"></div>

        </div>

        {{-- CÍRCULOS --}}
        <div class="relative z-10 grid grid-cols-5 gap-1 sm:gap-3">

            @foreach ($etapas as $etapa)

            @php
            $completado = $etapa['numero'] < $paso;
                $actual=$etapa['numero']===$paso;

                $urlAnterior=match ($etapa['numero']) {
                1=> $peliculaId
                ? route('funciones', $peliculaId)
                : null,

                2 => $funcionId
                ? route('asientos', [
                'funcion' => $funcionId,
                'asientos' => $asientos,
                ])
                : null,

                3 => ($funcionId && count($asientos) > 0)
                ? route('compra.confiteria', [
                'funcion_id' => $funcionId,
                'asientos' => $asientos,
                ])
                : null,

                4 => ($funcionId && count($asientos) > 0)
                ? route('resumen', [
                'funcion_id' => $funcionId,
                'asientos' => $asientos,
                ])
                : null,
                default => null,
                };

                $claseCirculo = $actual
                ? 'bg-[#F28C45] text-[#102A36] ring-2 ring-[#F28C45]/25'
                : ($completado
                ? 'bg-[#102A36] text-white'
                : 'bg-gray-100 text-gray-400');

                $puedeRegresar = $completado && $urlAnterior !== null;
                @endphp

                <div class="flex min-w-0 flex-col items-center text-center">

                    {{-- CÍRCULO INTERACTIVO --}}
                    @if ($puedeRegresar)

                    <a
                        href="{{ $urlAnterior }}"
                        title="Volver a {{ $etapa['nombre'] }}"
                        class="flex h-8 w-8 items-center justify-center rounded-full shadow-sm transition hover:scale-110 sm:h-9 sm:w-9 {{ $claseCirculo }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 sm:h-5 sm:w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </a>

                    @else

                    <span class="flex h-8 w-8 items-center justify-center rounded-full shadow-sm sm:h-9 sm:w-9 {{ $claseCirculo }}">

                        @switch($etapa['icono'])

                        @case('pelicula')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M3 8h18M3 16h18M7 4v4m0 8v4m10-16v4m0 8v4" />
                        </svg>
                        @break

                        @case('asientos')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 11V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v5" />
                            <path d="M3 11h18v6H3z" />
                            <path d="M5 17v3m14-3v3" />
                        </svg>
                        @break

                        @case('confiteria')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 9 2 12h10l2-12" />
                            <path d="M5 9h14" />
                            <path d="M7 9V5a2 2 0 0 1 4 0v4" />
                            <path d="M13 9V4a2 2 0 0 1 4 0v5" />
                        </svg>
                        @break

                        @case('carrito')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.5L22 8H6" />
                            <circle cx="10" cy="20" r="1" />
                            <circle cx="18" cy="20" r="1" />
                        </svg>
                        @break

                        @case('pago')
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <path d="M2 10h20M6 15h4" />
                        </svg>
                        @break

                        @endswitch

                    </span>

                    @endif

                    {{-- NOMBRE DE LA ETAPA --}}
                    <span class="mt-1 text-[9px] font-semibold leading-tight sm:text-xs
                        {{ $actual
                            ? 'text-[#C66A28]'
                            : ($completado ? 'text-[#102A36]' : 'text-gray-400') }}">
                        {{ $etapa['nombre'] }}
                    </span>

                </div>

                @endforeach

        </div>
    </div>

</section>