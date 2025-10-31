<div>
    <div class="relative">
        <input type="text" wire:keyup.debounce.500ms="updateSearch($event.target.value)" class="bg-gray-800 text-sm rounded-full w-64 px-4 pl-8 py-1 focus:outline-gray-700" 
        placeholder="Search">
    <div class="absolute top-0">
        <svg class="fill-current w-4 text-gray-500 mt-2 ml-2" viewBox="0 0 24 24">
            <path 
                class="heroicon-ui" 
                d="M16.32 14.9l5.39 5.4a1 1 0 0 1-1.42 1.4l-5.38-5.38a8 8 0 1 1 1.41-1.41zM10 16a6 6 0 1 0 0-12 6 6 0 0 0 0 12z"
            />
        </svg>
    </div>
    @if (strlen($search) >= 2)
    <div class="absolute text-sm bg-gray-800 rounded w-64 mt-2">
       <ul>
        @if (count($searchResults) > 0)
             @foreach ($searchResults as $result)
                <li class="border-b border-gray-700">
                    <a href="{{ route('movies.show', $result['id']) }}" class="block hover:bg-gray-700 px-3 py-3 flex items-center">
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
</div>
<script src="https://unpkg.com/alpinejs" defer></script>
<script>
    window.deferLoadingAlpine = function (callback) {
        window.addEventListener('alpine:initialized', callback)
    }
</script>