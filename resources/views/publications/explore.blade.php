<x-modern-layout>
    <x-slot name="header">
        Explore Publications
    </x-slot>

    <x-slot name="subheader">
        Discover research and academic work shared by our community.
    </x-slot>

    <div class="card mb-4" style="animation: slideInDown 0.6s ease-out;">
        <div class="card-body">
            <form action="{{ route('publications.explore') }}" method="GET">
                <div class="row">
                    <div class="col-12 col-md-5 mb-3 mb-md-0">
                        <div style="position: relative;">
                            <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); z-index: 10; color: #3b82f6;">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" name="query" id="query" value="{{ $query ?? '' }}"
                                class="form-control" style="padding-left: 2.5rem;"
                                placeholder="Search by title, author, keywords..." autocomplete="off">
                            <div id="search-suggestions" class="search-suggestions"></div>
                        </div>
                    </div>

                    <div class="col-12 col-md-3 mb-3 mb-md-0">
                        <select name="type" id="type" class="form-control">
                            <option value="">All Types</option>
                            <option value="jurnal" {{ ($type ?? '') == 'jurnal' ? 'selected' : '' }}>Journal</option>
                            <option value="karya ilmiah" {{ ($type ?? '') == 'karya ilmiah' ? 'selected' : '' }}>Scientific Work</option>
                            <option value="artikel" {{ ($type ?? '') == 'artikel' ? 'selected' : '' }}>Article</option>
                            <option value="makalah" {{ ($type ?? '') == 'makalah' ? 'selected' : '' }}>Paper</option>
                            <option value="skripsi" {{ ($type ?? '') == 'skripsi' ? 'selected' : '' }}>Thesis</option>
                            <option value="tesis" {{ ($type ?? '') == 'tesis' ? 'selected' : '' }}>Master's Thesis</option>
                            <option value="disertasi" {{ ($type ?? '') == 'disertasi' ? 'selected' : '' }}>Dissertation</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-2 mb-3 mb-md-0">
                        <select name="sort" id="sort" class="form-control">
                            <option value="created_at" {{ ($sort ?? 'created_at') == 'created_at' ? 'selected' : '' }}>Newest</option>
                            <option value="title" {{ ($sort ?? '') == 'title' ? 'selected' : '' }}>Title</option>
                            <option value="views" {{ ($sort ?? '') == 'views' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="downloads" {{ ($sort ?? '') == 'downloads' ? 'selected' : '' }}>Most Downloaded</option>
                        </select>
                    </div>

                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary btn-block" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); border: none;">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($publications->count() > 0)
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0;">
                {{ $publications->total() }} {{ Str::plural('Publication', $publications->total()) }} Found
            </h2>
        </div>

        <div class="row">
            @foreach($publications as $publication)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="card h-100" style="transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.1)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06)'">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge badge-primary">{{ ucfirst($publication->publication_type) }}</span>
                                <small style="color: #6b7280;">{{ $publication->created_at->format('M d, Y') }}</small>
                            </div>
                            <h3 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">
                                <a href="{{ route('publications.show', $publication->id) }}" style="color: #1f2937; text-decoration: none;">
                                    {{ \Illuminate\Support\Str::limit($publication->title, 60) }}
                                </a>
                            </h3>
                            <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-user mr-1"></i> {{ \Illuminate\Support\Str::limit($publication->authors, 40) }}
                            </p>
                            <p style="color: #4b5563; font-size: 0.875rem; margin-bottom: 1rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; flex-grow: 1;">
                                {{ \Illuminate\Support\Str::limit($publication->abstract, 120) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div style="font-size: 0.75rem; color: #6b7280;">
                                    <i class="fas fa-eye mr-1"></i> {{ $publication->views }}
                                    <i class="fas fa-download ml-2 mr-1"></i> {{ $publication->downloads }}
                                </div>
                                <a href="{{ route('publications.show', $publication->id) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-footer" style="border-top: none;">
                <div class="pagination-container">
                    <div class="pagination-nav">
                        @if($publications->onFirstPage())
                            <span class="pagination-btn disabled">
                                <i class="fas fa-chevron-left"></i> Previous
                            </span>
                        @else
                            <a href="{{ $publications->previousPageUrl() }}" class="pagination-btn">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        @endif
                    </div>

                    <div class="pagination-info">
                        Page <span class="pagination-current">{{ $publications->currentPage() }}</span> of {{ $publications->lastPage() }}
                    </div>

                    <div class="pagination-nav">
                        @if($publications->hasMorePages())
                            <a href="{{ $publications->nextPageUrl() }}" class="pagination-btn">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="pagination-btn disabled">
                                Next <i class="fas fa-chevron-right"></i>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <div style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;">
                    <i class="fas fa-search"></i>
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; color: #1f2937;">No publications found</h3>
                <p style="color: #6b7280; max-width: 500px; margin-left: auto; margin-right: auto; margin-bottom: 1.5rem;">
                    @if($query || $type)
                        No publications match your search criteria. Try adjusting your filters.
                    @else
                        No publications have been published yet. Check back later!
                    @endif
                </p>
                @if($query || $type)
                    <a href="{{ route('publications.explore') }}" class="btn btn-outline-primary">
                        <i class="fas fa-redo mr-1"></i> Reset Filters
                    </a>
                @endif
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('query');
            const suggestionsContainer = document.getElementById('search-suggestions');
            let typingTimer;
            const doneTypingInterval = 300;

            if (searchInput && suggestionsContainer) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(typingTimer);
                    if (searchInput.value.length >= 2) {
                        typingTimer = setTimeout(fetchSuggestions, doneTypingInterval);
                    } else {
                        suggestionsContainer.style.display = 'none';
                    }
                });

                document.addEventListener('click', function(e) {
                    if (e.target !== searchInput && e.target !== suggestionsContainer) {
                        suggestionsContainer.style.display = 'none';
                    }
                });

                function fetchSuggestions() {
                    const query = searchInput.value;
                    fetch(`{{ route('search.suggestions') }}?query=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.length > 0) {
                                displaySuggestions(data);
                            } else {
                                suggestionsContainer.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching suggestions:', error);
                        });
                }

                function displaySuggestions(suggestions) {
                    suggestionsContainer.innerHTML = '';

                    suggestions.slice(0, 10).forEach(suggestion => {
                        const item = document.createElement('div');
                        item.className = 'suggestion-item';

                        const title = document.createElement('div');
                        title.className = 'suggestion-title';
                        title.textContent = suggestion;

                        item.appendChild(title);

                        item.addEventListener('click', function() {
                            searchInput.value = suggestion;
                            suggestionsContainer.style.display = 'none';
                            searchInput.closest('form').submit();
                        });

                        suggestionsContainer.appendChild(item);
                    });

                    suggestionsContainer.style.display = 'block';
                }
            }
        });
    </script>
</x-modern-layout>
