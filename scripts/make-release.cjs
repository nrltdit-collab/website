// Packages a production release archive for shared hosting (Namecheap, cPanel):
//
//   node scripts/make-release.cjs
//
// Produces release/fundcms-deploy.tar.gz in a shared-hosting-ready layout:
//
//   index.php        <- front controller (points into laravel-app/, public
//                       path = this folder, so no Document Root changes)
//   .htaccess        <- Laravel rewrite rules + caching + dotfile protection
//   build/, images/  <- the front-end assets from public/
//   laravel-app/     <- application core (app, bootstrap, config, database,
//                       resources, routes, storage, vendor)
//
// Extract the archive's CONTENTS into public_html (or any folder the domain
// serves) and open https://yourdomain/install — nothing else to configure.
//
// Run these first:
//   composer install --no-dev --optimize-autoloader
//   npm run build
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

const root = path.join(__dirname, '..');
const releaseDir = path.join(root, 'release');
const stage = path.join(releaseDir, 'stage');
const archive = path.join(releaseDir, 'fundcms-deploy.tar.gz');

function fail(message) {
    console.error('ERROR: ' + message);
    process.exit(1);
}

if (!fs.existsSync(path.join(root, 'vendor', 'autoload.php'))) {
    fail('vendor/ is missing. Run "composer install --no-dev --optimize-autoloader" first.');
}

if (fs.existsSync(path.join(root, 'vendor', 'phpunit'))) {
    console.log('');
    console.log('WARNING: vendor/ contains dev-only packages (phpunit found).');
    console.log('Run "composer install --no-dev --optimize-autoloader" before building');
    console.log('the release so test/tooling packages are not shipped to the server.');
}

if (!fs.existsSync(path.join(root, 'public', 'build', 'manifest.json'))) {
    fail('public/build is missing. Run "npm run build" first.');
}

if (fs.existsSync(path.join(root, '.env'))) {
    console.log('note: .env is excluded from the archive (the installer creates it on the server).');
}

// ---------------------------------------------------------------------------
// Stage the deployment layout
// ---------------------------------------------------------------------------
fs.rmSync(stage, { recursive: true, force: true });
const appDir = path.join(stage, 'laravel-app');
fs.mkdirSync(appDir, { recursive: true });

// Runtime-generated directories must not travel with local junk; they are
// recreated empty so the server has them from the start.
const runtimeDirs = [
    'storage/logs',
    'storage/framework/cache',
    'storage/framework/sessions',
    'storage/framework/views',
    'bootstrap/cache',
];

const skip = (src) => {
    const rel = path.relative(root, src).split(path.sep).join('/');
    if (runtimeDirs.some((dir) => rel === dir || rel.startsWith(dir + '/'))) {
        return false;
    }
    // Symlinks/junctions cannot be recreated on Windows without elevation,
    // so they are skipped and replaced with real directories where needed.
    try {
        return !fs.lstatSync(src).isSymbolicLink();
    } catch {
        return false;
    }
};

// 1. Application core -> laravel-app/
for (const entry of [
    'app',
    'bootstrap',
    'config',
    'database',
    'resources',
    'routes',
    'storage',
    'vendor',
    'artisan',
    'composer.json',
    'composer.lock',
    '.env.example',
]) {
    const from = path.join(root, entry);
    if (!fs.existsSync(from)) {
        fail(entry + ' is missing from the project root.');
    }
    fs.cpSync(from, path.join(appDir, entry), { recursive: true, filter: skip });
}

for (const dir of runtimeDirs) {
    fs.mkdirSync(path.join(appDir, dir.split('/').join(path.sep)), { recursive: true });
}

// 2. Web root -> archive root (everything from public/, minus the dev marker)
const publicDir = path.join(root, 'public');
for (const entry of fs.readdirSync(publicDir)) {
    if (entry === 'hot') continue;
    // Generated artifact: a locally generated sitemap.xml would carry the
    // local APP_URL (e.g. http://localhost:8000) into production. The server
    // regenerates it during install and from the dashboard's Update sitemap
    // button, so never ship it.
    if (entry === 'sitemap.xml') continue;
    const from = path.join(publicDir, entry);
    if (fs.lstatSync(from).isSymbolicLink()) {
        // Typically the local "php artisan storage:link" symlink. Uploads are
        // written to a real public/storage directory at runtime, so create
        // that directory instead of copying the link.
        if (entry === 'storage') {
            fs.mkdirSync(path.join(stage, entry), { recursive: true });
        }
        continue;
    }
    fs.cpSync(from, path.join(stage, entry), { recursive: true });
}

// 3. Ship existing dashboard uploads to where the server serves them from.
const uploadsDir = path.join(root, 'storage', 'app', 'public');
if (fs.existsSync(uploadsDir)) {
    fs.mkdirSync(path.join(stage, 'storage'), { recursive: true });
    for (const entry of fs.readdirSync(uploadsDir)) {
        fs.cpSync(path.join(uploadsDir, entry), path.join(stage, 'storage', entry), { recursive: true });
    }
}

// 4. Front controller: point the requires into laravel-app/ and tell Laravel
//    that this folder is the public path.
let index = fs.readFileSync(path.join(publicDir, 'index.php'), 'utf8');
index = index.split("__DIR__.'/../").join("__DIR__.'/laravel-app/");

const bootLine = "$app = require_once __DIR__.'/laravel-app/bootstrap/app.php';";
if (!index.includes(bootLine)) {
    fail('public/index.php has unexpected contents; update scripts/make-release.cjs.');
}
index = index.replace(
    bootLine,
    bootLine + "\n\n// Shared-hosting layout: this folder is the web root.\n$app->usePublicPath(__DIR__);",
);
fs.writeFileSync(path.join(stage, 'index.php'), index);

// 5. Deployment guide alongside the app for reference on the server.
fs.cpSync(path.join(root, 'DEPLOY.md'), path.join(stage, 'DEPLOY.md'));

// 6. Release marker: one look on the server shows which code is live.
let commit = 'unknown';
try {
    commit = execFileSync('git', ['rev-parse', '--short', 'HEAD'], { cwd: root, encoding: 'utf8' }).trim();
} catch {
    /* not a git checkout — marker still written without the hash */
}
fs.writeFileSync(
    path.join(stage, 'RELEASE.txt'),
    [
        'FundCMS release marker',
        'commit: ' + commit,
        'built: ' + new Date().toISOString(),
        '',
        'If this file is missing or shows an old date after an upload,',
        'the upload/extract did not replace the files on the server.',
        '',
    ].join('\n'),
);

// ---------------------------------------------------------------------------
// Archive
// ---------------------------------------------------------------------------
fs.mkdirSync(releaseDir, { recursive: true });
fs.rmSync(archive, { force: true });

try {
    execFileSync('tar', ['-a', '-cf', archive, '-C', stage, '.'], { cwd: root, stdio: 'inherit' });
} catch {
    fail('tar failed. On Windows 10+ tar is built in; otherwise install a tar-compatible tool.');
}

const sizeMb = fs.statSync(archive).size / (1024 * 1024);
console.log('');
console.log('Release archive: ' + path.relative(root, archive) + ' (' + sizeMb.toFixed(1) + ' MB)');
console.log('Extract its CONTENTS into public_html, then open https://yourdomain/install');
