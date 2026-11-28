<x-modern-layout>
    <div class="page-hero page-hero--violet">
        <span class="hero-badge" style="margin-bottom: 14px;"><i class="fas fa-file-contract"></i> Legal</span>
        <h1>Terms of Service</h1>
        <p>Effective Date: {{ date('F d, Y') }}</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="card">
                <div class="card-body">
                    <div class="prose">
                        <h2>Agreement to Terms</h2>
                        <p>By accessing and using GoPub, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>

                        <h2>Platform Description</h2>
                        <p>GoPub is an academic publishing platform that allows users to:</p>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0;">
                                    <i class="fas fa-upload"></i> <strong>Publish</strong> research papers and academic content
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #ecfdf5; border-left-color: #059669;">
                                    <i class="fas fa-search" style="color: #047857;"></i> <strong style="color: #047857;">Discover</strong> and access academic publications
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #fffbeb; border-left-color: #d97706;">
                                    <i class="fas fa-users" style="color: #92400e;"></i> <strong style="color: #92400e;">Collaborate</strong> with other researchers
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #fef2f2; border-left-color: #dc2626;">
                                    <i class="fas fa-chart-line" style="color: #b91c1c;"></i> <strong style="color: #b91c1c;">Track</strong> publication metrics and analytics
                                </div>
                            </div>
                        </div>

                        <h2>User Responsibilities</h2>
                        <h3>Account Security</h3>
                        <ul>
                            <li>Maintain the confidentiality of your account credentials</li>
                            <li>Notify us immediately of any unauthorized access</li>
                            <li>Accept responsibility for all activities under your account</li>
                        </ul>

                        <h3>Content Guidelines</h3>
                        <ul>
                            <li>Ensure all published content is original or properly attributed</li>
                            <li>Respect intellectual property rights</li>
                            <li>Maintain academic integrity and ethical standards</li>
                            <li>Avoid publishing harmful, offensive, or illegal content</li>
                        </ul>

                        <h2>Intellectual Property</h2>
                        <div class="callout" style="background: #fffbeb; border-left-color: #d97706;">
                            <strong style="color: #92400e;"><i class="fas fa-copyright"></i> Important Notice</strong>
                            <p style="margin: 8px 0 0; color: #92400e;">Authors retain copyright of their published works. By publishing on GoPub, you grant us a non-exclusive license to display, distribute, and promote your content on our platform.</p>
                        </div>

                        <h2>Prohibited Activities</h2>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <ul>
                                    <li>Plagiarism or copyright infringement</li>
                                    <li>Uploading malicious software or viruses</li>
                                    <li>Attempting to gain unauthorized access</li>
                                </ul>
                            </div>
                            <div class="col-12 col-md-6">
                                <ul>
                                    <li>Spamming or sending unsolicited content</li>
                                    <li>Impersonating other users or entities</li>
                                    <li>Violating applicable laws or regulations</li>
                                </ul>
                            </div>
                        </div>

                        <h2>Limitation of Liability</h2>
                        <p>GoPub is provided "as is" without any warranties. We are not liable for any damages arising from the use of our platform, including but not limited to:</p>
                        <ul>
                            <li>Loss of data or content</li>
                            <li>Service interruptions or downtime</li>
                            <li>Unauthorized access to your account</li>
                            <li>Third-party content or actions</li>
                        </ul>

                        <h2>Termination</h2>
                        <p>We reserve the right to terminate or suspend your account at any time for violations of these terms. You may also terminate your account at any time through your profile settings.</p>

                        <h2>Changes to Terms</h2>
                        <p>We may update these terms from time to time. We will notify users of any significant changes via email or platform notifications.</p>

                        <h2>Contact Information</h2>
                        <p>For questions about these Terms of Service, please contact:</p>
                        <div class="callout">
                            <p style="margin: 0;"><i class="fas fa-envelope"></i> Email: legal@gopub.com</p>
                            <p style="margin: 6px 0 0;"><i class="fas fa-user"></i> Developer: Wildan Miladji (WIM)</p>
                        </div>
                    </div>

                    <div class="form-actions" style="justify-content: center;">
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            <i class="fas fa-envelope"></i> Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-modern-layout>
