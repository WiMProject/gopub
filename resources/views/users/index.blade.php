<x-modern-layout>
    <x-slot name="header">
        User Management
    </x-slot>

    <x-slot name="subheader">
        View, filter, and manage the accounts registered in GoPub.
    </x-slot>

    <div class="card card-overflow mb-4">
        <div class="card-body filter-card">
            <div class="filter-head">
                <div>
                    <h2>Filter Users</h2>
                    <p>Search by name, email, or institution and filter by role.</p>
                </div>
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create User
                </a>
            </div>

            <form action="{{ route('users.index') }}" method="GET">
                <div class="filter-grid">
                    <div class="filter-item filter-item--grow">
                        <div class="search-field">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                                class="form-control" placeholder="Search by name, email, institution..." autocomplete="off">
                            <div id="search-suggestions" class="search-suggestions"></div>
                        </div>
                    </div>

                    <div class="filter-item">
                        <select name="role" id="role" class="form-control">
                            <option value="">All Roles</option>
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}" {{ ($role ?? '') == $r->name ? 'selected' : '' }}>{{ ucfirst($r->name) }}</option>
                            @endforeach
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
            <h2 class="card-title">Users</h2>
            <span class="badge badge-primary">{{ $users->total() }} {{ Str::plural('User', $users->total()) }}</span>
        </div>

        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 26%;">Name</th>
                            <th class="text-center" style="width: 22%;">Email</th>
                            <th class="text-center" style="width: 12%;">Role</th>
                            <th class="text-center" style="width: 18%;">Institution</th>
                            <th class="text-center" style="width: 10%;">Publications</th>
                            <th class="text-center" style="width: 12%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                        <a href="{{ route('users.show', $user->id) }}" style="font-weight: 600; color: var(--ink);">
                                            {{ $user->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="text-center text-secondary">{{ $user->email }}</td>
                                <td class="text-center">
                                    @if($user->role?->name === 'admin')
                                        <span class="badge badge-danger">Admin</span>
                                    @elseif($user->role?->name === 'publisher')
                                        <span class="badge badge-success">Publisher</span>
                                    @else
                                        <span class="badge badge-secondary">User</span>
                                    @endif
                                </td>
                                <td class="text-center text-secondary">{{ $user->institution ?? 'Not specified' }}</td>
                                <td class="text-center" style="font-weight: 600;">{{ $user->publications_count }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-primary action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary action-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('users.destroy', $user->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-users"></i></div>
                <h3>No users found</h3>
                <p>No users match your search criteria. Try adjusting your filters.</p>
                <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-redo"></i> Reset Filters
                </a>
            </div>
        @endif

        @if($users->count() > 0)
            <div class="card-footer">
                <div class="pagination-container">
                    <div class="pagination-nav">
                        @if($users->onFirstPage())
                            <span class="pagination-btn disabled"><i class="fas fa-chevron-left"></i> Previous</span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}" class="pagination-btn"><i class="fas fa-chevron-left"></i> Previous</a>
                        @endif
                    </div>

                    <div class="pagination-info">
                        Page <span class="pagination-current">{{ $users->currentPage() }}</span> of {{ $users->lastPage() }}
                    </div>

                    <div class="pagination-nav">
                        @if($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}" class="pagination-btn">Next <i class="fas fa-chevron-right"></i></a>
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
                fetch(`/users/suggestions?query=${encodeURIComponent(query)}`)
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

                    const name = document.createElement('div');
                    name.className = 'suggestion-title';
                    window.appendHighlightedText(name, suggestion.text, searchInput.value);

                    const email = document.createElement('div');
                    email.className = 'suggestion-subtitle';
                    email.textContent = suggestion.email;

                    item.appendChild(name);
                    item.appendChild(email);

                    if (suggestion.institution) {
                        const institution = document.createElement('div');
                        institution.className = 'suggestion-subtitle';
                        institution.style.fontSize = '0.75rem';
                        institution.textContent = suggestion.institution;
                        item.appendChild(institution);
                    }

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
