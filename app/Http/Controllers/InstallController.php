<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Dotenv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use PDO;
use Throwable;

/**
 * Public, one-time installer for shared hosting.
 *
 * Runs with NO .env / APP_KEY present and stays completely off Laravel's
 * session, cache and database machinery until the user submits real DB
 * credentials — on a fresh upload none of those can work yet.
 */
class InstallController extends Controller
{
    private const MIN_PASSWORD = 10;

    /** Default dashboard password — change it right after the first login. */
    private const DEFAULT_ADMIN_PASSWORD = 'Password@99@';

    public function index(Request $request)
    {
        if ($this->tooManyHits('get', 30)) {
            return response('Too Many Attempts', 429);
        }

        if ($this->alreadyInstalled()) {
            if ($this->inRecoveryMode()) {
                return response()->view('install.reset', [
                    'token' => $this->token(),
                    'errors' => new MessageBag(),
                    'form' => ['email' => ''],
                    'success' => false,
                ]);
            }

            abort(404);
        }

        $checks = $this->requirementReport();

        return response()->view('install.index', [
            'token' => $this->token(),
            'checks' => $checks,
            'allPassed' => ! in_array(false, array_column($checks, 'ok'), true),
            'errors' => new MessageBag(),
            'form' => [
                'app_name' => 'FundCMS',
                'app_url' => $request->root(),
                'db_host' => 'localhost',
                'db_port' => '3306',
                'db_database' => '',
                'db_username' => '',
                'db_password' => '',
                'admin_name' => 'Admin',
                'admin_email' => '',
                'admin_password' => '',
                'admin_password_confirmation' => '',
            ],
            'phpVersion' => PHP_VERSION,
        ]);
    }

