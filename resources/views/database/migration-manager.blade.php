@extends('layouts.app')

@section('title', 'Database Manager - ' . config('app.name'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="mb-0">Database Manager</h1>
        <p class="text-muted mb-0 small">No-SSH deployment console &mdash; all operations require your <code>MIGRATION_TOKEN</code></p>
    </div>
    <span id="dbStatusBadge" class="badge bg-secondary fs-6">DB: unknown</span>
</div>

{{-- ------------------------------------------------------------------ --}}
{{-- FIRST-DEPLOY GUIDE                                                   --}}
{{-- ------------------------------------------------------------------ --}}
<div class="alert alert-info d-flex gap-2 align-items-start mb-4" role="alert">
    <div>
        <strong>First deploy?</strong>
        Follow these steps in order:
        <ol class="mb-0 mt-1">
            <li><strong>Health Check</strong> &mdash; confirm the database server is reachable</li>
            <li><strong>Status</strong> &mdash; see which migrations exist (may error on a blank DB &mdash; that's normal)</li>
            <li><strong>Migrate</strong> &mdash; create all tables</li>
            <li><strong>Seed</strong> &mdash; create the default admin account</li>
            <li>Log in at <a href="{{ route('login') }}">/login</a> with the credentials from your <code>.env</code></li>
        </ol>
    </div>
</div>

{{-- ------------------------------------------------------------------ --}}
{{-- TOKEN INPUT                                                           --}}
{{-- ------------------------------------------------------------------ --}}
<div class="card shadow-sm mb-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">&#128274; Migration Token</h5>
    </div>
    <div class="card-body">
        <p class="mb-2 small text-muted">
            Enter the value of <code>MIGRATION_TOKEN</code> from your <code>.env</code> file.
            All action buttons below are disabled until you enter a token.
        </p>
        <div class="input-group" style="max-width:500px;">
            <input type="password" id="migrationTokenInput"
                   class="form-control font-monospace"
                   placeholder="Paste MIGRATION_TOKEN here"
                   autocomplete="off">
            <button class="btn btn-outline-secondary" type="button" id="toggleTokenVisibility">Show</button>
        </div>
    </div>
</div>

{{-- ------------------------------------------------------------------ --}}
{{-- RESULT PANEL                                                          --}}
{{-- ------------------------------------------------------------------ --}}
<div id="resultPanel" class="d-none mb-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" id="resultPanelHeader">
            <h6 class="mb-0" id="resultPanelTitle">Result</h6>
            <button class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('resultPanel').classList.add('d-none')">&#x2715;</button>
        </div>
        <div class="card-body p-0">
            <pre id="resultOutput" class="mb-0 p-3 small" style="white-space:pre-wrap;max-height:300px;overflow-y:auto;"></pre>
        </div>
    </div>
</div>

{{-- ------------------------------------------------------------------ --}}
{{-- OPERATIONS GRID                                                       --}}
{{-- ------------------------------------------------------------------ --}}
<div class="row g-3">

    {{-- Health Check --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">&#128293; Health Check</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Tests whether the application can reach the database server. Run this first on every deploy.</p>
                <p class="text-muted small mb-0">Artisan: <code>(no command — direct PDO ping)</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-secondary w-100 action-btn"
                            data-url="{{ route('database.health') }}"
                            data-label="Health Check"
                            data-confirm="">
                        Run Health Check
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">&#128202; Migration Status</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Shows every migration file and whether it has been run. On a completely blank database this will fail — that's normal; run <strong>Migrate</strong> first.</p>
                <p class="text-muted small mb-0">Artisan: <code>migrate:status</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-primary w-100 action-btn"
                            data-url="{{ route('database.status') }}"
                            data-label="Migration Status"
                            data-confirm="">
                        Check Status
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Migrate --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">&#9654; Migrate <span class="badge bg-light text-success ms-1 small">Safe</span></h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Runs only the <strong>pending</strong> migrations. Existing tables and data are never touched. Use this for every regular deployment.</p>
                <p class="text-muted small mb-0">Artisan: <code>migrate --force</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-success w-100 action-btn"
                            data-url="{{ route('database.migrate') }}"
                            data-label="Migrate"
                            data-confirm="Run all pending migrations?">
                        Run Migrate
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Seed --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">&#127807; Seed</h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p>Runs the database seeders. Creates the default admin account using <code>ADMIN_EMAIL</code> / <code>ADMIN_PASSWORD</code> from your <code>.env</code>. Safe to run after <em>Migrate</em>.</p>
                <p class="text-muted small mb-0">Artisan: <code>db:seed --force</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-info w-100 action-btn"
                            data-url="{{ route('database.seed') }}"
                            data-label="Seed"
                            data-confirm="Run database seeders?">
                        Run Seed
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Fresh --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">&#128165; Fresh <span class="badge bg-light text-danger ms-1 small">Destructive</span></h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p><strong>Drops every table</strong> in the database and re-runs all migrations from scratch. All existing data is <strong>permanently deleted</strong>. Use on new/empty databases or when you need a clean slate.</p>
                <p class="text-muted small mb-0">Artisan: <code>migrate:fresh --force</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-danger w-100 action-btn"
                            data-url="{{ route('database.fresh') }}"
                            data-label="Fresh"
                            data-confirm="WARNING: This drops ALL tables and re-creates them. ALL data will be permanently deleted. Are you sure?">
                        Run Fresh (Wipe &amp; Rebuild)
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Fresh + Seed --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100 border-danger">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">&#128165;&#127807; Fresh + Seed <span class="badge bg-light text-danger ms-1 small">Destructive</span></h5>
            </div>
            <div class="card-body d-flex flex-column">
                <p><strong>Wipes the database</strong>, re-runs all migrations, then immediately seeds it. Ideal for a clean first-deploy when you want tables <em>and</em> the default admin in one step.</p>
                <p class="text-muted small mb-0">Artisan: <code>migrate:fresh --seed --force</code></p>
                <div class="mt-auto pt-3">
                    <button class="btn btn-danger w-100 action-btn"
                            data-url="{{ route('database.fresh-seed') }}"
                            data-label="Fresh + Seed"
                            data-confirm="WARNING: This drops ALL tables, re-creates them, and seeds. ALL data will be permanently deleted. Are you sure?">
                        Run Fresh + Seed
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Rollback --}}
    <div class="col-12">
        <div class="card shadow-sm border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">&#8617; Rollback Last Batch</h5>
            </div>
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <p class="mb-0">Undoes the <strong>most recent batch</strong> of migrations. Data in the rolled-back tables will be lost. Run <em>Migrate</em> again to re-apply.</p>
                    <p class="text-muted small mb-0 mt-1">Artisan: <code>migrate:rollback --force</code></p>
                </div>
                <div class="flex-shrink-0">
                    <button class="btn btn-warning action-btn"
                            data-url="{{ route('database.rollback') }}"
                            data-label="Rollback"
                            data-confirm="Roll back the last migration batch? Data in rolled-back tables will be lost.">
                        Rollback Last Batch
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>{{-- /row --}}

<div class="mt-3 text-end">
    <a href="{{ route('database.instructions') }}" class="btn btn-outline-dark btn-sm">Setup Instructions</a>
</div>

@endsection

@section('js')
<script>
(function () {
    const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    const tokenInput = document.getElementById('migrationTokenInput');
    const buttons    = document.querySelectorAll('.action-btn');
    const statusBadge = document.getElementById('dbStatusBadge');

    // ------------------------------------------------------------------
    // Token visibility toggle
    // ------------------------------------------------------------------
    document.getElementById('toggleTokenVisibility').addEventListener('click', function () {
        const isPassword = tokenInput.type === 'password';
        tokenInput.type  = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Hide' : 'Show';
    });

    // ------------------------------------------------------------------
    // Enable/disable buttons based on token presence
    // ------------------------------------------------------------------
    function syncButtons() {
        const hasToken = tokenInput.value.trim().length > 0;
        buttons.forEach(btn => { btn.disabled = !hasToken; });
    }

    tokenInput.addEventListener('input', syncButtons);
    syncButtons(); // initial state

    // ------------------------------------------------------------------
    // Shared fetch helper
    // ------------------------------------------------------------------
    function runOperation(btn) {
        const url    = btn.dataset.url;
        const label  = btn.dataset.label;
        const msg    = btn.dataset.confirm;
        const token  = tokenInput.value.trim();

        if (msg && !confirm(msg)) return;

        btn.disabled     = true;
        btn.dataset.orig = btn.textContent;
        btn.textContent  = 'Running\u2026';

        const body = new URLSearchParams({
            _token:           csrfToken,
            migration_token:  token,
        });

        fetch(url, {
            method:  'POST',
            headers: {
                'Accept':       'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: body.toString(),
        })
        .then(r => r.json())
        .then(data => showResult(label, data))
        .catch(err  => showResult(label, { error: 'Request failed: ' + err.message }))
        .finally(()  => {
            btn.disabled    = false;
            btn.textContent = btn.dataset.orig || label;
            syncButtons();

            // refresh status badge after any operation
            if (label !== 'Health Check') autoHealth();
        });
    }

    buttons.forEach(btn => btn.addEventListener('click', function () { runOperation(this); }));

    // ------------------------------------------------------------------
    // Result panel
    // ------------------------------------------------------------------
    function showResult(label, data) {
        const panel  = document.getElementById('resultPanel');
        const title  = document.getElementById('resultPanelTitle');
        const header = document.getElementById('resultPanelHeader');
        const out    = document.getElementById('resultOutput');

        title.textContent = label + ' — Result';

        const isOk = data.success === true;
        header.className = 'card-header d-flex justify-content-between align-items-center '
            + (isOk ? 'bg-success text-white' : 'bg-danger text-white');

        let text = '';
        if (data.message) text += data.message + '\n\n';
        if (data.warning) text += '⚠ ' + data.warning + '\n\n';
        if (data.error)   text += '✖ Error: ' + data.error + '\n';
        if (data.detail)  text += 'Detail: ' + data.detail + '\n';
        if (data.output)  text += data.output;
        if (!text.trim()) text  = JSON.stringify(data, null, 2);

        out.textContent = text.trim();
        panel.classList.remove('d-none');
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        // update status badge for health results
        if (data.status === 'connected')    setBadge('connected');
        if (data.status === 'disconnected') setBadge('disconnected');
    }

    // ------------------------------------------------------------------
    // Status badge
    // ------------------------------------------------------------------
    function setBadge(state) {
        if (state === 'connected') {
            statusBadge.className    = 'badge bg-success fs-6';
            statusBadge.textContent  = 'DB: connected';
        } else {
            statusBadge.className    = 'badge bg-danger fs-6';
            statusBadge.textContent  = 'DB: disconnected';
        }
    }

    // silent background health ping
    function autoHealth() {
        const token = tokenInput.value.trim();
        if (!token) return;

        fetch('{{ route("database.health") }}', {
            method:  'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded' },
            body:    new URLSearchParams({ _token: csrfToken, migration_token: token }).toString(),
        })
        .then(r => r.json())
        .then(d => { if (d.status) setBadge(d.status); })
        .catch(() => {});
    }

    tokenInput.addEventListener('change', autoHealth);
})();
</script>
@endsection
