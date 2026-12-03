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
                'titulo'        => 'La Odisea',
                'sinopsis'      => 'Tras la Guerra de Troya, el héroe griego Odiseo emprende un peligroso viaje de regreso a Ítaca para reunirse con su esposa Penélope y su hijo Telémaco, enfrentándose a dioses caprichosos y criaturas mitológicas como el cíclope Polifemo, las sirenas y Circe.',
                'genero'        => 'Acción',
                'duracion'      => 173,
                'director'      => 'Christopher Nolan',
                'clasificacion' => '+14',
                'idioma'        => 'Español',
                'modalidad'     => 'doblada',
                'fecha_estreno' => '2026-07-16',
                'poster'        => 'L99yEtbBk7d0WuK4jaaExDK3Fe8dW0Bp2MAranTG.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'Dune: Parte Tres',
                'sinopsis'      => 'Casi dos décadas después de tomar el control del Imperio, Paul Atreides enfrenta las consecuencias de su reinado, una guerra santa galáctica y una conspiración política con Chani en el centro del misterio.',
                'genero'        => 'Ciencia Ficción',
                'duracion'      => 150,
                'director'      => 'Denis Villeneuve',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2026-11-18',
                'poster'        => 'LfU0V3vFE4b7rkqbMtoa1cR16hdooxbiiCbbLfUi.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'Ramayana: El nacimiento de una leyenda',
                'sinopsis'      => 'Adaptación épica de acción y mitología basada en el clásico relato del príncipe Rama, su destierro y la batalla para rescatar a su esposa Sita de las garras del rey demonio Ravana.',
                'genero'        => 'Aventura',
                'duracion'      => 167,
                'director'      => 'Nitesh Tiwari',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2026-11-26',
                'poster'        => 'UPaIyuD4JftaQngtlbJiMtqW39jbv1y32lIEjpJt.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'Noche Sin Paz 2',
                'sinopsis'      => 'Santa Claus regresa a la acción en Nochebuena para enfrentarse a un nuevo grupo de peligrosos mercenarios y salvar las fiestas usando sus habilidades de combate.',
                'genero'        => 'Comedia',
                'duracion'      => 111,
                'director'      => 'Tommy Wirkola',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'doblada',
                'fecha_estreno' => '2026-11-03',
                'poster'        => '90zqwWy3U6kYo4ui01fcn5GsQ0rG0LLDVHoKsHVn.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'Shaun el Cordero: El Monstruo de Mossy Bottom',
                'sinopsis'      => 'Shaun y el rebaño de la granja Mossy Bottom se embarcan en una divertida aventura para resolver el misterio de una extraña criatura que merodea por el campo.',
                'genero'        => 'Animación',
                'duracion'      => 80,
                'director'      => 'Steve Cox',
                'clasificacion' => 'APT',
                'idioma'        => 'Español',
                'modalidad'     => 'doblada',
                'fecha_estreno' => '2026-12-03',
                'poster'        => 'lJheOP1D52gDZz7W9nD5wBV9Ukq0EqvvzOIFDzii.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'Los Juegos del Hambre: Amanecer en la Cosecha',
                'sinopsis'      => 'Ambientada 24 años antes de la historia de Katniss Everdeen, narra la cosecha de los quincuagésimos Juegos del Hambre (el Segundo Vasallaje de los Veinticinco) y la participación de un joven Haymitch Abernathy.',
                'genero'        => 'Ciencia Ficción',
                'duracion'      => 158,
                'director'      => 'Francis Lawrence',
                'clasificacion' => '+14',
                'idioma'        => 'Inglés',
                'modalidad'     => 'subtitulada',
                'fecha_estreno' => '2026-11-19',
                'poster'        => 'f1Lo78V47V9rlEjIJKYaibIWfj1ZUu4OeieuE1Jz.webp',
                'estado'        => 'activa',
            ],
            [
                'titulo'        => 'La Gran Sangre: Ojo x Ojo',
                'sinopsis'      => 'El expolicía Dragón, Mandril y Tony Blades salen de prisión para encontrar una Lima sumida en el crimen y la extorsión, reactivando su justicia al margen de la ley para desmantelar una red de sicariato.',
                'genero'        => 'Acción',
                'duracion'      => 126,
                'director'      => 'Jorge Carmona',
                'clasificacion' => '+14',
                'idioma'        => 'Español',
                'modalidad'     => 'original',
                'fecha_estreno' => '2026-10-12',
                'poster'        => 'goewdsRy3OnvxqfbHIc5Hj7bJiTXAHAEEXzGE0SS.jpg',
                'estado'        => 'activa',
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