    public function store(Request $request)
    {
        if ($this->tooManyHits('post', 10)) {
            return response('Too Many Attempts', 429);
        }

        if ($this->alreadyInstalled()) {
            if ($this->inRecoveryMode() && $request->input('mode') === 'reset-admin') {
                return $this->handlePasswordReset($request);
            }

            abort(404);
        }

        // One-shot token check (there is no session/CSRF on this route).
        $expected = (string) @file_get_contents(storage_path('install-token'));
        if ($expected === '' || ! hash_equals($expected, (string) $request->input('install_token'))) {
            abort(419, 'Invalid or expired installer token. Reload the page.');
        }

        // The admin password is fixed by default (DEFAULT_ADMIN_PASSWORD); a
        // submitted value is used when present. Never leave this empty — an
        // empty string here once produced a hash no login could ever match.
        $adminPassword = (string) $request->input('admin_password');
        if ($adminPassword === '') {
            $adminPassword = self::DEFAULT_ADMIN_PASSWORD;
        }

        $form = [
            'app_name' => (string) $request->input('app_name'),
            'app_url' => (string) $request->input('app_url'),
            'db_host' => (string) $request->input('db_host'),
            'db_port' => (string) $request->input('db_port'),
            'db_database' => (string) $request->input('db_database'),
            'db_username' => (string) $request->input('db_username'),
            'db_password' => (string) $request->input('db_password'),
            'admin_name' => (string) $request->input('admin_name'),
            'admin_email' => (string) $request->input('admin_email'),
            'admin_password' => $adminPassword,
            'admin_password_confirmation' => (string) $request->input('admin_password_confirmation') ?: $adminPassword,
        ];

        $validator = Validator::make($form, [
            'app_name' => 'required|string|max:100',
            'app_url' => 'required|url|max:200',
            'db_host' => 'required|string|max:100',
            'db_port' => 'required|numeric|between:1,65535',
            'db_database' => 'required|string|max:64',
            'db_username' => 'required|string|max:64',
            'db_password' => 'nullable|string|max:200',
            'admin_name' => 'required|string|max:100',
            'admin_email' => 'required|email|max:190',
            'admin_password' => 'required|string|min:'.self::MIN_PASSWORD.'|confirmed',
        ], [
            'admin_password.confirmed' => 'The password confirmation does not match.',
            'admin_password.min' => 'The password must be at least '.self::MIN_PASSWORD.' characters.',
        ]);

        if ($validator->fails()) {
            return $this->renderForm($request, $form, $validator->errors());
        }

        $appKey = 'base64:'.base64_encode(random_bytes(32));

        $envValues = [
            'APP_NAME' => $form['app_name'],
            'APP_ENV' => 'production',
            'APP_KEY' => $appKey,
            'APP_DEBUG' => 'false',
            'APP_URL' => rtrim($form['app_url'], '/'),
            'APP_LOCALE' => 'en',
            'APP_FALLBACK_LOCALE' => 'en',
            'APP_FAKER_LOCALE' => 'en_US',
            'APP_MAINTENANCE_DRIVER' => 'file',
            'BCRYPT_ROUNDS' => '12',
            'LOG_CHANNEL' => 'stack',
            'LOG_STACK' => 'single',
            'LOG_LEVEL' => 'error',
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $form['db_host'],
            'DB_PORT' => $form['db_port'],
            'DB_DATABASE' => $form['db_database'],
            'DB_USERNAME' => $form['db_username'],
            'DB_PASSWORD' => $form['db_password'],
            'SESSION_DRIVER' => 'file',
            'SESSION_LIFETIME' => '120',
            'SESSION_ENCRYPT' => 'true',
            'SESSION_PATH' => '/',
            'SESSION_DOMAIN' => 'null',
            'SESSION_SECURE_COOKIE' => 'true',
            'BROADCAST_CONNECTION' => 'log',
            'FILESYSTEM_DISK' => 'public',
            'QUEUE_CONNECTION' => 'sync',
            'CACHE_STORE' => 'file',
            'MAIL_MAILER' => 'log',
            'MAIL_FROM_ADDRESS' => 'hello@example.com',
            'MAIL_FROM_NAME' => $form['app_name'],
            'SLACK_WEBHOOK_URL' => '',
            'TURNSTILE_SITE_KEY' => '',
            'TURNSTILE_SECRET_KEY' => '',
            'SEED_ADMIN_NAME' => $form['admin_name'],
            'SEED_ADMIN_EMAIL' => $form['admin_email'],
        ];

        // ---- 1. Test the database connection (in-process config only) ----
        config([
            'database.connections.install_test' => [
                'driver' => 'mysql',
                'host' => $form['db_host'],
                'port' => $form['db_port'],
                'database' => $form['db_database'],
                'username' => $form['db_username'],
                'password' => $form['db_password'],
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
            ],
        ]);

        try {
            $pdo = DB::connection('install_test')->getPdo();
            $version = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
        } catch (Throwable $e) {
            return $this->renderForm($request, $form, new MessageBag([
                'db_database' => ['Could not connect to the database: '.$e->getMessage()],
            ]));
        }

        // ---- 2. Migrate + seed (still with in-process config) ----
        config([
            'database.default' => 'install_test',
            'app.key' => $appKey, // the generated key, in-process only
        ]);

        // Seeders read SEED_ADMIN_* from the environment — pass the admin
        // account from the form (the password is NOT persisted to .env).
        foreach ([
            'SEED_ADMIN_NAME' => $form['admin_name'],
            'SEED_ADMIN_EMAIL' => $form['admin_email'],
            'SEED_ADMIN_PASSWORD' => $form['admin_password'],
        ] as $key => $value) {
            $_ENV[$key] = $_SERVER[$key] = $value;
            putenv($key.'='.$value);
        }

        try {
            $exit = Artisan::call('migrate', ['--force' => true]);
            if ($exit !== 0) {
                return $this->renderForm($request, $form, new MessageBag([
                    'db_database' => ['Database migration failed: '.trim(Artisan::output())],
                ]));
            }

            $exit = Artisan::call('db:seed', ['--force' => true]);
            if ($exit !== 0) {
                return $this->renderForm($request, $form, new MessageBag([
                    'db_database' => ['Seeding failed: '.trim(Artisan::output())],
                ]));
            }

            // Make certain the dashboard admin matches the form credentials
            // (the hashed cast handles hashing), and remove the seeder's
            // fallback account so no default-credential login survives.
            $admin = User::query()->firstOrNew(['email' => $form['admin_email']]);
            $admin->name = $form['admin_name'];
            $admin->password = $form['admin_password'];
            $admin->email_verified_at = now();
            $admin->save();

            // Self-check: prove the stored hash really matches the form
            // password before declaring success.
            if (! Hash::check($form['admin_password'], (string) $admin->password)) {
                return $this->renderForm($request, $form, new MessageBag([
                    'db_database' => ['The admin password could not be stored reliably. Please submit again.'],
                ]));
            }

            if ($form['admin_email'] !== 'admin@example.com') {
                User::query()->where('email', 'admin@example.com')->delete();
            }
        } catch (Throwable $e) {
            return $this->renderForm($request, $form, new MessageBag([
                'db_database' => ['Database setup failed: '.$e->getMessage().' (the database itself was reachable — server version '.$version.')'],
            ]));
        }

        // ---- 3. Only now write .env and the installed lock ----
        // Every value is single-quoted: dotenv treats single-quoted values as
        // literal, so '#', '$', spaces and '=' in passwords survive intact.
        $env = "# Generated by the FundCMS installer.\n";
        foreach ($envValues as $key => $value) {
            $env .= $key."='".$this->envSafe((string) $value)."'\n";
        }

        // Never write a file dotenv itself cannot read — a broken .env takes
        // the whole site down before Laravel's error handling can start.
        try {
            Dotenv::parse($env);
        } catch (Throwable $e) {
            return $this->renderForm($request, $form, new MessageBag([
                'db_database' => ['The generated .env failed validation: '.$e->getMessage()],
            ]));
        }

        if (@file_put_contents(base_path('.env'), $env) === false) {
            return $this->renderForm($request, $form, new MessageBag([
                'db_database' => ['Could not write the .env file. Make sure laravel-app/ is writable, then submit again.'],
            ]));
        }
        @file_put_contents(storage_path('installed.lock'), now()->toIso8601String());
        @unlink(storage_path('install-token'));

        // Seed public/sitemap.xml for the installed site — URLs come from
        // APP_URL, never the host this install happened to run under. A
        // failure must never block the install; the dashboard's
        // "Update sitemap" button can always retry.
        try {
            Artisan::call('sitemap:generate');
        } catch (\Throwable) {
        }

        return response()->view('install.done', [
            'appUrl' => rtrim($form['app_url'], '/'),
            'adminEmail' => $form['admin_email'],
            'adminPassword' => $form['admin_password'],
        ]);
    }

