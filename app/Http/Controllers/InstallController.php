<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;
use PDO;
use Throwable;

class InstallController extends Controller
{
    private const LOCK_FILE = 'installed.lock';

    private const TOKEN_FILE = 'install-token';

    /**
     * Show the installation wizard (requirements + setup form).
     */
    public function show(): View
    {
        abort_if($this->alreadyInstalled(), 404);

        return view('install.index', [
            'checks' => $this->requirements(),
            'allPassed' => collect($this->requirements())->every(fn (array $check) => $check['ok']),
            'token' => $this->issueToken(),
            'suggestedName' => config('app.name') ?: 'Trust Bridge Funding',
            'suggestedUrl' => request()->getSchemeAndHttpHost(),
        ]);
    }

    /**
     * Configure the application, run migrations + seeders, and lock the wizard.
     */
    public function store(Request $request): RedirectResponse|View
    {
        abort_if($this->alreadyInstalled(), 404);
        abort_unless($this->consumeToken((string) $request->input('install_token')), 419);

        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:100'],
            'app_url' => ['required', 'url:http,https', 'max:200'],
            'db_host' => ['required', 'string', 'max:100'],
            'db_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:64'],
            'db_username' => ['required', 'string', 'max:64'],
            'db_password' => ['nullable', 'string', 'max:200'],
            'admin_name' => ['required', 'string', 'max:100'],
            'admin_email' => ['required', 'email:rfc', 'max:190'],
            'admin_password' => ['required', 'string', 'min:10', 'max:200', 'confirmed'],
        ]);

        // Values end up in the .env file: strip anything that could break out
        // of a single line (quotes, backslashes, newlines).
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = $this->envSafe($value);
            }
        }

        try {
            $this->testDatabase($data);
        } catch (Throwable $e) {
            return back()
                ->withErrors(['db' => 'Could not connect to the database: ' . $e->getMessage()])
                ->withInput();
        }

        // Migrations and seeders run inside this request, so the connection and
        // admin credentials are injected into the live config/environment.
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.driver' => 'mysql',
            'database.connections.mysql.host' => $data['db_host'],
            'database.connections.mysql.port' => $data['db_port'],
            'database.connections.mysql.database' => $data['db_database'],
            'database.connections.mysql.username' => $data['db_username'],
            'database.connections.mysql.password' => (string) ($data['db_password'] ?? ''),
            'database.connections.mysql.charset' => 'utf8mb4',
            'database.connections.mysql.collation' => 'utf8mb4_unicode_ci',
        ]);

        foreach ([
            'SEED_ADMIN_NAME' => $data['admin_name'],
            'SEED_ADMIN_EMAIL' => $data['admin_email'],
            'SEED_ADMIN_PASSWORD' => $data['admin_password'],
        ] as $envKey => $envValue) {
            putenv($envKey . '=' . $envValue);
            $_ENV[$envKey] = $envValue;
            $_SERVER[$envKey] = $envValue;
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('db:seed', ['--force' => true]);
        } catch (Throwable $e) {
            return back()
                ->withErrors(['db' => 'Setup failed: ' . $e->getMessage() . ' Fix the issue and submit again (safe to re-run).'])
                ->withInput();
        }

        // Only after everything succeeded: write the real .env and lock the
        // wizard. The file carries the generated APP_KEY for future requests.
        file_put_contents(base_path('.env'), $this->envFile($data));
        file_put_contents(storage_path(self::LOCK_FILE), now()->toIso8601String());

        return view('install.done', [
            'adminEmail' => $data['admin_email'],
            'appUrl' => rtrim($data['app_url'], '/'),
        ]);
    }

    private function alreadyInstalled(): bool
    {
        if (is_file(storage_path(self::LOCK_FILE))) {
            return true;
        }

        $env = is_file(base_path('.env')) ? (string) file_get_contents(base_path('.env')) : '';

        return str_contains($env, 'APP_KEY=base64:');
    }

    private function testDatabase(array $data): void
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $data['db_host'],
            $data['db_port'],
            $data['db_database'],
        );

        new PDO($dsn, $data['db_username'], (string) ($data['db_password'] ?? ''), [
            PDO::ATTR_TIMEOUT => 5,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    }

    private function envSafe(string $value): string
    {
        return trim((string) preg_replace('/[\r\n"\\\\]/', '', $value));
    }

    private function envFile(array $data): string
    {
        $key = 'base64:' . base64_encode(random_bytes(32));

        $lines = [
            'APP_NAME="' . $data['app_name'] . '"',
            'APP_ENV=production',
            'APP_KEY=' . $key,
            'APP_DEBUG=false',
            'APP_URL=' . $data['app_url'],
            '',
            'LOG_CHANNEL=stack',
            'LOG_LEVEL=warning',
            '',
            'DB_CONNECTION=mysql',
            'DB_HOST=' . $data['db_host'],
            'DB_PORT=' . $data['db_port'],
            'DB_DATABASE=' . $data['db_database'],
            'DB_USERNAME=' . $data['db_username'],
            'DB_PASSWORD="' . ($data['db_password'] ?? '') . '"',
            '',
            'SESSION_DRIVER=file',
            'SESSION_SECURE_COOKIE=true',
            '',
            'CACHE_STORE=file',
            'QUEUE_CONNECTION=sync',
            '',
            'MAIL_MAILER=log',
            '',
            'RESPONSE_CACHE_ENABLED=true',
            '',
            'SEED_ADMIN_NAME="' . $data['admin_name'] . '"',
            'SEED_ADMIN_EMAIL="' . $data['admin_email'] . '"',
            'SEED_ADMIN_PASSWORD="' . $data['admin_password'] . '"',
            '',
        ];

        return implode("\n", $lines);
    }

    /**
     * @return array<int, array{label: string, ok: bool, detail: string}>
     */
    private function requirements(): array
    {
        $extensions = ['openssl', 'pdo_mysql', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json', 'fileinfo'];

        $checks = [
            ['label' => 'PHP 8.4 or newer', 'ok' => PHP_VERSION_ID >= 80400, 'detail' => 'Running ' . PHP_VERSION],
        ];

        foreach ($extensions as $extension) {
            $checks[] = [
                'label' => 'PHP extension: ' . $extension,
                'ok' => extension_loaded($extension),
                'detail' => extension_loaded($extension) ? 'Loaded' : 'Missing',
            ];
        }

        $checks[] = [
            'label' => 'Composer dependencies (vendor/)',
            'ok' => is_file(base_path('vendor/autoload.php')),
            'detail' => is_file(base_path('vendor/autoload.php')) ? 'Present' : 'Run composer install --no-dev locally and upload vendor/',
        ];
        $checks[] = [
            'label' => 'storage/ writable',
            'ok' => is_writable(storage_path()),
            'detail' => is_writable(storage_path()) ? 'Writable' : 'Not writable — chmod 755/775',
        ];
        $checks[] = [
            'label' => 'bootstrap/cache writable',
            'ok' => is_writable(base_path('bootstrap/cache')),
            'detail' => is_writable(base_path('bootstrap/cache')) ? 'Writable' : 'Not writable — chmod 755/775',
        ];
        $checks[] = [
            'label' => 'Built front-end assets (public/build)',
            'ok' => is_file(public_path('build/manifest.json')),
            'detail' => is_file(public_path('build/manifest.json')) ? 'Present' : 'Missing — run npm run build locally before packaging (site will be unstyled until then)',
        ];

        return $checks;
    }

    private function issueToken(): string
    {
        $token = bin2hex(random_bytes(16));
        file_put_contents(storage_path(self::TOKEN_FILE), $token);

        return $token;
    }

    private function consumeToken(string $given): bool
    {
        $path = storage_path(self::TOKEN_FILE);

        if (! is_file($path)) {
            return false;
        }

        $valid = hash_equals(trim((string) file_get_contents($path)), $given);
        @unlink($path);

        return $valid;
    }
}
