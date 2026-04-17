@extends('layouts.app')

@section('title', 'Database Setup Instructions - ' . config('app.name'))

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h1>Database Management Setup</h1>
            <p class="text-muted">HTTP-based database migration management</p>
        </div>
    </div>

    <div class="alert alert-warning">
        <strong>⚠️ Security Warning:</strong> These endpoints allow remote database operations. 
        Protect them with proper authentication and use secure tokens.
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">1. Why Use HTTP Database Routes?</h5>
        </div>
        <div class="card-body">
            <p>If your hosting provider doesn't allow SSH access, you can use HTTP routes to manage your database:</p>
            <ul>
                <li>Run migrations without SSH access</li>
                <li>Check migration status remotely</li>
                <li>Seed test data</li>
                <li>Rollback migrations if needed</li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">2. Setup Instructions</h5>
        </div>
        <div class="card-body">
            <h6>Step 1: Define Migration Token in .env</h6>
            <pre><code>MIGRATION_TOKEN=your-secure-random-token-here</code></pre>

            <h6>Step 2: Access Database Manager</h6>
            <p>Visit: <code>/database</code></p>

            <h6>Step 3: Use the Routes</h6>
            <p>Replace {token} with your actual migration token from .env</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">3. Available Routes</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Endpoint</th>
                        <th>Method</th>
                        <th>Purpose</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>/database/status/{token}</code></td>
                        <td>GET</td>
                        <td>Get migration status (which have run)</td>
                    </tr>
                    <tr>
                        <td><code>/database/migrate/{token}</code></td>
                        <td>GET</td>
                        <td>Run pending migrations</td>
                    </tr>
                    <tr>
                        <td><code>/database/rollback/{token}</code></td>
                        <td>GET</td>
                        <td>Rollback last migration batch</td>
                    </tr>
                    <tr>
                        <td><code>/database/refresh/{token}</code></td>
                        <td>GET</td>
                        <td>Reset all tables (dangerous!)</td>
                    </tr>
                    <tr>
                        <td><code>/database/seed/{token}</code></td>
                        <td>GET</td>
                        <td>Seed database with test data</td>
                    </tr>
                    <tr>
                        <td><code>/database/health/{token}</code></td>
                        <td>GET</td>
                        <td>Check database connection status</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">4. Security Best Practices</h5>
        </div>
        <div class="card-body">
            <ul>
                <li><strong>Use Strong Tokens:</strong> Generate random, long tokens (32+ characters)</li>
                <li><strong>Keep Secret:</strong> Never share your token publicly</li>
                <li><strong>Rotate Tokens:</strong> Change tokens regularly in production</li>
                <li><strong>Add Authentication:</strong> Require user login to access these routes</li>
                <li><strong>Rate Limit:</strong> Add rate limiting to prevent abuse</li>
                <li><strong>Log Access:</strong> Monitor and log all database operations</li>
                <li><strong>HTTPS Only:</strong> Always use HTTPS in production</li>
                <li><strong>IP Whitelist:</strong> Restrict access to specific IP addresses if possible</li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">5. Example Usage</h5>
        </div>
        <div class="card-body">
            <h6>Check Database Health:</h6>
            <pre><code>http://yourdomain.com/database/health/your-secure-token</code></pre>

            <h6>Run Migrations:</h6>
            <pre><code>http://yourdomain.com/database/migrate/your-secure-token</code></pre>

            <h6>Seed Database:</h6>
            <pre><code>http://yourdomain.com/database/seed/your-secure-token</code></pre>

            <p class="mt-3 alert alert-info">
                <strong>Note:</strong> Replace 'your-secure-token' with your actual MIGRATION_TOKEN from .env
            </p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">6. Response Format</h5>
        </div>
        <div class="card-body">
            <h6>Success Response:</h6>
            <pre><code>{
  "success": true,
  "message": "Migrations completed successfully",
  "output": "All pending migrations have been executed"
}</code></pre>

            <h6>Error Response:</h6>
            <pre><code>{
  "error": "Invalid token",
  "message": "Error details here"
}</code></pre>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">7. Protecting These Routes</h5>
        </div>
        <div class="card-body">
            <h6>Add Authentication (Recommended):</h6>
            <p>Edit <code>routes/web.php</code>:</p>
            <pre><code>Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/database', [DatabaseController::class, 'index'])->name('database.index');
    Route::get('/database/status/{token}', [DatabaseController::class, 'status'])->name('database.status');
    // ... other routes
});</code></pre>

            <h6>IP Whitelist:</h6>
            <p>Add middleware to restrict to specific IPs in production</p>

            <h6>Change Default Token:</h6>
            <p>Edit <code>app/Http/Controllers/DatabaseController.php</code> and change the default token</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">8. Production Deployment</h5>
        </div>
        <div class="card-body">
            <ol>
                <li>Generate a strong random token (use an online generator)</li>
                <li>Add token to .env: <code>MIGRATION_TOKEN=your-random-token</code></li>
                <li>Add authentication/authorization to the routes</li>
                <li>Test all endpoints with your token</li>
                <li>Disable in .env if not needed after setup: <code>ENABLE_DATABASE_ROUTES=false</code></li>
                <li>Monitor logs for any unauthorized attempts</li>
            </ol>
        </div>
    </div>

    <div class="alert alert-warning mt-4">
        <strong>⚠️ Important Reminders:</strong>
        <ul>
            <li>Keep your migration token secret</li>
            <li>Use HTTPS in production</li>
            <li>Add authentication/authorization</li>
            <li>Monitor and log all operations</li>
            <li>Backup database before running migrations</li>
            <li>Test migrations in development first</li>
        </ul>
    </div>
</div>
@endsection
