@extends('layouts.app')

@section('title', 'Privacy Policy - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10" style="max-width:900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="mb-0">Privacy Policy</h2>
            </div>
            <div class="card-body">
                <p class="text-muted"><strong>Last Updated:</strong> {{ date('F j, Y') }}</p>

                <p>
                    {{ config('app.name') }} ("we", "our", or "us") is committed to protecting your privacy.
                    This Privacy Policy explains how we collect, use, disclose, and safeguard your information
                    when you use our service. Please read it carefully. If you disagree with its terms,
                    please discontinue use of the site.
                </p>

                <h4 class="mt-4">1. Information We Collect</h4>

                <h6>1.1 Information You Provide Directly</h6>
                <ul>
                    <li><strong>Account information:</strong> Name and email address when you register.</li>
                    <li><strong>Credentials:</strong> Your password (stored as a one-way cryptographic hash — we cannot read it).</li>
                </ul>

                <h6>1.2 Information Collected Automatically</h6>
                <ul>
                    <li><strong>Log data:</strong> IP address, browser type, operating system, pages visited, and timestamps.</li>
                    <li><strong>Session data:</strong> A session cookie to keep you authenticated between page loads.</li>
                    <li><strong>CSRF token:</strong> A short-lived token stored in a cookie to protect against cross-site request forgery.</li>
                </ul>

                <h4 class="mt-4">2. How We Use Your Information</h4>
                <ul>
                    <li>To create and manage your account.</li>
                    <li>To authenticate you and maintain your session securely.</li>
                    <li>To send important notices (e.g., changes to this policy).</li>
                    <li>To detect, investigate, and prevent fraudulent or unauthorized activity.</li>
                    <li>To comply with legal obligations.</li>
                </ul>

                <h4 class="mt-4">3. Legal Basis for Processing (GDPR)</h4>
                <p>If you are located in the European Economic Area, we process your personal data under the following lawful bases:</p>
                <ul>
                    <li><strong>Contract:</strong> Processing necessary to provide the service you requested.</li>
                    <li><strong>Legitimate interests:</strong> Security monitoring and fraud prevention.</li>
                    <li><strong>Legal obligation:</strong> Where required by applicable law.</li>
                </ul>

                <h4 class="mt-4">4. Data Retention</h4>
                <p>
                    We retain your account information for as long as your account is active or as needed to provide services.
                    Server access logs are retained for 30 days. You may request deletion of your account at any time
                    by contacting us (see Section 8).
                </p>

                <h4 class="mt-4">5. Sharing Your Information</h4>
                <p>
                    We do not sell, trade, or rent your personal information to third parties.
                    We may share information only in the following circumstances:
                </p>
                <ul>
                    <li><strong>Service providers:</strong> Trusted vendors who assist us in operating the site (hosting, analytics), bound by confidentiality obligations.</li>
                    <li><strong>Legal requirements:</strong> When required by law, court order, or governmental authority.</li>
                    <li><strong>Business transfers:</strong> In connection with a merger, acquisition, or sale of assets, with prior notice to you.</li>
                </ul>

                <h4 class="mt-4">6. Security</h4>
                <p>
                    We implement industry-standard security measures including encrypted password storage (bcrypt),
                    HTTPS enforcement, CSRF protection, and HTTP security headers. However, no method of
                    transmission over the internet is 100% secure. We encourage you to use a strong, unique password.
                </p>

                <h4 class="mt-4">7. Your Rights</h4>
                <p>Depending on your jurisdiction, you may have the right to:</p>
                <ul>
                    <li>Access the personal data we hold about you.</li>
                    <li>Correct inaccurate data.</li>
                    <li>Request deletion of your data ("right to be forgotten").</li>
                    <li>Object to or restrict certain processing.</li>
                    <li>Data portability (receive your data in a structured, machine-readable format).</li>
                    <li>Withdraw consent at any time (where processing is based on consent).</li>
                </ul>

                <h4 class="mt-4">8. Cookies</h4>
                <p>
                    We use essential cookies only: a session cookie for authentication and a CSRF token cookie for security.
                    See our <a href="{{ route('cookies') }}">Cookie Policy</a> for details.
                </p>

                <h4 class="mt-4">9. Children's Privacy</h4>
                <p>
                    Our service is not directed to children under the age of 13. We do not knowingly collect
                    personal information from children. If you believe a child has provided us with personal data,
                    please contact us immediately.
                </p>

                <h4 class="mt-4">10. Changes to This Policy</h4>
                <p>
                    We may update this Privacy Policy periodically. We will notify you of material changes by
                    updating the "Last Updated" date and, where appropriate, by sending an email notification.
                    Continued use of the service after changes constitutes acceptance.
                </p>

                <h4 class="mt-4">11. Contact Us</h4>
                <p>
                    For privacy-related questions or to exercise your rights, contact us at:<br>
                    <strong>Email:</strong> privacy@example.com<br>
                    <strong>Address:</strong> [Your Company Name], [Street Address], [City, State/Province, ZIP], [Country]
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
