<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * CINETEC - CONTROLADOR DE FUNCIONES
 *
 * GLAB 12: Modelos Eloquent y relaciones belongsTo.
 * GLAB 13: Controlador resource, validaciones,
 * persistencia y cancelación lógica.
 */
class FuncionController extends Controller
{
    /**
     * LISTAR Y BUSCAR FUNCIONES
     *
     * Método index del CRUD.
     * Permite buscar por película y filtrar por estado.
     */
    public function index(Request $request): View
    {
        // Obtener los filtros enviados por GET.
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = $request->query('estado', '');

        // Consultar funciones con sus relaciones Eloquent.
        $funciones = Funcion::with(['pelicula', 'sala'])

            // Buscar por título de película.
            ->when(
                $buscar !== '',
                fn($query) => $query->whereHas(
                    'pelicula',
                    fn($sub) => $sub->where(
                        'titulo',
                        'like',
                        "%{$buscar}%"
                    )
                )
            )

            // Filtrar funciones activas o canceladas.
            ->when(
                in_array($estado, ['activa', 'cancelada'], true),
                fn($query) => $query->where('estado', $estado)
            )

            // Ordenar por fecha y hora.
            ->orderBy('fecha')
            ->orderBy('hora_inicio')

            // Mostrar 10 registros por página.
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.funciones.index',
            compact('funciones')
        );
    }

    /**
     * MOSTRAR FORMULARIO DE REGISTRO
     *
     * Método create del CRUD.
     */
    public function create(): View
    {
        // Obtener películas activas.
        $peliculas = Pelicula::where('estado', 'activa')
            ->orderBy('titulo')
            ->get();

        // Obtener salas activas.
        $salas = Sala::where('estado', 'activa')
            ->orderBy('nombre_sala')
            ->get();

        return view(
            'admin.funciones.create',
            compact('peliculas', 'salas')
        );
    }

    /**
     * GUARDAR UNA NUEVA FUNCIÓN
     *
     * Método store del CRUD.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar los datos del formulario.
        $datos = $this->validar($request);

        // CORRECCIÓN: Evitar registrar una hora que ya pasó el mismo día.
        $this->validarHoraFutura($datos['fecha'], $datos['hora_inicio']);

        // Comprobar disponibilidad de la sala.
        $this->comprobarDisponibilidad($datos);

        // Registrar la función utilizando Eloquent.
        Funcion::create([
            ...$datos,
            'hora_fin' => $this->calcularFin($datos),
            'estado' => 'activa',
        ]);

        return redirect()
            ->route('admin.funciones.index')
            ->with(
                'success',
                'Función registrada correctamente.'
            );
    }

    /**
     * MOSTRAR DETALLE DE UNA FUNCIÓN
     *
     * Método show del CRUD.
     */
    public function show(Funcion $funcion): View
    {
        // Cargar las relaciones con película y sala.
        $funcion->load(['pelicula', 'sala']);

        // Consultar la cantidad de entradas registradas.
        $entradasVendidas = DB::table('detalle_entradas')
            ->where('funcion_id', $funcion->id)
            ->count();

        return view('admin.funciones.show', [
            'funcione' => $funcion,
            'entradasVendidas' => $entradasVendidas,
        ]);
    }

    /**
     * MOSTRAR FORMULARIO DE EDICIÓN
     *
     * Método edit del CRUD.
     */
    public function edit(Funcion $funcion): View
    {
        // CORRECCIÓN: Obtener películas activas o la que ya tiene asignada.
        $peliculas = Pelicula::where('estado', 'activa')
            ->orWhere('id', $funcion->pelicula_id)
            ->orderBy('titulo')
            ->get();

        // CORRECCIÓN: Obtener salas activas o la que ya tiene asignada.
        $salas = Sala::where('estado', 'activa')
            ->orWhere('id', $funcion->sala_id)
            ->orderBy('nombre_sala')
            ->get();

        return view(
            'admin.funciones.edit',
            compact('funcion', 'peliculas', 'salas')
        );
    }

    /**
     * ACTUALIZAR UNA FUNCIÓN
     *
     * Método update del CRUD.
     */
    public function update(
        Request $request,
        Funcion $funcion
    ): RedirectResponse {

        // Impedir cambios si existen entradas registradas.
        if ($this->tieneEntradas($funcion)) {

            return back()->with(
                'error',
                'No se puede modificar una función con entradas vendidas.'
            );
        }

        // Validar los datos enviados.
        $datos = $this->validar($request);

        // CORRECCIÓN: Evitar actualizar a una hora que ya pasó el mismo día.
        $this->validarHoraFutura($datos['fecha'], $datos['hora_inicio']);

        // Impedir modificar una función cancelada.
        if ($funcion->estado === 'cancelada') {

            return back()->with(
                'error',
                'No se puede editar una función cancelada.'
            );
        }

        // Verificar si la sala está disponible.
        // Se excluye la función que estamos editando.
        $this->comprobarDisponibilidad(
            $datos,
            $funcion->id
        );

        // Actualizar los campos mediante Eloquent.
        $funcion->update([
            ...$datos,
            'hora_fin' => $this->calcularFin($datos),
        ]);

        return redirect()
            ->route('admin.funciones.index')
            ->with(
                'success',
                'Función actualizada correctamente.'
            );
    }

    /**
     * CANCELAR UNA FUNCIÓN
     *
     * Método destroy del CRUD.
     * Se realiza cancelación lógica, no eliminación física.
     */
    public function destroy(Funcion $funcion): RedirectResponse
    {
        // Verificar si existen entradas registradas.
        if ($this->tieneEntradas($funcion)) {

            return back()->with(
                'error',
                'No es posible cancelar esta función: ya tiene entradas vendidas.'
            );
        }

        // Verificar si ya se encuentra cancelada.
        if ($funcion->estado === 'cancelada') {

            return back()->with(
                'error',
                'La función ya estaba cancelada.'
            );
        }

        // Cancelar sin eliminar el registro de MySQL.
        $funcion->update([
            'estado' => 'cancelada',
        ]);

        return redirect()
            ->route('admin.funciones.index')
            ->with(
                'success',
                'Función cancelada correctamente.'
            );
    }

