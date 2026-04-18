@extends('layouts.app')

@section('title', 'Cookie Policy - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10" style="max-width:900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="mb-0">Cookie Policy</h2>
            </div>
            <div class="card-body">
                <p><strong>Last Updated:</strong> {{ date('F j, Y') }}</p>

                <h4>1. What Are Cookies?</h4>
                <p>Cookies are small text files stored on your device (computer, tablet, or mobile phone) when you visit our website. They help us provide you with a better experience by remembering your preferences and interactions.</p>

                <h4>2. Types of Cookies We Use</h4>

                <h5>Essential Cookies</h5>
                <p>These cookies are necessary for the website to function properly. They include:</p>
                <ul>
                    <li><strong>Session Cookies:</strong> Maintain your login session</li>
                    <li><strong>CSRF Token:</strong> Protects against cross-site attacks</li>
                    <li><strong>Preference Cookies:</strong> Remember your settings</li>
                </ul>

                <h5>Analytics Cookies</h5>
                <p>These help us understand how visitors use our website:</p>
                <ul>
                    <li>Page view tracking</li>
                    <li>User interaction monitoring</li>
                    <li>Performance metrics</li>
                </ul>

                <h5>Functional Cookies</h5>
                <p>These enhance your experience:</p>
                <ul>
                    <li>Remember login information</li>
                    <li>Maintain your preferences</li>
                    <li>Track your activity</li>
                </ul>

                <h4>3. How We Use Cookies</h4>
                <ul>
                    <li><strong>Authentication:</strong> Keep you logged in securely</li>
                    <li><strong>Security:</strong> Protect against unauthorized access</li>
                    <li><strong>Preferences:</strong> Remember your settings and choices</li>
                    <li><strong>Analytics:</strong> Improve our services based on user behavior</li>
                    <li><strong>Performance:</strong> Optimize website speed and functionality</li>
                </ul>

                <h4>4. Cookie Control</h4>
                <p>You can control cookies through your browser settings:</p>
                <ul>
                    <li><strong>Accept All:</strong> Allow all cookies</li>
                    <li><strong>Block All:</strong> Refuse all cookies (may affect functionality)</li>
                    <li><strong>Selective:</strong> Choose which types to accept</li>
                </ul>

                <p class="alert alert-warning">
                    <strong>Note:</strong> Blocking essential cookies may prevent the website from functioning properly, including login functionality.
                </p>

                <h4>5. Third-Party Cookies</h4>
                <p>We may use third-party services that place cookies on your device for:</p>
                <ul>
                    <li>Analytics and tracking</li>
                    <li>Performance monitoring</li>
                    <li>Security services</li>
                </ul>

                <h4>6. Cookie Duration</h4>
                <ul>
                    <li><strong>Session Cookies:</strong> Deleted when you close your browser</li>
                    <li><strong>Persistent Cookies:</strong> Remain for a specified period or until deleted</li>
                    <li><strong>Default Duration:</strong> 120 minutes (2 hours)</li>
                </ul>

                <h4>7. Your Rights</h4>
                <p>You have the right to:</p>
                <ul>
                    <li>Know what cookies we use</li>
                    <li>Refuse or delete cookies</li>
                    <li>Request information about stored cookies</li>
                    <li>Change your cookie preferences at any time</li>
                </ul>

                <h4>8. Changes to This Policy</h4>
                <p>We may update this Cookie Policy from time to time. Changes will be effective immediately upon posting. We encourage you to review this policy regularly for any updates.</p>

                <h4>9. Contact Us</h4>
                <p>If you have questions about our cookie practices, please contact us at support@example.com</p>

                <h4>10. Browser Cookie Settings</h4>
                <p><strong>Popular Browsers:</strong></p>
                <ul>
                    <li><a href="https://support.google.com/chrome/answer/95647" target="_blank">Google Chrome</a></li>
                    <li><a href="https://support.mozilla.org/en-US/kb/cookies-information-websites-store-on-your-computer" target="_blank">Mozilla Firefox</a></li>
                    <li><a href="https://support.apple.com/en-us/HT201265" target="_blank">Safari</a></li>
                    <li><a href="https://support.microsoft.com/en-us/help/17442/windows-internet-explorer-delete-manage-cookies" target="_blank">Internet Explorer / Edge</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
