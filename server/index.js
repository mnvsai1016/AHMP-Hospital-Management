import express from 'express';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { adminRoutes } from './admin.js';
import { authRoutes } from './auth.js';
import { careRoutes } from './care.js';
import { migrate, query } from './db.js';
import { operationsRoutes } from './operations.js';

const app = express();
const web = fileURLToPath(new URL('../hospital/', import.meta.url));
app.disable('x-powered-by');
if (process.env.TRUST_PROXY) app.set('trust proxy', Number(process.env.TRUST_PROXY));
app.use((_, res, next) => {
  res.set({ 'X-Content-Type-Options': 'nosniff', 'Referrer-Policy': 'no-referrer', 'X-Frame-Options': 'DENY' });
  next();
});
const api = express.Router();
api.use(express.json({ limit: '32kb' }));
api.use((req, res, next) => {
  res.set('Cache-Control', 'no-store');
  if (!['GET', 'HEAD', 'OPTIONS'].includes(req.method) && (!req.is('application/json') || req.get('X-AHMP-Request') !== '1')) {
    return res.status(415).json({ error: 'Send an AHMP JSON request.' });
  }
  next();
});
api.get('/health', async (_, res) => {
  try {
    await query('SELECT 1');
    res.json({ status: 'online', database: 'connected' });
  } catch {
    res.status(503).json({ status: 'degraded', database: 'unavailable' });
  }
});
authRoutes(api);
careRoutes(api);
adminRoutes(api);
operationsRoutes(api);
api.use((_, res) => res.status(404).json({ error: 'Route not found.' }));
app.use('/api', api);

for (const folder of ['css', 'js', 'images']) app.use(`/${folder}`, express.static(path.join(web, folder), { index: false }));
for (const page of ['index', 'services', 'contact', 'login', 'portal']) {
  app.get(page === 'index' ? ['/', '/index.html'] : `/${page}.html`, (_, res) => res.sendFile(path.join(web, `${page}.html`)));
}
app.use((_, res) => res.status(404).send('Page not found.'));
app.use((error, _, res, next) => {
  if (res.headersSent) return next(error);
  const status = error.status >= 400 && error.status <= 599 ? error.status : 500;
  if (status === 500) console.error(error.code || error.name);
  res.status(status).json({ error: status === 500 ? 'The request could not be completed.' : error.message });
});

await migrate();
const port = Number(process.env.PORT || 8000);
app.listen(port, () => console.log(`AHMP available on port ${port}`));
