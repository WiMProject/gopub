<x-modern-layout>
    <div class="page-hero">
        <span class="hero-badge" style="margin-bottom: 14px;"><i class="fas fa-book-open"></i> About GoPub</span>
        <h1>About GoPub</h1>
        <p>A modern platform for academic publishing, research sharing, and knowledge discovery built with passion for education and research.</p>
    </div>

    <div class="row mb-4">
        <div class="col-12 col-md-6 mb-4">
            <div class="feature-card h-100">
                <div class="feature-icon" style="--color: #059669; --soft: #d1fae5;">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>To democratize access to academic knowledge by providing a user-friendly platform where researchers, academics, and students can easily publish, discover, and share scholarly content.</p>
            </div>
        </div>

        <div class="col-12 col-md-6 mb-4">
            <div class="feature-card h-100">
                <div class="feature-icon" style="--color: #d97706; --soft: #fef3c7;">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To become the leading platform for academic publishing in Indonesia, fostering collaboration and innovation in research communities worldwide.</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Meet the Developer</h2>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-12 col-md-4 text-center mb-4 mb-md-0">
                    <div class="avatar" style="width: 130px; height: 130px; font-size: 2.4rem; background: linear-gradient(135deg, #8b5cf6, #7c3aed);">WM</div>
                </div>
                <div class="col-12 col-md-8">
                    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 4px;">Wildan Miladji</h3>
                    <p style="color: #7c3aed; font-weight: 600; margin-bottom: 12px;">Full Stack Developer &amp; Creator of GoPub</p>
                    <p class="prose" style="margin-bottom: 18px;">
                        A passionate developer dedicated to creating innovative solutions for the academic community. With expertise in modern web technologies, Wildan built GoPub to bridge the gap between researchers and knowledge seekers, making academic publishing more accessible and user-friendly.
                    </p>
                    <div class="pub-tags">
                        <span class="badge badge-primary">Laravel</span>
                        <span class="badge badge-success">PHP</span>
                        <span class="badge badge-warning">JavaScript</span>
                        <span class="badge badge-danger">MySQL</span>
                        <span class="badge" style="background: #ede9fe; color: #6d28d9;">UI/UX Design</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Platform Features</h2>
        </div>
        <div class="card-body">
            <div class="feature-grid">
                <div class="feature-card feature-card--blue">
                    <div class="feature-icon"><i class="fas fa-upload"></i></div>
                    <h3>Easy Publishing</h3>
                    <p>Simple and intuitive interface for publishing research papers.</p>
                </div>
                <div class="feature-card feature-card--green">
                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                    <h3>Advanced Search</h3>
                    <p>Powerful search engine with flexible filtering capabilities.</p>
                </div>
                <div class="feature-card feature-card--amber">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h3>User Management</h3>
                    <p>Role-based access control for different user types.</p>
                </div>
                <div class="feature-card feature-card--violet">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Analytics</h3>
                    <p>Track views and downloads of your publications.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="cta-panel" style="background: linear-gradient(135deg, #064e3b, #059669);">
        <h2>Get in Touch</h2>
        <p>Have questions or suggestions? We'd love to hear from you!</p>
        <a href="{{ route('contact') }}" class="btn btn-light">
            <i class="fas fa-envelope"></i> Contact Us
        </a>
    </div>
</x-modern-layout>
