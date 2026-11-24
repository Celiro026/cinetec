<?php

namespace Database\Seeders;

use App\Models\Pelicula;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PeliculaSeeder extends Seeder
{
    // Películas de CineTec con sus pósters.
    // Se puede ejecutar varias veces: busca por título y no duplica.
    public function run(): void
    {
        $peliculas = [
            [
                'titulo'        => 'Sin salida',
                'sinopsis'      => 'Atrapada por una tormenta de nieve en un área de descanso de carretera, una joven descubre a una niña secuestrada dentro de una furgoneta y debe averiguar cuál de los desconocidos presentes es el captor.',
                'genero'        => 'Suspenso',
                'duracion'      => 96,
                'director'      => 'Damien Power',
                'clasificacion' => '+18',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2022-02-25',
                'poster'        => 'sin-salida.jpg',
            ],
            [
                'titulo'        => 'Minions',
                'sinopsis'      => 'Tres diminutos y torpes secuaces amarillos viajan a Nueva York en busca de una nueva villana a quien servir, terminando en una misión para salvar a su especie.',
                'genero'        => 'Animación',
                'duracion'      => 120,
                'director'      => 'Pierre Coffin, Kyle Balda',
                'clasificacion' => 'APT',
                'idioma'        => 'Español',
                'modalidad'     => 'doblada',
                'fecha_estreno' => '2015-07-09',
                'poster'        => 'minions.jpg',
            ],
            [
                'titulo'        => 'Stray Kids: En concierto',
                'sinopsis'      => 'El fenómeno global del K-pop Stray Kids lleva a la pantalla grande sus conciertos con entradas agotadas en el SoFi Stadium de Los Ángeles durante su gira mundial dominATE, combinando actuaciones en vivo con entrevistas íntimas y material inédito detrás de cámaras.',
                'genero'        => 'Musical',
                'duracion'      => 146,
                'director'      => 'Paul Dugdale y Farah Khalid',
                'clasificacion' => 'APT',
                'idioma'        => 'Coreano',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2026-02-05',
                'poster'        => 'stray-kids.jpg',
            ],
            [
                'titulo'        => 'Scary Movie',
                'sinopsis'      => 'Un grupo de adolescentes torpes es perseguido por un asesino enmascarado un año después de ocultar un atropello accidental, parodiando los clásicos del cine de terror de los 90.',
                'genero'        => 'Comedia',
                'duracion'      => 88,
                'director'      => 'Keenen Ivory Wayans',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2000-07-07',
                'poster'        => 'scary-movie.jpg',
            ],
            [
                'titulo'        => 'Bohemian Rhapsody: La historia de Freddie Mercury',
                'sinopsis'      => 'Narra el ascenso de la banda británica Queen y la vida de su carismático vocalista, Freddie Mercury, desde sus inicios en 1970 hasta su histórica presentación en Live Aid en 1985.',
                'genero'        => 'Drama',
                'duracion'      => 134,
                'director'      => 'Bryan Singer',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2018-11-01',
                'poster'        => 'bohemian-rhapsody.jpg',
            ],
            [
                'titulo'        => 'Spider-Man 2003',
                'sinopsis'      => 'Tras ser picado por una araña genéticamente modificada, el tímido estudiante Peter Parker adquiere superpoderes y asume la identidad de Spider-Man para proteger Nueva York del malvado Duende Verde.',
                'genero'        => 'Acción',
                'duracion'      => 121,
                'director'      => 'Sam Raimi',
                'clasificacion' => 'APT',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2002-05-03',
                'poster'        => 'spiderman-2003.jpg',
            ],
            [
                // Se mantiene como INACTIVA porque FuncionSeeder busca esta
                // película por su título. No aparece en la cartelera.
                'titulo'        => 'Ozzy & Black Sabbath',
                'sinopsis'      => 'Descripción temporal de prueba.',
                'genero'        => 'Musical',
                'duracion'      => 128,
                'clasificacion' => 'APT',
                'estado'        => 'inactiva',
            ],
        ];

        foreach ($peliculas as $datos) {
            // Copia el póster a storage (si existe) y obtiene su ruta
            $poster = $this->copiarPoster($datos['poster'] ?? null);
            unset($datos['poster']);

            if ($poster) {
                $datos['imagen_poster'] = $poster;
            }

            // Si la película ya existe (mismo título) la actualiza; si no, la crea
            Pelicula::updateOrCreate(
                ['titulo' => $datos['titulo']],
                $datos
            );
        }
    }

    // Copia public/img/peliculas/<archivo> a storage/app/public/posters/<archivo>
    // y devuelve la ruta que se guarda en la columna imagen_poster.
    private function copiarPoster(?string $archivo): ?string
    {
        if (! $archivo) {
            return null;
        }

        $origen = public_path('img/peliculas/' . $archivo);

        if (! is_file($origen)) {
            return null;
        }

        $destino = 'posters/' . $archivo;

        Storage::disk('public')->put($destino, file_get_contents($origen));

        return $destino;
    }
}