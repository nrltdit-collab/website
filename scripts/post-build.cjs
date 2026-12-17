// Post-build housekeeping, run after every successful `vite build`.
//
// 1. Removes a stale Vite dev-server marker (public/hot). While that file
//    exists, Laravel's @vite directive serves asset URLs pointing at the dev
//    server (e.g. http://[::1]:5173) instead of the built assets.
// 2. Writes public/build/.htaccess so content-hashed build assets are served
//    with long-lived, immutable caching (vite empties the build directory on
//    every run, so this file is regenerated here rather than committed).
const fs = require('node:fs');
const path = require('node:path');

const root = path.join(__dirname, '..');

const hotFile = path.join(root, 'public', 'hot');
if (fs.existsSync(hotFile)) {
    fs.unlinkSync(hotFile);
    console.log('Removed stale public/hot (built assets will be served).');
}

const buildDir = path.join(root, 'public', 'build');
if (fs.existsSync(buildDir)) {
    fs.writeFileSync(
        path.join(buildDir, '.htaccess'),
        [
            '# Content-hashed build assets never change name, so cache them forever.',
            '<IfModule mod_headers.c>',
            '    Header set Cache-Control "public, max-age=31536000, immutable"',
            '</IfModule>',
            '<IfModule mod_expires.c>',
            '    ExpiresActive On',
            '    ExpiresByType text/css "access plus 1 year"',
            '    ExpiresByType application/javascript "access plus 1 year"',
            '    ExpiresByType image/webp "access plus 1 year"',
            '    ExpiresByType image/jpeg "access plus 1 year"',
            '    ExpiresByType font/woff2 "access plus 1 year"',
            '    ExpiresByType application/font-woff "access plus 1 year"',
            '</IfModule>',
            '',
        ].join('\n'),
    );
    console.log('Wrote public/build/.htaccess (long-lived caching for built assets).');
}
