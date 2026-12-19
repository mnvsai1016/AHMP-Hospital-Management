import { copyFile, mkdir, rm } from 'node:fs/promises';

const source = new URL('../hospital/', import.meta.url);
const output = new URL('../dist/', import.meta.url);

// Publish only files used by the current frontend.
const files = [
  'index.html', 'services.html', 'contact.html', 'login.html', 'portal.html',
  'css/public.css', 'css/portal.css', 'css/page-motion.css', 'css/portal-icons.woff2',
  'js/contact.js', 'js/login.js', 'js/portal.js', 'js/public-navigation.js', 'js/staff.js', 'js/ui.js',
  'images/ahmp-hospital-exterior.webp',
];

await rm(output, { recursive: true, force: true });
await Promise.all(['', 'css/', 'js/', 'images/'].map(folder => mkdir(new URL(folder, output), { recursive: true })));
await Promise.all(files.map(file => copyFile(new URL(file, source), new URL(file, output))));
