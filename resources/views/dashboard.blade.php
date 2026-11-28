<x-modern-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <x-slot name="subheader">
        Welcome back, {{ Auth::user()->name }}! Here is what is happening with your publications.
    </x-slot>

    <div class="stat-grid">
        <div class="stat-card stat-card--blue">
            <div class="stat-top">
                <span class="stat-label">Total Publications</span>
                <span class="stat-icon"><i class="fas fa-file-alt"></i></span>
            </div>
            <div class="stat-value">{{ $totalPublications }}</div>
        </div>

        <div class="stat-card stat-card--green">
            <div class="stat-top">
                <span class="stat-label">Total Views</span>
                <span class="stat-icon"><i class="fas fa-eye"></i></span>
            </div>
            <div class="stat-value">{{ $totalViews }}</div>
        </div>

        <div class="stat-card stat-card--amber">
            <div class="stat-top">
                <span class="stat-label">Total Downloads</span>
                <span class="stat-icon"><i class="fas fa-download"></i></span>
            </div>
            <div class="stat-value">{{ $totalDownloads }}</div>
        </div>

        @if(Auth::user()->isAdmin())
            <div class="stat-card stat-card--violet">
                <div class="stat-top">
                    <span class="stat-label">Total Users</span>
                    <span class="stat-icon"><i class="fas fa-users"></i></span>
                </div>
                <div class="stat-value">{{ $totalUsers }}</div>
            </div>
        @else
            <div class="stat-card stat-card--violet">
                <div class="stat-top">
                    <span class="stat-label">Your Role</span>
                    <span class="stat-icon">
                        @if(Auth::user()->isPublisher())
                            <i class="fas fa-user-edit"></i>
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </span>
                </div>
                <div class="stat-value" style="font-size: 1.25rem; text-transform: capitalize;">
                    {{ Auth::user()->role?->name ?? 'No role' }}
                </div>
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-12 col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">Recent Publications</h2>
                    <a href="{{ route('publications.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>

                @if($recentPublications->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-file-alt"></i></div>
                        <h3>No publications found</h3>
                        <p>You have not created any publications yet.</p>
                        @if(Auth::user()->canPublish())
                            <a href="{{ route('publications.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Publication
                            </a>
                        @endif
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Views</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPublications as $publication)
                                    <tr>
                                        <td>
                                            <a href="{{ route('publications.show', $publication->id) }}" style="font-weight: 600; color: var(--ink);">
                                                {{ \Illuminate\Support\Str::limit($publication->title, 55) }}
                                            </a>
                                        </td>
                                        <td class="text-center">{{ ucfirst($publication->publication_type) }}</td>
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
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('publications.show', $publication->id) }}" class="btn btn-sm btn-outline-primary action-btn" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-body profile-card">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <h2 class="profile-name">{{ Auth::user()->name }}</h2>
                    <p class="profile-email">{{ Auth::user()->email }}</p>
                    <span class="badge badge-primary" style="text-transform: capitalize;">
                        {{ Auth::user()->role?->name ?? 'No role' }}
                    </span>

                    <div class="meta-list">
                        @if(Auth::user()->institution)
                            <div class="meta-row">
                                <span>Institution</span>
                                <span>{{ Auth::user()->institution }}</span>
                            </div>
                        @endif
                        @if(Auth::user()->bio)
                            <div class="meta-row">
                                <span>Bio</span>
                                <span style="font-weight: 500;">{{ \Illuminate\Support\Str::limit(Auth::user()->bio, 100) }}</span>
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary btn-block mt-3">
                        <i class="fas fa-user-edit"></i> Edit Profile
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Quick Links</h2>
                </div>
                <div class="list-group">
                    @if(Auth::user()->canPublish())
                        <a href="{{ route('publications.create') }}" class="list-group-item">
                            <i class="fas fa-plus-circle"></i>
                            <div>
                                <h6>Create Publication</h6>
                                <small>Share your research with the world</small>
                            </div>
                        </a>
                    @endif
                    <a href="{{ route('search') }}" class="list-group-item">
                        <i class="fas fa-search"></i>
                        <div>
                            <h6>Search Publications</h6>
                            <small>Find relevant research</small>
                        </div>
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('users.index') }}" class="list-group-item">
                            <i class="fas fa-users-cog"></i>
                            <div>
                                <h6>Manage Users</h6>
                                <small>View and manage user accounts</small>
                            </div>
                        </a>
                        <a href="{{ route('users.create') }}" class="list-group-item">
                            <i class="fas fa-user-plus"></i>
                            <div>
                                <h6>Create User</h6>
                                <small>Add a new user to the system</small>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>
