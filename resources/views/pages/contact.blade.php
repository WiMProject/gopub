<x-modern-layout>
    <div class="page-hero page-hero--green">
        <span class="hero-badge" style="margin-bottom: 14px;"><i class="fas fa-envelope"></i> Support</span>
        <h1>Get in Touch</h1>
        <p>Have questions, suggestions, or need support? We'd love to hear from you!</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="card-title">Send us a Message</h2>
                </div>
                <div class="card-body">
                    <form>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="name" name="name" required
                                        class="form-control" placeholder="Enter your full name">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                <div class="input-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" required
                                        class="form-control" placeholder="Enter your email address">
                                </div>
                            </div>

                            <div class="form-group form-group--full">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <select id="subject" name="subject" required class="form-control">
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="support">Technical Support</option>
                                    <option value="bug">Bug Report</option>
                                    <option value="feature">Feature Request</option>
                                    <option value="partnership">Partnership</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="form-group form-group--full">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="6" required
                                    class="form-control" placeholder="Tell us how we can help you..."></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <span></span>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Contact Information</h2>
                </div>
                <div class="list-group">
                    <div class="list-group-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h6>Email</h6>
                            <small>support@gopub.com</small>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h6>Response Time</h6>
                            <small>Within 24 hours</small>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <h6>Developer</h6>
                            <small>Wildan Miladji (WIM)</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Quick Help</h2>
                </div>
                <div class="list-group">
                    <div class="list-group-item">
                        <i class="fas fa-question-circle"></i>
                        <div>
                            <h6>How to publish?</h6>
                            <small>Go to Publications → Create Publication and fill in the required information.</small>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <i class="fas fa-search"></i>
                        <div>
                            <h6>How to search?</h6>
                            <small>Use the search page with filters by type, author, or keywords.</small>
                        </div>
                    </div>
                    <div class="list-group-item">
                        <i class="fas fa-user-cog"></i>
                        <div>
                            <h6>Account issues?</h6>
                            <small>Contact us with your account details and we'll help you resolve any issues.</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('about') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>
