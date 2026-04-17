@extends('layouts.app')

@section('title', 'Database Manager - ' . config('app.name'))

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1>Database Manager</h1>
        <p class="text-muted">Manage database migrations and operations</p>
    </div>
</div>

<div class="alert alert-warning">
    <strong>Security notice:</strong> Destructive operations require your <code>MIGRATION_TOKEN</code> from <code>.env</code>.
    Enter it below before using any action buttons. This page is only accessible to authenticated users.
</div>

{{-- Token input (shared across all forms via JS) --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Migration Token</h5>
    </div>
    <div class="card-body">
        <label for="migrationTokenInput" class="form-label">Enter the <code>MIGRATION_TOKEN</code> value from your <code>.env</code> file</label>
        <input type="password" id="migrationTokenInput" class="form-control"
               placeholder="Paste your MIGRATION_TOKEN here" autocomplete="off">
        <div class="form-text">Required for migrate, rollback, refresh, and seed operations.</div>
    </div>
</div>

{{-- Result area --}}
<div id="resultArea" class="d-none mb-4">
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h6 class="mb-0">Operation Result</h6>
        </div>
        <div class="card-body">
            <pre id="resultOutput" class="mb-0 small" style="white-space:pre-wrap;"></pre>
        </div>
    </div>
</div>

<div class="row">
    {{-- Status --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Migration Status</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>View which migrations have been run and which are pending.</p>
                <div class="mt-auto">
                    <button class="btn btn-primary w-100 db-action-btn"
                            data-url="{{ route('database.status') }}"
                            data-method="GET"
                            data-confirm="">
                        Check Status
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Health --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Health Check</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Verify the database connection is healthy.</p>
                <div class="mt-auto">
                    <button class="btn btn-secondary w-100 db-action-btn"
                            data-url="{{ route('database.health') }}"
                            data-method="GET"
                            data-confirm="">
                        Check Health
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Migrate --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Run Migrations</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Execute all pending migrations to create or update database tables.</p>
                <div class="mt-auto">
                    <button class="btn btn-success w-100 db-action-btn"
                            data-url="{{ route('database.migrate') }}"
                            data-method="POST"
                            data-confirm="Run all pending migrations?">
                        Run Migrations
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Rollback --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">Rollback</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Rollback the last batch of migrations.</p>
                <div class="mt-auto">
                    <button class="btn btn-warning w-100 db-action-btn"
                            data-url="{{ route('database.rollback') }}"
                            data-method="POST"
                            data-confirm="Roll back the last migration batch?">
                        Rollback
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Seed --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Seed Database</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Populate the database with test/seed data.</p>
                <div class="mt-auto">
                    <button class="btn btn-info w-100 db-action-btn"
                            data-url="{{ route('database.seed') }}"
                            data-method="POST"
                            data-confirm="Seed the database with test data?">
                        Seed Database
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Refresh --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Refresh — DESTRUCTIVE</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p><strong>Drops all tables</strong> and re-runs every migration. <strong>All data will be permanently lost.</strong></p>
                <div class="mt-auto">
                    <button class="btn btn-danger w-100 db-action-btn"
                            data-url="{{ route('database.refresh') }}"
                            data-method="POST"
                            data-confirm="WARNING: This will DROP ALL TABLES and re-run migrations. All data will be lost. Type CONFIRM to proceed.">
                        Refresh Database
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-2">
    <a href="{{ route('database.instructions') }}" class="btn btn-outline-dark btn-sm">View Setup Instructions</a>
</div>
@endsection

@section('js')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    document.querySelectorAll('.db-action-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url    = btn.dataset.url;
            const method = btn.dataset.method;
            const msg    = btn.dataset.confirm;

            if (msg && !confirm(msg)) return;

            const token = document.getElementById('migrationTokenInput').value.trim();

            if (method === 'POST' && !token) {
                showResult({ error: 'Please enter your MIGRATION_TOKEN before running this operation.' });
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Running…';

            const opts = { method, headers: { 'Accept': 'application/json' } };

            if (method === 'POST') {
                const body = new URLSearchParams();
                body.append('_token', csrfToken);
                body.append('migration_token', token);
                opts.body = body;
                opts.headers['Content-Type'] = 'application/x-www-form-urlencoded';
            }

            fetch(url, opts)
                .then(function (r) { return r.json(); })
                .then(showResult)
                .catch(function (err) { showResult({ error: 'Request failed: ' + err.message }); })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = btn.dataset.label || btn.textContent.replace('Running…', btn.getAttribute('data-original-label') || 'Done');
                    location.reload();
                });
        });

        // Store original label
        btn.setAttribute('data-original-label', btn.textContent.trim());
    });

    function showResult(data) {
        const area = document.getElementById('resultArea');
        const out  = document.getElementById('resultOutput');
        area.classList.remove('d-none');
        out.textContent = JSON.stringify(data, null, 2);
        area.scrollIntoView({ behavior: 'smooth' });
    }
})();
</script>
@endsection
