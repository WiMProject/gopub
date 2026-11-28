<x-modern-layout>
    <x-slot name="header">
        Search Publications
    </x-slot>

    <x-slot name="subheader">
        Find research by title, author, or keyword.
    </x-slot>

    <div class="card card-overflow mb-4">
        <div class="card-body filter-card">
            <form action="{{ route('search') }}" method="GET">
                <div class="filter-grid">
                    <div class="filter-item filter-item--grow">
                        <div class="search-field">
                            <i class="fas fa-search"></i>
                            <input type="text" name="query" id="query" value="{{ $query ?? '' }}"
                                class="form-control" placeholder="Search by title, author, keywords..." autocomplete="off">
                            <div id="search-suggestions" class="search-suggestions"></div>
                        </div>
                    </div>

                    <div class="filter-item">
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

                    <div class="filter-item">
                        <select name="sort" id="sort" class="form-control">
                            <option value="created_at" {{ ($sort ?? 'created_at') == 'created_at' ? 'selected' : '' }}>Sort: Date</option>
                            <option value="title" {{ ($sort ?? '') == 'title' ? 'selected' : '' }}>Sort: Title</option>
                            <option value="views" {{ ($sort ?? '') == 'views' ? 'selected' : '' }}>Sort: Views</option>
                            <option value="downloads" {{ ($sort ?? '') == 'downloads' ? 'selected' : '' }}>Sort: Downloads</option>
                        </select>
                    </div>

                    <div class="filter-item filter-item--xs">
                        <select name="order" id="order" class="form-control">
                            <option value="desc" {{ ($order ?? 'desc') == 'desc' ? 'selected' : '' }}>Desc</option>
                            <option value="asc" {{ ($order ?? '') == 'asc' ? 'selected' : '' }}>Asc</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="section-head">
        <div>
            <h2>{{ isset($query) && $query !== '' ? 'Results for "' . $query . '"' : 'All Publications' }}</h2>
            <p>
                @if(isset($publications))
                    {{ $publications->total() }} {{ Str::plural('result', $publications->total()) }} found
                @endif
            </p>
        </div>
        @if(isset($type) && !empty($type))
            <span class="badge badge-primary">{{ ucfirst($type) }}</span>
        @endif
    </div>

    @if(isset($publications) && $publications->count() > 0)
        <div class="pub-grid pub-grid--3" style="margin-bottom: 26px;">
            @foreach($publications as $publication)
                <article class="pub-card">
                    <div class="pub-card-top">
                        <span class="badge badge-primary">{{ ucfirst($publication->publication_type) }}</span>
                        <span class="pub-date">{{ $publication->created_at->format('M d, Y') }}</span>
                    </div>

                    <h3 class="pub-title">
                        <a href="{{ route('publications.show', $publication->id) }}">
                            {{ \Illuminate\Support\Str::limit($publication->title, 70) }}
                        </a>
                    </h3>

                    <p class="pub-authors">
                        <i class="fas fa-user"></i> {{ \Illuminate\Support\Str::limit($publication->authors, 45) }}
                    </p>

                    <p class="pub-excerpt">{{ \Illuminate\Support\Str::limit($publication->abstract, 160) }}</p>

                    @if($publication->keywords)
                        <div class="pub-tags">
                            @foreach(array_slice(explode(',', $publication->keywords), 0, 4) as $keyword)
                                <span class="tag">{{ trim($keyword) }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="pub-footer">
                        <div class="pub-meta">
                            <span><i class="fas fa-eye"></i>{{ $publication->views }}</span>
                            <span><i class="fas fa-download"></i>{{ $publication->downloads }}</span>
                        </div>
                        <a href="{{ route('publications.show', $publication->id) }}" class="btn btn-sm btn-outline-primary">Read</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination-container" style="border: 1px solid var(--border); border-radius: var(--radius); background: #fff;">
            <div class="pagination-nav">
                @if($publications->onFirstPage())
                    <span class="pagination-btn disabled"><i class="fas fa-chevron-left"></i> Previous</span>
                @else
                    <a href="{{ $publications->previousPageUrl() }}" class="pagination-btn"><i class="fas fa-chevron-left"></i> Previous</a>
                @endif
            </div>

            <div class="pagination-info">
                Page <span class="pagination-current">{{ $publications->currentPage() }}</span> of {{ $publications->lastPage() }}
            </div>

            <div class="pagination-nav">
                @if($publications->hasMorePages())
                    <a href="{{ $publications->nextPageUrl() }}" class="pagination-btn">Next <i class="fas fa-chevron-right"></i></a>
                @else
                    <span class="pagination-btn disabled">Next <i class="fas fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-search"></i></div>
                <h3>No publications found</h3>
                <p>We couldn't find any publications matching your search criteria. Try adjusting your search terms or filters.</p>
                <a href="{{ route('search') }}" class="btn btn-outline-primary">
                    <i class="fas fa-redo"></i> Reset Search
                </a>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('query');
            const suggestionsContainer = document.getElementById('search-suggestions');
            let typingTimer;
            const doneTypingInterval = 300;

            if (!searchInput || !suggestionsContainer) {
                return;
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(typingTimer);
                if (searchInput.value.length >= 2) {
                    typingTimer = setTimeout(fetchSuggestions, doneTypingInterval);
                } else {
                    suggestionsContainer.style.display = 'none';
                }
            });

            document.addEventListener('click', function (e) {
                if (!suggestionsContainer.contains(e.target) && e.target !== searchInput) {
                    suggestionsContainer.style.display = 'none';
                }
            });

            function fetchSuggestions() {
                const query = searchInput.value;
                fetch(`/search/suggestions?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            displaySuggestions(data);
                        } else {
                            suggestionsContainer.style.display = 'none';
                        }
                    })
                    .catch(error => console.error('Error fetching suggestions:', error));
            }

            function displaySuggestions(suggestions) {
                suggestionsContainer.innerHTML = '';
                suggestions.slice(0, 10).forEach(suggestion => {
                    const item = document.createElement('div');
                    item.className = 'suggestion-item';

                    const title = document.createElement('div');
                    title.className = 'suggestion-title';
                    window.appendHighlightedText(title, suggestion, searchInput.value);

                    item.appendChild(title);
                    item.addEventListener('click', function () {
                        searchInput.value = suggestion;
                        suggestionsContainer.style.display = 'none';
                    });

                    suggestionsContainer.appendChild(item);
                });

                suggestionsContainer.style.display = 'block';
            }
        });
    </script>
</x-modern-layout>
