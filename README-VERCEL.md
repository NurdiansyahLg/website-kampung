Vercel Deployment Guide (PHP, Serverless)

Overview
This project has been prepared for deployment on Vercel using the PHP runtime. Static assets are served directly and PHP files are executed as serverless functions. The runtime filesystem is read-only; traditional local file uploads are not supported. For uploads, integrate an external object storage (e.g., AWS S3, Cloudflare R2, Backblaze B2).

What was added
1) vercel.json
- Defines builds for PHP files and static assets.
- Sets routes for static assets first, then PHP under /admin and root, with a final catch-all to api/index.php.
- Disables access to local uploads folders because Vercel is read-only.

2) api/index.php
- A serverless front controller for friendly URLs.
- Blocks write-like HTTP methods and any request into /uploads or /admin/uploads.
- Attempts to include index.php or direct PHP targets.

Routing summary
- /css/*, /js/*, /images/*: served as static files.
- /admin/*.php: executed as PHP serverless functions.
- /admin → /admin/login.php
- / → /index.php
- Other non-static, non-admin paths → api/index.php dispatcher.
- /uploads/* and /admin/uploads/* → 403 (disabled on Vercel).

Uploads note
- The following paths are blocked:
  - /uploads, /uploads/images, /uploads/news, /uploads/gallery
  - /admin/uploads/*
- Replace any upload logic with external storage. Typical approach:
  - Frontend form posts to a dedicated API route (Node or PHP) that uploads to S3 (using a signed URL or direct server upload).
  - Store only the resulting public URL in the database.
- For now, these folders remain in the repo for compatibility but are not used on Vercel.

Database
- Ensure config.php reads credentials from environment variables (recommended):
  - DB_HOST, DB_NAME, DB_USER, DB_PASS
- On Vercel, set these in Project Settings → Environment Variables.

Local development vs Vercel
- You can still run PHP locally with a writable filesystem for testing uploads.
- On Vercel, uploads must be external.

How to deploy
Option A: Vercel CLI
1) Install CLI:
   npm i -g vercel
2) Login:
   vercel login
3) From the project directory:
   vercel
   - Follow prompts, select your scope and project name.
4) For production:
   vercel --prod

Option B: Git integration
1) Push the repository to GitHub/GitLab/Bitbucket.
2) Import the repo on Vercel dashboard.
3) Set Environment Variables (DB_HOST, DB_NAME, DB_USER, DB_PASS, and any others you need).
4) Deploy.

Post-deploy checklist
- Set Environment Variables in Vercel:
  - APP_ENV=production
  - DB_HOST, DB_NAME, DB_USER, DB_PASS
- Confirm admin pages load: /admin/login.php
- Confirm front page: /
- Confirm images/css/js load.
- Plan/implement external storage for uploads and update UI to reflect read-only environment (e.g., disable upload forms or show a message).

Troubleshooting
- 404 on PHP paths: Verify vercel.json routes and that the PHP file exists in the path.
- 403 on uploads: Expected by design on Vercel. Migrate to external storage.
- Database errors: Ensure env vars are set, correct, and config.php reads them.

Files of interest
- index.php (front page)
- admin/*.php (admin pages)
- config.php (database config)
- vercel.json (deployment config)
- api/index.php (serverless front controller)