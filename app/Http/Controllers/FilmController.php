<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;//

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {        
        $old_films = [];
        if (is_null($year))
        $year = 2000;
    
        $title = "Listado de Pelis Antiguas (Antes de $year)";    
        $films = FilmController::readFilms();

        foreach ($films as $film) {
        //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    // public function listFilms($year = null, $genre = null)
    // {
    //     $films_filtered = [];

    //     $title = "Listado de todas las pelis";
    //     $films = FilmController::readFilms();

    //     //if year and genre are null
    //     if (is_null($year) && is_null($genre))
    //         return view('films.list', ["films" => $films, "title" => $title]);

    //     //list based on year or genre informed
    //     foreach ($films as $film) {
    //         if ((!is_null($year) && is_null($genre)) && $film['year'] == $year){
    //             $title = "Listado de todas las pelis filtrado x año";
    //             $films_filtered[] = $film;
    //         }else if((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)){
    //             $title = "Listado de todas las pelis filtrado x categoria";
    //             $films_filtered[] = $film;
    //         }else if(!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year){
    //             $title = "Listado de todas las pelis filtrado x categoria y año";
    //             $films_filtered[] = $film;
    //         }
    //     }
    //     return view("films.list", ["films" => $films_filtered, "title" => $title]);

        
    // }

    /**
     * Lista de todas las peliculas
     */

        public function listFilms()
    {
        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        return view('films.list', ["films" => $films, "title" => $title]);
    }


    /**
     * Devuelve true si la película ya existe en los datos, false si no existe
     */
    public function isFilm($name = null): bool
    {
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (strtolower(trim($film['name'])) == strtolower(trim($name)))
                return true;
        }
        return false;
    }

    /**
     * Añade una película nueva si no existe y muestra el listado completo
     */
    public function createFilm(Request $request)
    {
        $name = $request->input('name');

        // Si ya existe, volvemos a la página de inicio con un error
        if ($this->isFilm($name)) {
            return redirect('/')->with('error', "La película '$name' ya existe");
        }

        // Si no existe, la añadimos al final de la lista
        $films = FilmController::readFilms();
        $films[] = [
            'name'     => $name,
            'year'     => (int) $request->input('year'),
            'genre'    => $request->input('genre'),
            'country'  => $request->input('country'),
            'duration' => (int) $request->input('duration'),
            'img_url'  => $request->input('img_url'),
        ];


                // Guardamos la lista completa en el archivo JSON
        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // Mostramos todas las películas, incluida la nueva
        return $this->listFilms();
    }

    /**
     * Lista las películas de un año concreto
     */
    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de pelis del año $year";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] == $year)
                $films_filtered[] = $film;
        }
        return view('films.list', ["films" => $films_filtered, "title" => $title]);
    }
    /**
     * Lista las películas de un género concreto
     */
    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];

        $title = "Listado de pelis del género $genre";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (strtolower($film['genre']) == strtolower($genre))
                $films_filtered[] = $film;
        }
        return view('films.list', ["films" => $films_filtered, "title" => $title]);
    }

        /**
     * Una lista de todas las películas ordenadas por año (de más reciente a más antigua)
     */
    public function sortFilms()
    {
        $title = "Lista de películas ordenadas por año";
        $films = FilmController::readFilms();

        usort($films, function ($a, $b) {
            return $b['year'] <=> $a['year'];
        });

        return view('films.list', ["films" => $films, "title" => $title]);
    }

        /**
     * Muestra el numero total de peliculas
     */
    public function countFilms()
    {
        $title = "Contador de películas";
        $films = FilmController::readFilms();
        $total = count($films);

        return view('films.counter', ["total" => $total, "title" => $title]);
    }

}
