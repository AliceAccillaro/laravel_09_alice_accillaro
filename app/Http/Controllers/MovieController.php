<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovieRequest;
use Illuminate\Http\Request;
use App\Models\Movie;
use Illuminate\Support\Facades\Redirect;

class MovieController extends Controller
{
    // public $movies = [
    //     ['id' => 1, 'title' => 'Psycho', 'director' => 'Alfred Hitchcock', 'img' => '/media/poster/psycho.jpg', 'genres' => 'Horror'],
    //     ['id' => 2, 'title' => 'American Graffiti', 'director' => 'George Lucas', 'img' => '/media/poster/americangraffiti.jpg', 'genres' => 'Drama'],
    //     ['id' => 3, 'title' => 'Grease', 'director' => 'Nancy Meyers', 'img' => '/media/poster/grease.jpg', 'genres' => 'Musical'],
    //     ['id' => 4, 'title' => 'Titanic', 'director' => 'James Cameron', 'img' => '/media/poster/titanic.jpg', 'genres' => 'Romance'],
    //     ['id' => 5, 'title' => 'Minions', 'director' => 'Pierre Coffin', 'img' => '/media/poster/minion.jpg', 'genres' => 'Comedy'],
    // ];

    public function index()
    {
        $movies = Movie::all();
        return view('movie.index', ['movies' => $movies]);
    }

    public function MovieList()
    {
        $movies = Movie::all();
        return view('movie.movies', compact('movies'));
    }

    public function MovieDetail($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movie.movie-detail', compact('movie'));
    }

    public function create()
    {
        return view('movie.create');
    }

    public function store(MovieRequest $request)
    {
        $path = null;

        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('images', 'public');
        }

        $movie = Movie::create([
            'title' => $request->title,
            'director' => $request->director,
            'year' => $request->year,
            'plot' => $request->plot,
            'img' => $path
        ]);

        return redirect()->route('homepage')
            ->with('successMessage', 'Hai correttamente inserito il tuo film!');
    }
}
