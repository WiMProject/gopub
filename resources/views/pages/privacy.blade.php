<x-modern-layout>
    <div class="page-hero page-hero--red">
        <span class="hero-badge" style="margin-bottom: 14px;"><i class="fas fa-shield-alt"></i> Privacy</span>
        <h1>Privacy Policy</h1>
        <p>Last updated: {{ date('F d, Y') }}</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="card">
                <div class="card-body">
                    <div class="prose">
                        <h2>Introduction</h2>
                        <p>At GoPub, we are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, and safeguard your data when you use our academic publishing platform.</p>

                        <h2>Information We Collect</h2>
                        <h3>Personal Information</h3>
                        <ul>
                            <li>Name and email address when you register</li>
                            <li>Institution affiliation and bio information</li>
                            <li>Profile information you choose to provide</li>
                            <li>Publications and research content you upload</li>
                        </ul>

                        <h3>Usage Information</h3>
                        <ul>
                            <li>Search queries and browsing patterns</li>
                            <li>Publication views and downloads</li>
                            <li>Device information and IP addresses</li>
                            <li>Cookies and similar tracking technologies</li>
                        </ul>

                        <h2>How We Use Your Information</h2>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0;">
                                    <strong>Platform Services</strong>
                                    <p style="margin: 6px 0 0;">Provide and maintain our publishing platform.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #ecfdf5; border-left-color: #059669;">
                                    <strong style="color: #047857;">User Experience</strong>
                                    <p style="margin: 6px 0 0;">Improve and personalize your experience.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #fffbeb; border-left-color: #d97706;">
                                    <strong style="color: #92400e;">Communication</strong>
                                    <p style="margin: 6px 0 0;">Send important updates and notifications.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <div class="callout" style="margin: 0; background: #fef2f2; border-left-color: #dc2626;">
                                    <strong style="color: #b91c1c;">Security</strong>
                                    <p style="margin: 6px 0 0;">Protect against fraud and abuse.</p>
                                </div>
                            </div>
                        </div>

                        <h2>Data Security</h2>
                        <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                        <div class="callout">
                            <strong><i class="fas fa-lock"></i> Security measures include</strong>
                            <ul style="margin: 8px 0 0;">
                                <li>Encrypted data transmission (HTTPS)</li>
                                <li>Secure password hashing</li>
                                <li>Regular security audits</li>
                                <li>Access controls and monitoring</li>
                            </ul>
                        </div>

                        <h2>Your Rights</h2>
                        <p>You have the right to:</p>
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <ul>
                                    <li>Access your personal data</li>
                                    <li>Correct inaccurate information</li>
                                    <li>Delete your account and data</li>
                                </ul>
                            </div>
                            <div class="col-12 col-md-6">
                                <ul>
                                    <li>Export your data</li>
                                    <li>Opt-out of communications</li>
                                    <li>File complaints with authorities</li>
                                </ul>
                            </div>
                        </div>

                        <h2>Contact Information</h2>
                        <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                        <div class="callout">
                            <p style="margin: 0;"><i class="fas fa-envelope"></i> Email: privacy@gopub.com</p>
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
