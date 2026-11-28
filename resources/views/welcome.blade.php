<x-modern-layout>
    <section class="hero">
        <div class="hero-grid">
            <div>
                <span class="hero-badge"><i class="fas fa-book-open"></i> Open academic publishing</span>
                <h1 class="hero-title">Discover and share academic publications</h1>
                <p class="hero-text">
                    GoPub is a platform for publishing, discovering, and managing academic content. Share your research with the world and find relevant publications in your field.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('search') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-search"></i> Browse Publications
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus"></i> Join Now
                        </a>
                    @else
                        @if(Auth::user()->canPublish())
                            <a href="{{ route('publications.create') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-plus"></i> Create Publication
                            </a>
                        @endif
                    @endguest
                </div>
            </div>
            <div class="hero-visual">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80"
                     alt="Library with books">
                <div class="hero-float">
                    <i class="fas fa-file-alt"></i>
                    <div>
                        <strong>{{ $publications->count() }}</strong>
                        <span>Recent publications</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Everything you need</h2>
                <p>A complete toolkit for academic publishing and research discovery.</p>
            </div>
        </div>

        <div class="feature-grid">
            <div class="feature-card feature-card--blue">
                <div class="feature-icon"><i class="fas fa-upload"></i></div>
                <h3>Publish Your Work</h3>
                <p>Share your research papers, journals, articles, and academic work with the world.</p>
            </div>
            <div class="feature-card feature-card--green">
                <div class="feature-icon"><i class="fas fa-search"></i></div>
                <h3>Advanced Search</h3>
                <p>Find relevant publications with a powerful search engine and flexible filtering options.</p>
            </div>
            <div class="feature-card feature-card--amber">
                <div class="feature-icon"><i class="fas fa-users"></i></div>
                <h3>User Management</h3>
                <p>Role-based access for administrators, publishers, and regular users with appropriate permissions.</p>
            </div>
            <div class="feature-card feature-card--violet">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Analytics</h3>
                <p>Track views and downloads of your publications to measure their reach and impact.</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <h2>Recent Publications</h2>
                <p>The latest work shared by our community.</p>
            </div>
            <a href="{{ route('search') }}" class="btn btn-sm btn-outline-primary">View All</a>
        </div>

        @if($publications->isEmpty())
            <div class="card">
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-file-alt"></i></div>
                    <h3>No publications yet</h3>
                    <p>No publications have been published yet. Be the first to share your research.</p>
                </div>
            </div>
        @else
            <div class="pub-grid">
                @foreach($publications as $publication)
                    <article class="pub-card">
                        <div class="pub-card-top">
                            <span class="badge badge-primary">{{ ucfirst($publication->publication_type) }}</span>
                            <span class="pub-date">{{ $publication->created_at->format('M d, Y') }}</span>
                        </div>
                        <h3 class="pub-title">
                            <a href="{{ route('publications.show', $publication->id) }}">
                                {{ \Illuminate\Support\Str::limit($publication->title, 60) }}
                            </a>
                        </h3>
                        <p class="pub-authors">
                            <i class="fas fa-user"></i> {{ \Illuminate\Support\Str::limit($publication->authors, 40) }}
                        </p>
                        <p class="pub-excerpt">{{ \Illuminate\Support\Str::limit($publication->abstract, 120) }}</p>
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
        @endif
    </section>

    <section class="section">
        <div class="cta-panel">
            <h2>Ready to get started?</h2>
            <p>Join our community of researchers, academics, and knowledge seekers. Publish your work and discover new insights.</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light">
                        <i class="fas fa-user-plus"></i> Register Now
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @else
                    @if(Auth::user()->canPublish())
                        <a href="{{ route('publications.create') }}" class="btn btn-light">
                            <i class="fas fa-plus"></i> Create Publication
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </section>
</x-modern-layout>
