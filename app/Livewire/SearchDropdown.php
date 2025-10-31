<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class SearchDropdown extends Component
{
    public $search = '';
    public function updateSearch($value)
    {
        $this->search = $value;
    }

    public function render()
    {

        $searchResults = [];

        if (strlen($this->search) >= 2) {
          $searchResults  = Http::withToken(config('services.tmdb.token'))
            ->get(env('TMDB_HOST').'search/movie?query='.$this->search)
            ->json()['results'];
        }

        // dump($searchResults);

        return view('livewire.search-dropdown', [
            'searchResults' => collect($searchResults)->take(7)
        ]);
    }
}
