@extends('layouts.app')

@section('title', 'Terms of Service - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10" style="max-width:900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="mb-0">Terms of Service</h2>
            </div>
            <div class="card-body">
                <p class="text-muted"><strong>Last Updated:</strong> {{ date('F j, Y') }}</p>

                <p>
                    Please read these Terms of Service ("Terms") carefully before using {{ config('app.name') }}
                    (the "Service") operated by [Your Company Name] ("we", "us", or "our").
                    By accessing or using the Service you agree to be bound by these Terms.
                    If you do not agree, do not use the Service.
                </p>

                <h4 class="mt-4">1. Eligibility</h4>
                <p>
                    You must be at least 13 years old to use this Service. By using the Service, you represent
                    that you are of legal age to form a binding contract and are not barred from receiving services
                    under the laws of any applicable jurisdiction.
                </p>

                <h4 class="mt-4">2. Accounts</h4>
                <ul>
                    <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
                    <li>You are responsible for all activity that occurs under your account.</li>
                    <li>You must notify us immediately of any unauthorized use of your account.</li>
                    <li>You may not use another person's account without permission.</li>
                    <li>We reserve the right to terminate accounts that violate these Terms.</li>
                </ul>

                <h4 class="mt-4">3. Acceptable Use</h4>
                <p>You agree <strong>not</strong> to:</p>
                <ul>
                    <li>Use the Service for any unlawful purpose or in violation of any regulations.</li>
                    <li>Attempt to gain unauthorized access to any part of the Service or its infrastructure.</li>
                    <li>Transmit viruses, malware, or any code of a destructive nature.</li>
                    <li>Engage in scraping, crawling, or data mining without prior written consent.</li>
                    <li>Harass, abuse, or harm another person through the Service.</li>
                    <li>Impersonate any person or entity or misrepresent your affiliation with any person or entity.</li>
                    <li>Interfere with or disrupt the integrity or performance of the Service.</li>
                </ul>

                <h4 class="mt-4">4. Intellectual Property</h4>
                <p>
                    The Service and its original content, features, and functionality are and will remain the
                    exclusive property of [Your Company Name] and its licensors. Our trademarks and trade dress
                    may not be used in connection with any product or service without the prior written consent of [Your Company Name].
                </p>

                <h4 class="mt-4">5. User Content</h4>
                <p>
                    If the Service allows you to post, upload, or submit content, you retain ownership of that content.
                    By submitting content, you grant us a worldwide, non-exclusive, royalty-free license to use,
                    reproduce, and display that content solely for the purpose of operating the Service.
                    You represent that you have all rights necessary to grant this license.
                </p>

                <h4 class="mt-4">6. Privacy</h4>
                <p>
                    Your use of the Service is also governed by our <a href="{{ route('privacy') }}">Privacy Policy</a>,
                    which is incorporated into these Terms by reference.
                </p>

                <h4 class="mt-4">7. Third-Party Links</h4>
                <p>
                    The Service may contain links to third-party websites. We have no control over and assume no
                    responsibility for the content, privacy policies, or practices of any third-party sites.
                    We encourage you to review the terms and privacy policies of any third-party sites you visit.
                </p>

                <h4 class="mt-4">8. Disclaimer of Warranties</h4>
                <p>
                    The Service is provided on an <strong>"AS IS"</strong> and <strong>"AS AVAILABLE"</strong> basis
                    without warranties of any kind, either express or implied, including but not limited to implied
                    warranties of merchantability, fitness for a particular purpose, or non-infringement.
                    We do not warrant that the Service will be uninterrupted, error-free, or free of viruses or
                    other harmful components.
                </p>

                <h4 class="mt-4">9. Limitation of Liability</h4>
                <p>
                    To the fullest extent permitted by applicable law, [Your Company Name] and its officers,
                    directors, employees, and agents shall not be liable for any indirect, incidental, special,
                    consequential, or punitive damages — including loss of profits, data, or goodwill — arising
                    out of or related to your use of (or inability to use) the Service, even if we have been
                    advised of the possibility of such damages.
                </p>

                <h4 class="mt-4">10. Indemnification</h4>
                <p>
                    You agree to defend, indemnify, and hold harmless [Your Company Name] from and against any
                    claims, damages, obligations, losses, liabilities, costs, or debt, and expenses (including
                    attorney's fees) arising from your use of the Service or your violation of these Terms.
                </p>

                <h4 class="mt-4">11. Termination</h4>
                <p>
                    We may terminate or suspend your access to the Service immediately, without prior notice or
                    liability, for any reason, including breach of these Terms. Upon termination, your right to
                    use the Service will cease. Provisions that by their nature should survive termination shall
                    do so, including Sections 4, 8, 9, and 10.
                </p>

                <h4 class="mt-4">12. Changes to Terms</h4>
                <p>
                    We reserve the right to modify these Terms at any time. We will provide notice of material
                    changes by updating the "Last Updated" date. Your continued use of the Service after changes
                    become effective constitutes acceptance of the revised Terms.
                </p>

                <h4 class="mt-4">13. Governing Law &amp; Dispute Resolution</h4>
                <p>
                    These Terms shall be governed by the laws of [Your Jurisdiction], without regard to its
                    conflict-of-law provisions. Any dispute arising from these Terms shall be resolved exclusively
                    in the courts of [Your Jurisdiction], and you consent to personal jurisdiction in those courts.
                </p>

                <h4 class="mt-4">14. Severability</h4>
                <p>
                    If any provision of these Terms is found to be unenforceable, the remaining provisions will
                    continue in full force and effect.
                </p>

                <h4 class="mt-4">15. Contact Us</h4>
                <p>
                    Questions about these Terms should be sent to:<br>
                    <strong>Email:</strong> legal@example.com<br>
                    <strong>Address:</strong> [Your Company Name], [Street Address], [City, State/Province, ZIP], [Country]
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
