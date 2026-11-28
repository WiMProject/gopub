<x-modern-layout>
    <x-slot name="header">
        Publications
    </x-slot>

    <x-slot name="subheader">
        Browse, filter, and manage the publications in the library.
    </x-slot>

    <div class="card card-overflow mb-4">
        <div class="card-body filter-card">
            <div class="filter-head">
                <div>
                    <h2>Filter Publications</h2>
                    <p>Narrow the list by keyword, type, and ordering.</p>
                </div>
                @if(Auth::user()->canPublish())
                    <a href="{{ route('publications.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Publication
                    </a>
                @endif
            </div>

            <form action="{{ route('publications.index') }}" method="GET">
                <div class="filter-grid">
                    <div class="filter-item filter-item--grow">
                        <div class="search-field">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                                class="form-control" placeholder="Search publications..." autocomplete="off">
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
                            <i class="fas fa-filter"></i> Apply
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">All Publications</h2>
            <span class="badge badge-primary">{{ $publications->total() }} {{ Str::plural('Publication', $publications->total()) }}</span>
        </div>

        @if($publications->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 32%;">Title</th>
                            <th class="text-center" style="width: 12%;">Type</th>
                            <th class="text-center" style="width: 12%;">Status</th>
                            <th class="text-center" style="width: 8%;">Views</th>
                            <th class="text-center" style="width: 10%;">Downloads</th>
                            <th class="text-center" style="width: 12%;">Date</th>
                            <th class="text-center" style="width: 14%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($publications as $publication)
                            <tr>
                                <td>
                                    <a href="{{ route('publications.show', $publication->id) }}" style="font-weight: 600; color: var(--ink);">
                                        {{ \Illuminate\Support\Str::limit($publication->title, 55) }}
                                    </a>
                                </td>
                                <td class="text-center text-secondary">{{ ucfirst($publication->publication_type) }}</td>
                                <td class="text-center">
                                    @if($publication->status == 'published')
                                        <span class="badge badge-success">Published</span>
                                    @elseif($publication->status == 'draft')
                                        <span class="badge badge-secondary">Draft</span>
                                    @else
                                        <span class="badge badge-danger">Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center" style="font-weight: 600;">{{ $publication->views }}</td>
                                <td class="text-center" style="font-weight: 600;">{{ $publication->downloads }}</td>
                                <td class="text-center text-secondary">{{ $publication->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('publications.show', $publication->id) }}" class="btn btn-sm btn-outline-primary action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('publications.edit', $publication->id) }}" class="btn btn-sm btn-outline-secondary action-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('publications.destroy', $publication->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this publication?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-file-alt"></i></div>
                <h3>No publications found</h3>
                <p>You haven't created any publications yet. Start sharing your research with the world.</p>
                @if(Auth::user()->canPublish())
                    <a href="{{ route('publications.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create Publication
                    </a>
                @endif
            </div>
        @endif

        @if($publications->count() > 0)
            <div class="card-footer">
                <div class="pagination-container">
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
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('search');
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
                fetch(`/publications/suggestions?query=${encodeURIComponent(query)}`)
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
                    window.appendHighlightedText(title, suggestion.text, searchInput.value);

                    const authors = document.createElement('div');
                    authors.className = 'suggestion-subtitle';
                    authors.textContent = 'By: ' + suggestion.authors;

                    item.appendChild(title);
                    item.appendChild(authors);
                    item.addEventListener('click', function () {
                        searchInput.value = suggestion.text;
                        suggestionsContainer.style.display = 'none';
                    });

                    suggestionsContainer.appendChild(item);
                });

                suggestionsContainer.style.display = 'block';
            }
        });
    </script>
</x-modern-layout>
