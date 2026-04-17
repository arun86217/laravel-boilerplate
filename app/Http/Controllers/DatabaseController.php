<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * DatabaseController — HTTP-based database management for environments without SSH/console.
 *
 * ALL operations require MIGRATION_TOKEN from .env in the POST body.
 * No auth middleware — the token IS the protection (auth can't work before migrations run).
 *
 * Deployment flow on a fresh server:
 *   1. Visit /database
 *   2. Enter your MIGRATION_TOKEN
 *   3. Click "Health Check" — confirm DB is reachable
 *   4. Click "Migrate" — creates all tables
 *   5. Click "Seed" — creates the default admin account
 *   6. Log in at /login and manage the app normally
 */
class DatabaseController extends Controller
{
    // -----------------------------------------------------------------------
    // UI
    // -----------------------------------------------------------------------

    public function index(): View
    {
        return view('database.migration-manager');
    }

    public function instructions(): View
    {
        return view('database.setup-instructions');
    }

    // -----------------------------------------------------------------------
    // Read-only (token required)
    // -----------------------------------------------------------------------

    public function health(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            DB::connection()->getPdo();
            $tables = DB::select(
                'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'
            );

            return response()->json([
                'success'      => true,
                'status'       => 'connected',
                'tables_count' => count($tables),
                'timestamp'    => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status'  => 'disconnected',
                'error'   => 'Database connection failed. Check DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env',
            ], 500);
        }
    }

    public function status(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:status');

            return response()->json([
                'success' => true,
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error'   => 'Could not retrieve migration status. The migrations table may not exist yet — run Migrate first.',
            ], 500);
        }
    }

    // -----------------------------------------------------------------------
    // Mutating operations (token required)
    // -----------------------------------------------------------------------

    /** Run all pending migrations (safe, additive — never loses data). */
    public function migrate(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Migrations completed successfully.',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'  => 'Migration failed.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    /** Drop ALL tables and re-run every migration from scratch. All data lost. */
    public function fresh(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:fresh', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database wiped and re-created from scratch.',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'  => 'Fresh migration failed.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    /** Drop ALL tables, re-run every migration, then run seeders. */
    public function freshSeed(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database re-created and seeded. Default admin account is ready.',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'  => 'Fresh + seed failed.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    /** Rollback the last migration batch. */
    public function rollback(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:rollback', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Last migration batch rolled back.',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'  => 'Rollback failed.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    /** Run the database seeders (admin account, default data). */
    public function seed(Request $request): JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('db:seed', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database seeded. Default admin account created.',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error'  => 'Seeding failed.',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    // -----------------------------------------------------------------------
    // Token verification
    // -----------------------------------------------------------------------

    /**
     * Timing-safe comparison against MIGRATION_TOKEN from config.
     * Returns false if the env var is not set — disabling all operations.
     */
    private function verifyToken(Request $request): bool
    {
        $validToken = config('database.migration_token');

        if (empty($validToken)) {
            return false;
        }

        $provided = (string) $request->input('migration_token', '');

        return strlen($provided) > 0 && hash_equals($validToken, $provided);
    }
}
