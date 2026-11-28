<x-modern-layout>
    <x-slot name="header">
        User Profile
    </x-slot>

    <div class="mb-4">
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    <div class="row">
        <div class="col-12 col-lg-4 mb-4">
            <div class="card">
                <div class="card-body profile-card">
                    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>

                    <h2 class="profile-name">{{ $user->name }}</h2>
                    <p class="profile-email">{{ $user->email }}</p>

                    @if($user->role?->name === 'admin')
                        <span class="badge badge-danger">Admin</span>
                    @elseif($user->role?->name === 'publisher')
                        <span class="badge badge-success">Publisher</span>
                    @else
                        <span class="badge badge-secondary">User</span>
                    @endif

                    <div class="meta-list">
                        <div class="meta-row">
                            <span>Institution</span>
                            <span>{{ $user->institution ?? 'Not specified' }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Publications</span>
                            <span>{{ $user->publications_count }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Joined</span>
                            <span>{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" class="flex-grow-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-block" onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            @if($user->bio)
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Bio</h2>
                    </div>
                    <div class="card-body">
                        <p class="prose" style="margin: 0;">{{ $user->bio }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Publications</h2>
                    <span class="badge badge-primary">{{ $user->publications_count }}</span>
                </div>

                @if($user->publications_count > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th class="text-center">Type</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Views</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->publications as $publication)
                                    <tr>
                                        <td>
                                            <a href="{{ route('publications.show', $publication->id) }}" style="font-weight: 600; color: var(--ink);">
                                                {{ \Illuminate\Support\Str::limit($publication->title, 45) }}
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
                                        <td class="text-center text-secondary">{{ $publication->created_at->format('M d, Y') }}</td>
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
                @else
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-file-alt"></i></div>
                        <h3>No publications found</h3>
                        <p>This user hasn't created any publications yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-modern-layout>
