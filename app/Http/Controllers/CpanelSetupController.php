<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CpanelSetupController extends Controller
{
    /**
     * Show interactive cPanel & Web Installation dashboard
     */
    public function index()
    {
        $phpVersion = PHP_VERSION;
        $phpOk = version_compare($phpVersion, '8.2.0', '>=');

        // Check required extensions
        $requiredExtensions = [
            'pdo_mysql' => extension_loaded('pdo_mysql'),
            'openssl' => extension_loaded('openssl'),
            'mbstring' => extension_loaded('mbstring'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
            'ctype' => extension_loaded('ctype'),
            'json' => extension_loaded('json'),
            'curl' => extension_loaded('curl'),
            'fileinfo' => extension_loaded('fileinfo'),
        ];

        // Check directory permissions
        $permissions = [
            'storage/app' => is_writable(storage_path('app')),
            'storage/framework' => is_writable(storage_path('framework')),
            'storage/logs' => is_writable(storage_path('logs')),
            'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
        ];

        // Check DB connection
        $dbConnected = false;
        $dbError = null;
        $dbTablesCount = 0;
        try {
            DB::connection()->getPdo();
            $dbConnected = true;
            $dbTables = DB::select('SHOW TABLES');
            $dbTablesCount = count($dbTables);
        } catch (\Exception $e) {
            $dbError = $e->getMessage();
        }

        // Check storage symlink
        $storageLinked = File::exists(public_path('storage'));

        // Check .env presence
        $envExists = File::exists(base_path('.env'));
        $appKeySet = !empty(config('app.key'));

        return view('cpanel.setup', compact(
            'phpVersion',
            'phpOk',
            'requiredExtensions',
            'permissions',
            'dbConnected',
            'dbError',
            'dbTablesCount',
            'storageLinked',
            'envExists',
            'appKeySet'
        ));
    }

    /**
     * Run migrations
     */
    public function migrate(Request $request)
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Database Migration Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Migration Failed: ' . $e->getMessage());
        }
    }

    /**
     * Run database seeds
     */
    public function seed(Request $request)
    {
        try {
            Artisan::call('db:seed', ['--force' => true]);
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Database Seeder Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Seeding Failed: ' . $e->getMessage());
        }
    }

    /**
     * Run both Migrate and Seed in one click
     */
    public function migrateAndSeed(Request $request)
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = Artisan::output();

            Artisan::call('db:seed', ['--force' => true]);
            $seedOutput = Artisan::output();

            $fullOutput = "=== 1. MIGRATION ===\n" . $migrateOutput . "\n=== 2. SEEDING ===\n" . $seedOutput;

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $fullOutput]);
            }
            return back()->with('output', $fullOutput);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Migrate & Seed Failed: ' . $e->getMessage());
        }
    }

    /**
     * Create public/storage symbolic link
     */
    public function storageLink(Request $request)
    {
        try {
            Artisan::call('storage:link');
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Storage Link Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Storage Link Failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate application key
     */
    public function keyGenerate(Request $request)
    {
        try {
            Artisan::call('key:generate', ['--force' => true]);
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Key Generation Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Key Generation Failed: ' . $e->getMessage());
        }
    }

    /**
     * Clear application cache
     */
    public function clearCache(Request $request)
    {
        try {
            Artisan::call('optimize:clear');
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Cache Clear Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Clear Cache Failed: ' . $e->getMessage());
        }
    }

    /**
     * Optimize application for production
     */
    public function optimize(Request $request)
    {
        try {
            Artisan::call('optimize');
            $output = Artisan::output();

            if ($request->wantsJson()) {
                return response()->json(['status' => 'success', 'output' => $output]);
            }
            return back()->with('output', "=== Optimization Output ===\n" . $output);
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'output' => $e->getMessage()], 500);
            }
            return back()->with('error', 'Optimization Failed: ' . $e->getMessage());
        }
    }
}