    /**
     * Recovery mode: when the file storage/reset-admin exists (created via
     * File Manager), /install shows a password reset form instead of 404.
     * Self-expiring: the flag is ignored after 24 hours and removed after a
     * successful reset — no email or artisan access needed.
     */
    private function inRecoveryMode(): bool
    {
        $path = storage_path('reset-admin');

        return is_file($path) && (time() - (int) filemtime($path)) < 86400;
    }

    private function handlePasswordReset(Request $request)
    {
        if ($this->tooManyHits('reset', 5)) {
            return response('Too Many Attempts', 429);
        }

        $expected = (string) @file_get_contents(storage_path('install-token'));
        if ($expected === '' || ! hash_equals($expected, (string) $request->input('install_token'))) {
            abort(419, 'Invalid or expired token. Reload the page.');
        }

        $email = (string) $request->input('email');

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:190',
            'password' => 'required|string|min:'.self::MIN_PASSWORD.'|confirmed',
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least '.self::MIN_PASSWORD.' characters.',
        ]);

        if ($validator->fails()) {
            return $this->renderReset($email, $validator->errors(), false);
        }

        $user = User::query()->where('email', $email)->first();
        if ($user === null) {
            return $this->renderReset($email, new MessageBag(['email' => ['No dashboard account exists with that email.']]), false);
        }

        $user->password = (string) $request->input('password');
        $user->save();

        if (! Hash::check((string) $request->input('password'), (string) $user->password)) {
            return $this->renderReset($email, new MessageBag(['password' => ['The password could not be stored reliably. Please try again.']]), false);
        }

        @unlink(storage_path('reset-admin'));
        @unlink(storage_path('install-token'));

        return $this->renderReset($email, new MessageBag(), true);
    }

    private function renderReset(string $email, MessageBag $errors, bool $success)
    {
        return response()->view('install.reset', [
            'token' => $success ? '' : $this->token(),
            'errors' => $errors,
            'form' => ['email' => $email],
            'success' => $success,
        ]);
    }

    /** Re-render the form with errors and the submitted values (no session). */
    private function renderForm(Request $request, array $form, MessageBag $errors)
    {
        $checks = $this->requirementReport();

        return response()->view('install.index', [
            'token' => $this->token(),
            'checks' => $checks,
            'allPassed' => ! in_array(false, array_column($checks, 'ok'), true),
            'errors' => $errors,
            'form' => $form,
            'phpVersion' => PHP_VERSION,
        ]);
    }

    private function requirementReport(): array
    {
        $hasPdo = extension_loaded('pdo_mysql');

        return [
            ['label' => 'PHP >= 8.4', 'detail' => 'Found '.PHP_VERSION, 'ok' => PHP_VERSION_ID >= 80400],
            ['label' => 'PDO MySQL extension', 'detail' => $hasPdo ? 'Loaded' : 'Enable pdo_mysql under cPanel → Select PHP Version → Extensions', 'ok' => $hasPdo],
            ['label' => 'Storage directory writable', 'detail' => 'laravel-app/storage', 'ok' => is_writable(storage_path())],
            ['label' => 'View cache writable', 'detail' => 'laravel-app/storage/framework/views', 'ok' => is_writable(storage_path('framework/views'))],
            ['label' => 'Bootstrap cache writable', 'detail' => 'laravel-app/bootstrap/cache', 'ok' => is_writable(base_path('bootstrap/cache'))],
            ['label' => 'Front-end build present', 'detail' => 'public/build', 'ok' => is_dir(public_path('build')) && is_file(public_path('build/manifest.json'))],
        ];
    }

    /**
     * One-shot install token kept in a file (there is no session available
     * before the application is configured).
     */
    private function token(): string
    {
        $path = storage_path('install-token');
        $token = @file_get_contents($path);
        if (! $token && @file_put_contents($path, $token = bin2hex(random_bytes(16)))) {
            return $token;
        }

        return (string) $token;
    }

    private function alreadyInstalled(): bool
    {
        if (file_exists(storage_path('installed.lock'))) {
            return true;
        }

        $env = base_path('.env');

        return is_file($env) && str_contains((string) @file_get_contents($env), 'APP_KEY=base64:');
    }

    /** Strips characters that would break dotenv single-quoted values. */
    private function envSafe(string $value): string
    {
        return str_replace(["\r", "\n", "'", '\\', '"'], '', $value);
    }

    /** Tiny file-based rate limit — the cache cannot be used before install. */
    private function tooManyHits(string $bucket, int $max): bool
    {
        $path = storage_path('install-hits');
        $now = time();
        $all = json_decode((string) @file_get_contents($path), true) ?: [];
        $hits = array_values(array_filter((array) ($all[$bucket] ?? []), fn ($t) => (int) $t > $now - 60));
        if (count($hits) >= $max) {
            return true;
        }
        $hits[] = $now;
        $all[$bucket] = $hits;
        @file_put_contents($path, json_encode($all));

        return false;
    }
}
