# ChrisAntics

A small CodeIgniter/PHP antkeeping journal with static colony profiles, a field guide, and a photo gallery. Public pages use local files and do not require a database, account, or login.

## Local XAMPP

1. Copy `.env.example` to `.env` (or use the existing local `.env`).
2. Set `app.baseURL` to the local address that serves `public/`.
3. Open that address in a browser. No database setup or migrations are needed.

## Deploy to Vercel

This project uses Vercel's Container runtime with the root `Dockerfile`. The image listens on Vercel's `PORT`, serves the CodeIgniter `public/` directory, and uses file-based sessions. No SQL service or database environment variables are needed.

In Vercel Project Settings, set:

- `CI_ENVIRONMENT` = `production`
- `APP_BASE_URL` = your production HTTPS origin, including a trailing slash (for example `https://your-project.vercel.app/`)

Keep `.env` out of Git and do not add secrets to the repository. Vercel builds and deploys from the connected GitHub repository after each push.

The photo files are stored in `public/images` and are part of the deploy. This is a read-only personal site; it has no image-upload dashboard or persistent user data.
