<x-modern-layout>
    <div class="mb-4">
        <a href="{{ Auth::check() ? route('publications.index') : route('search') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Publications
        </a>
    </div>

    <article class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div style="flex: 1 1 420px;">
                    <span class="badge badge-primary">{{ ucfirst($publication->publication_type) }}</span>
                    <h1 style="font-size: 1.8rem; font-weight: 800; letter-spacing: -.03em; margin: 12px 0 8px;">
                        {{ $publication->title }}
                    </h1>
                    <p class="text-secondary" style="margin: 0;">
                        <i class="fas fa-user"></i> {{ $publication->authors }}
                    </p>
                </div>

                <div class="pub-meta" style="flex-wrap: wrap; justify-content: flex-end;">
                    <span><i class="fas fa-calendar-alt"></i>{{ $publication->created_at->format('M d, Y') }}</span>
                    <span><i class="fas fa-eye"></i>{{ $publication->views }} views</span>
                    <span><i class="fas fa-download"></i>{{ $publication->downloads }} downloads</span>
                </div>
            </div>

            <div class="prose">
                <h2>Abstract</h2>
                <div class="callout">{{ $publication->abstract }}</div>

                @if($publication->keywords)
                    <h2>Keywords</h2>
                    <div class="pub-tags">
                        @foreach(explode(',', $publication->keywords) as $keyword)
                            <span class="tag">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                @endif

                <h2>Content</h2>
                <div style="white-space: pre-line;">{{ $publication->content }}</div>
            </div>

            @if($publication->file_path)
                <div style="margin-top: 24px;">
                    <a href="{{ route('publications.download', $publication->id) }}" class="btn btn-primary">
                        <i class="fas fa-download"></i> Download Attachment
                    </a>
                </div>
            @endif

            <div class="form-actions">
                <div>
                    <span class="badge {{ $publication->status == 'published' ? 'badge-success' : ($publication->status == 'draft' ? 'badge-secondary' : 'badge-danger') }}">
                        {{ ucfirst($publication->status) }}
                    </span>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    @if(Auth::check() && (Auth::user()->isAdmin() || Auth::id() === $publication->user_id))
                        <a href="{{ route('publications.edit', $publication->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('publications.destroy', $publication->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this publication?')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </article>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Publication Details</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="meta-list" style="margin-top: 0; padding-top: 0; border-top: 0;">
                        <div class="meta-row">
                            <span>Publication Type</span>
                            <span>{{ ucfirst($publication->publication_type) }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Author(s)</span>
                            <span>{{ $publication->authors }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Published By</span>
                            <span>{{ $publication->user->name }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Institution</span>
                            <span>{{ $publication->user->institution ?? 'Not specified' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="meta-list" style="margin-top: 0; padding-top: 0; border-top: 0;">
                        <div class="meta-row">
                            <span>Status</span>
                            <span>
                                <span class="badge {{ $publication->status == 'published' ? 'badge-success' : ($publication->status == 'draft' ? 'badge-secondary' : 'badge-danger') }}">
                                    {{ ucfirst($publication->status) }}
                                </span>
                            </span>
                        </div>
                        <div class="meta-row">
                            <span>Published Date</span>
                            <span>{{ $publication->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Views</span>
                            <span>{{ $publication->views }}</span>
                        </div>
                        <div class="meta-row">
                            <span>Downloads</span>
                            <span>{{ $publication->downloads }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>
