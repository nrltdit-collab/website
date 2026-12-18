// Packages a production release archive for shared hosting (Namecheap, cPanel):
//
//   node scripts/make-release.cjs
//
// Produces release/fundcms-deploy.tar.gz containing everything the server
// needs (app code, vendor/, built assets, database migrations/seeders) and
// excluding local-only files (.git, node_modules, .env, tests, logs).
//
// Run these first:
//   composer install --no-dev --optimize-autoloader
//   npm run build
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const path = require('node:path');

const root = path.join(__dirname, '..');
const releaseDir = path.join(root, 'release');
const archive = path.join(releaseDir, 'fundcms-deploy.tar.gz');

function fail(message) {
    console.error('ERROR: ' + message);
    process.exit(1);
}

if (!fs.existsSync(path.join(root, 'vendor', 'autoload.php'))) {
    fail('vendor/ is missing. Run "composer install --no-dev --optimize-autoloader" first.');
}

if (!fs.existsSync(path.join(root, 'public', 'build', 'manifest.json'))) {
    fail('public/build is missing. Run "npm run build" first.');
}

if (fs.existsSync(path.join(root, '.env'))) {
    console.log('note: .env is excluded from the archive (the installer creates it on the server).');
}

fs.mkdirSync(releaseDir, { recursive: true });
fs.rmSync(archive, { force: true });

const excludes = [
    '--exclude=.git',
    '--exclude=.claude',
    '--exclude=.env',
    '--exclude=node_modules',
    '--exclude=release',
    '--exclude=tests',
    '--exclude=.github',
    '--exclude=public/hot',
    '--exclude=storage/installed.lock',
    '--exclude=storage/install-token',
    '--exclude=storage/logs',
    '--exclude=storage/framework/cache',
    '--exclude=storage/framework/sessions',
    '--exclude=storage/framework/views',
    '--exclude=.DS_Store',
    '--exclude=*.log',
];

try {
    execFileSync('tar', ['-a', '-cf', archive, ...excludes, '.'], { cwd: root, stdio: 'inherit' });
} catch {
    fail('tar failed. On Windows 10+ tar is built in; otherwise install a tar-compatible tool.');
}

const sizeMb = fs.statSync(archive).size / (1024 * 1024);
console.log('');
console.log('Release archive: ' + path.relative(root, archive) + ' (' + sizeMb.toFixed(1) + ' MB)');
console.log('Upload it to the server, extract it, then open https://yourdomain/install');