/**
 * REACTIVAR UNA FUNCIÓN CANCELADA
 *
 * Verifica fecha, hora y disponibilidad
 * antes de cambiar su estado a activa.
 */
public function reactivar(Funcion $funcion): RedirectResponse
{
    // Verificar que la función esté cancelada.
    if ($funcion->estado !== 'cancelada') {
        return back()->with(
            'error',
            'Esta función ya se encuentra activa.'
        );
    }

    // Obtener los datos originales de la función.
    $datos = [
        'pelicula_id' => $funcion->pelicula_id,
        'sala_id' => $funcion->sala_id,
        'fecha' => Carbon::parse($funcion->fecha)->format('Y-m-d'),
        'hora_inicio' => substr($funcion->hora_inicio, 0, 5),
        'precio_entrada' => $funcion->precio_entrada,
    ];

        // Impedir reactivar funciones con fecha u hora pasada.
        $this->validarHoraFutura(
            $datos['fecha'],
            $datos['hora_inicio']
        );

        // Validar película, sala y cruce de horarios.
        // Excluye el registro que se está reactivando.
        $this->comprobarDisponibilidad(
            $datos,
            $funcion->id
        );

        // Cambiar únicamente el estado de la función.
        $funcion->update([
            'estado' => 'activa',
        ]);

        // Regresar al listado con mensaje de confirmación.
        return redirect()
            ->route('admin.funciones.index')
            ->with(
                'success',
                'Función reactivada correctamente.'
            );
    }


    /**
     * VALIDAR DATOS DEL FORMULARIO
     *
     * Utiliza las columnas existentes
     * de la tabla funciones.
     */
    private function validar(Request $request): array
    {
        return $request->validate([

            // Película seleccionada.
            'pelicula_id' => [
                'required',
                'integer',
                Rule::exists('peliculas', 'id'),
            ],

            // Sala seleccionada.
            'sala_id' => [
                'required',
                'integer',
                Rule::exists('salas', 'id'),
            ],

            // Fecha de programación.
            'fecha' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],

            // Hora de inicio.
            'hora_inicio' => [
                'required',
                'date_format:H:i',
            ],

            // Precio de entrada.
            'precio_entrada' => [
                'required',
                'numeric',
                'gt:0',
                'max:999999.99',
            ],

        ], [

            // Mensajes personalizados.
            'fecha.after_or_equal' =>
            'La fecha debe ser hoy o posterior.',

            'hora_inicio.date_format' =>
            'Selecciona una hora válida (HH:MM).',
        ]);
    }

    /**
     * CORRECCIÓN: VALIDAR HORA FUTURA
     *
     * Evita que se programen funciones en horas que ya pasaron
     * si la fecha elegida es la de hoy.
     */
    private function validarHoraFutura(string $fecha, string $horaInicio): void
    {
        $fechaHoraEstreno = Carbon::parse($fecha . ' ' . $horaInicio);

        if ($fechaHoraEstreno->isPast()) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'No puedes programar una función en una hora que ya pasó.',
            ]);
        }
    }

    /**
     * CALCULAR HORA DE FINALIZACIÓN
     *
     * Se utiliza la duración de la película
     * almacenada en MySQL.
     */
    private function calcularFin(array $datos): string
    {
        // Consultar la película seleccionada.
        $pelicula = Pelicula::findOrFail(
            $datos['pelicula_id']
        );

        // Convertir la hora de inicio.
        $inicio = Carbon::createFromFormat(
            'H:i',
            $datos['hora_inicio']
        );

        // Sumar la duración de la película.
        $fin = $inicio->copy()->addMinutes(
            (int) $pelicula->duracion
        );

        // CORRECCIÓN: Se eliminó el bloque que impedía 
        // terminar después de medianoche, ya que un cine
        // real tiene funciones de trasnoche.

        // Devolver la hora calculada.
        return $fin->format('H:i:s');
    }

    /**
     * COMPROBAR DISPONIBILIDAD DE LA SALA
     *
     * Evita programar dos funciones activas
     * en horarios superpuestos.
     */
    private function comprobarDisponibilidad(
        array $datos,
        ?int $exceptoId = null
    ): void {

        // Hora de inicio de la nueva función.
        $inicioNuevo = Carbon::createFromFormat(
            'H:i',
            $datos['hora_inicio']
        );

        // Hora de finalización calculada.
        $finNuevo = Carbon::createFromFormat(
            'H:i:s',
            $this->calcularFin($datos)
        );

        // CORRECCIÓN: Ajuste por si la función cruza la medianoche
        if ($finNuevo->lt($inicioNuevo)) {
            $finNuevo->addDay();
        }

        // Consultar película y sala.
        $pelicula = Pelicula::findOrFail(
            $datos['pelicula_id']
        );

        $sala = Sala::findOrFail(
            $datos['sala_id']
        );

        // Ambas deben encontrarse activas.
        if (
            $pelicula->estado !== 'activa' ||
            $sala->estado !== 'activa'
        ) {

            throw ValidationException::withMessages([
                'sala_id' =>
                'La película y la sala deben estar activas.',
            ]);
        }

        // Consultar otras funciones de la misma sala y fecha.
        $existentes = Funcion::with('pelicula')

            ->where('sala_id', $datos['sala_id'])

            ->whereDate('fecha', $datos['fecha'])

            ->where('estado', 'activa')

            // Excluir la función actual durante la edición.
            ->when(
                $exceptoId !== null,
                fn($q) => $q->where(
                    'id',
                    '!=',
                    $exceptoId
                )
            )

            ->get();

        // Comprobar horarios existentes.
        foreach ($existentes as $existente) {

            // Hora de inicio registrada.
            $inicioActual = Carbon::parse(
                $existente->hora_inicio
            );

            // Calcular hora final si no está registrada.
            $finActual = $existente->hora_fin

                ? Carbon::parse($existente->hora_fin)

                : $inicioActual->copy()->addMinutes(
                    (int) (
                        $existente->pelicula?->duracion ?? 0
                    )
                );

            // CORRECCIÓN: Ajuste si la función existente cruzó la medianoche
            if ($finActual->lt($inicioActual)) {
                $finActual->addDay();
            }

            // CORRECCIÓN: Tiempo de limpieza (20 minutos)
            $tiempoLimpieza = 20;
            $finActualConLimpieza = $finActual->copy()->addMinutes($tiempoLimpieza);
            $finNuevoConLimpieza = $finNuevo->copy()->addMinutes($tiempoLimpieza);

            // Detectar superposición de horarios (con la limpieza incluida).
            if (
                $inicioNuevo->lt($finActualConLimpieza) &&
                $finNuevoConLimpieza->gt($inicioActual)
            ) {

                throw ValidationException::withMessages([
                    'hora_inicio' =>
                    'Cruce de horarios. La sala necesita 20 min de limpieza entre funciones.',
                ]);
            }
        }
    }

    /**
     * VERIFICAR ENTRADAS REGISTRADAS
     *
     * Permite saber si una función ya tiene
     * entradas relacionadas en MySQL.
     */
    private function tieneEntradas(Funcion $funcion): bool
    {
        return DB::table('detalle_entradas')

            ->where('funcion_id', $funcion->id)

            ->exists();
    }
}
