<?php

namespace App\ViewModels;

use Spatie\ViewModels\ViewModel;

class MovieViewModel extends ViewModel
{
    public $movie;

    public function __construct($movie)
    {
        $this->movie = $movie;
    }

    public function movie() 
    {
        return collect($this->movie)->merge([
            'poster_path' => $this->movie['poster_path']
                ? 'https://image.tmdb.org/t/p/w500/'.$this->movie['poster_path']
                : 'https://via.placeholder.com/500x750',
            'backdrop_path' => $this->movie['backdrop_path']
                ? 'https://image.tmdb.org/t/p/w1280/'.$this->movie['backdrop_path']
                : 'https://via.placeholder.com/1280x720',
            'release_date' => isset($this->movie['release_date']) 
                ? date('M d, Y', strtotime($this->movie['release_date'])) 
                : 'N/A',
            'release_year' => isset($this->movie['release_date']) 
                ? date('Y', strtotime($this->movie['release_date'])) 
                : 'N/A',
            'vote_average' => $this->movie['vote_average'] * 10 . '%',
            'genres' => collect($this->movie['genres'])->pluck('name')->implode(', '),
            'crew' => collect($this->movie['credits']['crew'])->take(2),
            'cast' => collect($this->movie['credits']['cast'])->take(5),
            'videos' => collect($this->movie['videos']['results'])->take(1),
            'images' => collect($this->movie['images']['backdrops'])->take(10),
        ])->only([
            'id', 'title', 'poster_path', 'backdrop_path', 'release_date', 
            'vote_average', 'genres', 'overview', 'credits', 'crew', 
            'cast', 'videos', 'images','release_year'
        ]);
    }
}
