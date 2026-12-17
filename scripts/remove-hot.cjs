// Removes a stale Vite dev-server marker (public/hot) after a production build.
// While that file exists, Laravel's @vite directive serves asset URLs pointing
// at the dev server (e.g. http://[::1]:5173) instead of the built assets.
const fs = require('node:fs');
const path = require('node:path');

const hotFile = path.join(__dirname, '..', 'public', 'hot');

if (fs.existsSync(hotFile)) {
    fs.unlinkSync(hotFile);
    console.log('Removed stale public/hot (built assets will be served).');
}
