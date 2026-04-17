<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * DatabaseController - HTTP-based database management for environments without SSH.
 *
 * All routes are protected by 'auth' middleware.
 * Destructive operations additionally require a MIGRATION_TOKEN in the POST body.
 */
class DatabaseController extends Controller
{
    public function index(): View
    {
        return view('database.migration-manager');
    }

    public function status(): \Illuminate\Http\JsonResponse
    {
        try {
            Artisan::call('migrate:status');

            return response()->json([
                'success' => true,
                'message' => 'Migration status retrieved',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to get migration status'], 500);
        }
    }

    public function migrate(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Migrations completed successfully',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Migration failed'], 500);
        }
    }

    public function rollback(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:rollback', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Last migration batch rolled back',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Rollback failed'], 500);
        }
    }

    public function refresh(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('migrate:refresh', ['--force' => true]);

            return response()->json([
                'success'  => true,
                'message'  => 'Database refreshed successfully',
                'warning'  => 'All data has been cleared and migrations re-run',
                'output'   => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Refresh failed'], 500);
        }
    }

    public function seed(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$this->verifyToken($request)) {
            return response()->json(['error' => 'Invalid or missing migration token'], 403);
        }

        try {
            Artisan::call('db:seed', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database seeded successfully',
                'output'  => Artisan::output(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Seeding failed'], 500);
        }
    }

    public function health(): \Illuminate\Http\JsonResponse
    {
        try {
            DB::connection()->getPdo();
            $tableCount = count(DB::select(
                'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()'
            ));

            return response()->json([
                'success'      => true,
                'status'       => 'healthy',
                'tables_count' => $tableCount,
                'timestamp'    => now()->toIso8601String(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Database connection failed'], 500);
        }
    }

    public function instructions(): View
    {
        return view('database.setup-instructions');
    }

    /**
     * Verify the MIGRATION_TOKEN from the POST body using a timing-safe comparison.
     * Returns false immediately if no token is configured in the environment.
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
