<?php

namespace App\ViewModels;

use Spatie\ViewModels\ViewModel;
use Illuminate\Support\Collection;

class MoviesViewModel extends ViewModel
{
    public $popularMovies;
    public $nowPlayingMovies;
    public $genres;

    public function __construct($popularMovies, $nowPlayingMovies, $genres)
    {
        $this->popularMovies = $popularMovies;
        $this->nowPlayingMovies = $nowPlayingMovies;
        $this->genres = $genres;
    }

    public function popularMovies() 
    {
        return $this->formatMovies($this->popularMovies);
    }

    public function nowPlayingMovies() 
    {
        return $this->formatMovies($this->nowPlayingMovies);
    }

    public function genres() 
    {
        // Return genres as collection for easy access
        return collect($this->genres);
    }

    private function formatMovies($movies) 
    {
        // Convert genres to collection for mapping
        $genresCollection = collect($this->genres);
        
        return collect($movies)->map(function($movie) use ($genresCollection) {
            $genresFormatted = '';
            
            if (isset($movie['genre_ids']) && is_array($movie['genre_ids'])) {
                $genresFormatted = collect($movie['genre_ids'])->map(function($genreId) use ($genresCollection) {
                    return $genresCollection->get($genreId, '');
                })->filter()->implode(', ');
            }
            
            return collect($movie)->merge([
                'poster_path' => $movie['poster_path'] 
                    ? 'https://image.tmdb.org/t/p/w500/'.$movie['poster_path']
                    : 'https://via.placeholder.com/500x750/1a1a1a/ffffff?text=No+Image',
                'vote_average' => $movie['vote_average'] ? $movie['vote_average'] * 10 . '%' : 'N/A',
                'release_date' => isset($movie['release_date']) 
                    ? (\DateTime::createFromFormat('Y-m-d', $movie['release_date']) 
                        ? date('M d, Y', strtotime($movie['release_date'])) 
                        : 'Invalid date')
                    : 'N/A',
                'genre_names' => $genresFormatted,
            ])->only([
                'id', 'poster_path', 'title', 'vote_average', 'release_date', 'genre_ids', 'genre_names', 'overview'
            ]);
        });
    }
}