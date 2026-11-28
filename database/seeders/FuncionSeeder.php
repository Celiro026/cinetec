<?php

namespace Database\Seeders;

use App\Models\Funcion;
use App\Models\Pelicula;
use App\Models\Sala;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FuncionSeeder extends Seeder
{
    public function run(): void
    {
        // Obtener películas y salas activas.
        $peliculas = Pelicula::where('estado', 'activa')
            ->orderBy('id')
            ->get();

        $salas = Sala::where('estado', 'activa')
            ->orderBy('id')
            ->get();

        if ($peliculas->isEmpty() || $salas->isEmpty()) {
            $this->command->warn(
                'No hay películas o salas activas.'
            );
            return;
        }

        // Dos horarios por cada fecha.
        $horarios = ['14:00', '19:00'];

        $registradas = 0;
        $omitidas = 0;

        // Recorrer todas las películas activas.
        foreach ($peliculas as $indice => $pelicula) {

            $duracion = (int) $pelicula->duracion;

            if ($duracion <= 0) {
                $this->command->warn(
                    "Duración inválida: {$pelicula->titulo}"
                );
                continue;
            }

            // Distribuir las películas entre las salas.
            $sala = $salas[$indice % $salas->count()];

            // Dos fechas diferentes para cada película.
            for ($dia = 0; $dia < 2; $dia++) {

                $fecha = Carbon::tomorrow()
                    ->addDays(($indice * 2) + $dia)
                    ->format('Y-m-d');

                // Dos horarios para cada fecha.
                foreach ($horarios as $horaInicio) {

                    $inicio = Carbon::parse(
                        $fecha . ' ' . $horaInicio
                    );

                    $fin = $inicio->copy()
                        ->addMinutes($duracion);

                    // Evitar duplicar el mismo registro.
                    $duplicado = Funcion::where(
                        'pelicula_id',
                        $pelicula->id
                    )
                        ->where('sala_id', $sala->id)
                        ->where('fecha', $fecha)
                        ->where('hora_inicio', $horaInicio)
                        ->exists();

                    if ($duplicado) {
                        $omitidas++;
                        continue;
                    }

                    // Consultar ocupación de la sala.
                    $existentes = Funcion::with('pelicula')
                        ->where('sala_id', $sala->id)
                        ->where('estado', 'activa')
                        ->whereBetween('fecha', [
                            $inicio->copy()
                                ->subDay()
                                ->format('Y-m-d'),
                            $fecha,
                        ])
                        ->get();

                    $ocupada = false;

                    foreach ($existentes as $existente) {

                        $fechaExistente = Carbon::parse(
                            $existente->fecha
                        )->format('Y-m-d');

                        $inicioExistente = Carbon::parse(
                            $fechaExistente . ' ' .
                            $existente->hora_inicio
                        );

                        $finExistente = $inicioExistente
                            ->copy()
                            ->addMinutes(
                                (int) ($existente->pelicula?->duracion ?? 0)
                            );

                        // Considerar 20 minutos de limpieza.
                        $cruce =
                            $inicio->lt(
                                $finExistente->copy()->addMinutes(20)
                            ) &&
                            $fin->copy()->addMinutes(20)
                                ->gt($inicioExistente);

                        if ($cruce) {
                            $ocupada = true;
                            break;
                        }
                    }

                    if ($ocupada) {
                        $omitidas++;
                        continue;
                    }

                    // Registrar la función.
                    Funcion::create([
                        'pelicula_id' => $pelicula->id,
                        'sala_id' => $sala->id,
                        'fecha' => $fecha,
                        'hora_inicio' => $horaInicio,
                        'hora_fin' => $fin->format('H:i:s'),
                        'precio_entrada' => 18.00,
                        'estado' => 'activa',
                    ]);

                    $registradas++;
                }
            }
        }

        $this->command->info(
            "Funciones creadas: {$registradas}"
        );

        $this->command->info(
            "Funciones omitidas: {$omitidas}"
        );
    }
}
