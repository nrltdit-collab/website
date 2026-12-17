// Lazy entry for the full Lucide icon library. Kept as its own module so the
// bundler can split it out of the main bundle; it is only imported at runtime
// when a page references an icon outside the core set in app.js.
export { icons } from 'lucide';
