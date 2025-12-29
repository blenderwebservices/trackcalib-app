# TrackCalib Frontend (React + Vite)

Minimal frontend to review calibration jobs and upload certificates.

Quick start

1. From the `frontend/react-app` folder, install dependencies:

```bash
npm install
```

2. Start dev server:

```bash
npm run dev
```

3. By default Vite runs on port `5173`. The frontend expects the Laravel API to be available at `/api/v1` on the same host. If your API is on a different host, set up a proxy in `vite.config.js` or call the full URL from `src/api.js`.

Notes / setup

- The app uses cookie-based auth (Sanctum). To use it as an SPA with Laravel Sanctum follow Laravel docs: enable `SANCTUM_STATEFUL_DOMAINS`, configure CORS, and call the `/sanctum/csrf-cookie` endpoint before authenticating.
- Make sure to run `php artisan storage:link` on the Laravel app to expose uploaded certificates at `/storage/...`.

Files of interest

- `src/pages/JobsList.jsx` - list with filter and mark-completed action
- `src/pages/JobDetail.jsx` - detail view, upload certificate, mark completed
- `src/api.js` - small API client (uses `credentials: 'include'`)

If you want, I can now run `npm install` and `npm run dev` here, or integrate Tailwind / a nicer UI.
