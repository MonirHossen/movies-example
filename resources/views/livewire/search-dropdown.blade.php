<div class="relative" 
    x-data="{isOpen: true}" 
    @click.away="isOpen = false"
    >
        <input type="text" 
            wire:model.live.debounce.500ms="search"
            x-ref="search"
            @keydown.window.prevent.slash="$refs.search.focus()"
            @focus="isOpen = true"
            @keydown="isOpen = true"
            @keydown.escape.window="isOpen = false"
            @keydown.shift.tab="isOpen = false"
            class="bg-gray-800 text-sm rounded-full w-64 px-4 pl-8 py-1 focus:outline-gray-700" 
            placeholder="Search"
        >
    <div class="absolute top-0">
        <svg class="fill-current w-4 text-gray-500 mt-2 ml-2" viewBox="0 0 24 24">
            <path 
                class="heroicon-ui" 
                d="M16.32 14.9l5.39 5.4a1 1 0 0 1-1.42 1.4l-5.38-5.38a8 8 0 1 1 1.41-1.41zM10 16a6 6 0 1 0 0-12 6 6 0 0 0 0 12z"
            />
        </svg>
    </div>
    @if (strlen($search) >= 2)
    <div class="z-50 absolute text-sm bg-gray-800 rounded w-64 mt-4"
     x-show.transition.opacity="isOpen"
     @keydown.escape.window="isOpen = false"
     >
       <ul>
        @if (count($searchResults) > 0)
             @foreach ($searchResults as $result)
                <li class="border-b border-gray-700">
                    <a href="{{ route('movies.show', $result['id']) }}" class="block hover:bg-gray-700 px-3 py-3 flex items-center"
                       @if ($loop->last)
                           @keydown.tab="isOpen = false"
                       @endif
                    >
                        @if ($result['poster_path'])
                            <img src="{{ 'https://image.tmdb.org/t/p/w92/' . $result['poster_path'] }}" alt="poster" class="w-8">
                            @else
                            <img src="https://placehold.co/50x75" alt="poster" class="w-8">
                        @endif
                        <span class="ml-4">{{ $result['title'] }}</span>
                    </a>
                </li>
             @endforeach
             @else 
             <div class="px-3 py-3">
                No results for "{{ $search }}"
             </div>
        @endif
       </ul>
    </div>
    @endif
</div>
