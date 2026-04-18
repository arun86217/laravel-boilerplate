@extends('layouts.app')

@section('title', 'Legal Disclaimer - ' . config('app.name'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10" style="max-width:900px;">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="mb-0">Legal Disclaimer</h2>
            </div>
            <div class="card-body">
                <p><strong>Last Updated:</strong> {{ date('F j, Y') }}</p>

                <h4>1. Disclaimer of Warranties</h4>
                <p>{{ config('app.name') }} and its services are provided on an "AS IS" and "AS AVAILABLE" basis. We make no representations or warranties of any kind, express or implied, regarding the operation of this website or the information, content, or materials included on this website.</p>

                <p>To the fullest extent permissible by applicable law, {{ config('app.name') }} disclaims all warranties, express or implied, including but not limited to, implied warranties of merchantability and fitness for a particular purpose.</p>

                <h4>2. Limitation of Liability</h4>
                <p>{{ config('app.name') }} shall not be liable for any damages of any kind arising from the use of this website, including but not limited to direct, indirect, incidental, punitive, and consequential damages.</p>

                <h4>3. Accuracy of Information</h4>
                <p>While we strive to provide accurate and up-to-date information, {{ config('app.name') }} makes no guarantees about the accuracy, completeness, or timeliness of any information on this website. The information provided is subject to change without notice.</p>

                <h4>4. Third-Party Links</h4>
                <p>This website may contain links to third-party websites. {{ config('app.name') }} is not responsible for:</p>
                <ul>
                    <li>The content of external websites</li>
                    <li>The accuracy of information on external sites</li>
                    <li>The practices of third parties</li>
                    <li>Any damages resulting from visiting external websites</li>
                </ul>

                <p>Please review the terms and privacy policies of third-party websites before using them.</p>

                <h4>5. User Responsibility</h4>
                <p>You are responsible for:</p>
                <ul>
                    <li>Maintaining the confidentiality of your account credentials</li>
                    <li>All activities that occur under your account</li>
                    <li>Ensuring your use complies with applicable laws</li>
                    <li>Not engaging in illegal or harmful activities</li>
                </ul>

                <h4>6. Limitation of Liability</h4>
                <p>IN NO EVENT SHALL {{ config('app.name') }} OR ITS SUPPLIERS BE LIABLE FOR ANY DIRECT, INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES ARISING OUT OF OR RELATED TO:</p>
                <ul>
                    <li>The use or inability to use the website</li>
                    <li>Any unauthorized access to or alteration of your data</li>
                    <li>Any third-party conduct</li>
                    <li>Any other matter relating to the website</li>
                </ul>

                <h4>7. Indemnification</h4>
                <p>You agree to indemnify, defend, and hold harmless {{ config('app.name') }} and its officers, directors, employees, and agents from any claims, damages, or costs arising from:</p>
                <ul>
                    <li>Your use of the website</li>
                    <li>Your violation of these terms</li>
                    <li>Your violation of any applicable law</li>
                    <li>Your infringement of any third-party rights</li>
                </ul>

                <h4>8. Governing Law</h4>
                <p>This disclaimer is governed by and construed in accordance with the laws of the jurisdiction in which {{ config('app.name') }} is located, and you irrevocably submit to the exclusive jurisdiction of the courts in that location.</p>

                <h4>9. Severability</h4>
                <p>If any provision of this disclaimer is held to be invalid or unenforceable, the remaining provisions shall remain in full force and effect.</p>

                <h4>10. Entire Agreement</h4>
                <p>This disclaimer, together with the Privacy Policy and Terms of Service, constitutes the entire agreement between you and {{ config('app.name') }} regarding your use of the website.</p>

                <h4>11. Modifications</h4>
                <p>{{ config('app.name') }} reserves the right to modify this disclaimer at any time. Changes are effective immediately upon posting. Your continued use of the website constitutes your acceptance of the modified disclaimer.</p>

                <h4>12. Contact</h4>
                <p>If you have questions about this legal disclaimer, please contact us at support@example.com</p>

                <div class="alert alert-warning mt-4">
                    <strong>Important:</strong> This is a general legal disclaimer. For specific legal advice, please consult with a qualified attorney.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
