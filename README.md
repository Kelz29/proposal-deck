# NFC Runner Attendance & Rewards – Proposal deck

Vue-based proposal deck for **proposal.smartmacmane.co.za**. Prospects can open their proposal by entering their email on the landing page, then view the deck and submit Accept/Decline with signature. All response details are emailed to Smart Macmane via PHP.

## Flow

1. **Landing** (`/`) – Prospect enters the email address the proposal was sent to → they are taken to their proposal.
2. **Proposal** (`/p/:token`) – Full deck + “Respond to this proposal” form (name, date, email, phone, company, signature, Accept/Decline, optional rejection reasons). Submit sends everything to **sales@smartmacmane.co.za** via the PHP API.

## Frontend (Vue + Vite)

```bash
yarn install
yarn dev
```

Open the URL (e.g. http://127.0.0.1:5173). For local testing with the PHP API, run the PHP server as below so `/api` is proxied.

## Backend (PHP – proposal response + email)

The `api/` folder contains:

- **submit-response.php** – POST JSON with full response details; sends one email to `SM_SALES_TO` (and attaches the signature image).
- **request-access.php** – POST `{ "email": "..." }`; returns `{ "token", "email" }` if a proposal exists for that email.
- **get-proposal.php** – GET `?token=...`; returns proposal info (e.g. email) for that token.
- **create-proposal.php** – POST `{ "email": "..." }` with `X-API-Key` or `Authorization: Bearer <secret>`; creates a proposal record and returns the public link. Requires `SM_CREATE_PROPOSAL_SECRET` in `.env`.
- **health.php** – GET; returns 200/503 for monitoring.

Proposals are stored in `api/proposals.json`. Create a proposal (e.g. POST to `create-proposal.php` with the client’s email), then send the client the link (e.g. `https://proposal.smartmacmane.co.za/p/&lt;token&gt;`). They can also go to the site and enter their email to open their proposal.

### Email configuration

Use your existing `.env` in the **project root** (or a copy in `api/.env`). PHP loads `api/.env` or `../.env`:

| Variable        | Description |
|-----------------|-------------|
| `SM_SMTP_USER`  | SMTP login (e.g. sales@smartmacmane.co.za) |
| `SM_SMTP_PASS`  | SMTP password |
| `SM_SMTP_HOST`  | e.g. mail.smartmacmane.co.za |
| `SM_SMTP_PORT`  | e.g. 465 (SSL) |
| `SM_SALES_TO`   | Where to send responses (e.g. sales@smartmacmane.co.za) |

### Local development (PHP)

From the **project root** (so that `/api/*.php` is served):

```bash
php -S http://127.0.0.1:8084 -t .
```

Then run `yarn dev`. Vite proxies `/api` to `http://127.0.0.1:8084`, so the app can call ` /api/submit-response.php`, ` /api/request-access.php`, etc.

### What gets emailed

The email to `SM_SALES_TO` includes: **Outcome** (Accepted/Declined), **Name**, **Date**, **Email**, **Phone**, **Company**, **Proposal token** and **Proposal for** (client email), **Reason(s) for declining** (if any), and the **signature image** as an attachment.

## API reference

| Endpoint | Method | Description | Auth / limits |
|----------|--------|-------------|----------------|
| `/api/request-access.php` | POST | Body: `{ "email": "..." }`. Returns `{ "token", "email" }` if a proposal exists and not yet responded. | Rate limited (10/min by IP). |
| `/api/get-proposal.php` | GET | Query: `token` (24 hex chars). Returns `{ "found": true, "token", "email" }` or `{ "found": false }`. | — |
| `/api/submit-response.php` | POST | Body: `action`, `name`, `date`, `email`, `phone`, `company`, `signature_data_url`, optional `rejection_reasons`, `proposal_token`, `proposal_email`. Sends email and marks proposal as responded. | Rate limited (10/min by IP). Email/date/size validated. |
| `/api/create-proposal.php` | POST | Body: `{ "email": "..." }`. Creates proposal, returns `{ "token", "email", "link" }`. | **Requires** `X-API-Key` or `Authorization: Bearer <secret>` matching `SM_CREATE_PROPOSAL_SECRET`. Rate limited (5/min by IP). |
| `/api/health.php` | GET | Returns `200` with `{ "status": "ok", "checks": {...} }` or `503` if degraded. | — |

**Response codes:** `200` success, `400` bad request (validation), `401` unauthorized (create-proposal), `404` not found, `429` too many requests, `500`/`503` server error.

## Backup and production

- **Backup:** Run `api/backup-proposals.sh` daily (e.g. cron) or as a deploy step. Optional: `./api/backup-proposals.sh [backup-dir]`. Keeps last 30 backups by default (`BACKUP_KEEP=30`). Backups go to `api/backups/` unless you pass a directory.
- **Schedule backups (cron):** To run the backup daily at 2:00 AM, add this to your crontab (`crontab -e`), using the **absolute path** to your project:
  ```text
  0 2 * * * /path/to/proposal-deck/api/backup-proposals.sh
  ```
  See `api/cron.example` for the same line and optional logging.
- **HTTPS:** Enforce HTTPS in production (reverse proxy or server config). Do not serve the site over plain HTTP in production.
- **PII and retention:** Proposal tokens and linked emails are stored in `api/proposals.json`. Response data is emailed to `SM_SALES_TO` and may be stored in your email/CRM. See `PRIVACY.md` for retention and user rights.
- **Request logging:** API requests (method + path) are appended to `api/logs/requests.log` for endpoints that use `common.php`. Rotate or archive this file as needed (e.g. logrotate).

## Deploying on cPanel (or any PHP shared hosting)

The app is **plain PHP** with no database: everything runs from the `api/` folder and a JSON file. It fits typical cPanel setups.

1. **Build the frontend** on your machine: `yarn build`. Upload the contents of `dist/` to your document root (e.g. `public_html/`).
2. **Upload the backend:** Upload the whole project (or at least `api/`) so that your site has:
   - Document root: contents of `dist/` (e.g. `index.html`, `assets/`) **and** an `api/` folder with all the `.php` files and `api/.htaccess`.
   - So the site root contains both the SPA files and `api/` (e.g. `public_html/index.html`, `public_html/api/request-access.php`, …).
3. **Environment:** Create `api/.env` (or `.env` in the parent of `api/`) with `SM_SMTP_*`, `SM_SALES_TO`, and `SM_CREATE_PROPOSAL_SECRET`. PHP loads it; do not put secrets in the repo.
4. **Writable files:** The web server user must be able to create/write `api/proposals.json`, and the directories `api/rate_limit/`, `api/backups/`, `api/logs/` (they are created automatically if needed). On cPanel this is usually already the case for files under your account.
5. **Protection:** `api/.htaccess` is included to deny direct access to `proposals.json`, `.env`, `backups/`, `logs/`, and `rate_limit/`. Keep that file in place.
6. **PDF (optional):** To attach a signed PDF to acceptance emails, you need Composer’s `vendor/` (run `composer install` and upload the `vendor/` folder, or use cPanel’s “PHP Composer” if available). If `vendor/` is missing, the app still works: responses are emailed and recorded, but the PDF attachment is skipped.
7. **Cron:** In cPanel → Cron Jobs, add a daily job (e.g. 2:00 AM) with the command:  
   ` /home/yourusername/public_html/api/backup-proposals.sh `  
   Use your actual cPanel path. This keeps daily backups in `api/backups/`.
8. **PHP version:** Use PHP 7.4 or newer (Select PHP Version in cPanel).

Resulting layout example:

```text
public_html/
  index.html          (from dist/)
  assets/             (from dist/)
  api/
    .htaccess
    .env
    config.php
    common.php
    request-access.php
    get-proposal.php
    submit-response.php
    create-proposal.php
    health.php
    proposal-pdf-html.php
    proposals.json    (created by app if missing)
    vendor/           (optional; for PDF)
```

## Production (proposal.smartmacmane.co.za)

1. **Build frontend:** `yarn build` → serve the contents of `dist/` as the site root.
2. **Configure the server** so that:
   - `/*` (except `/api/*`) serves `index.html` (SPA) and static assets from `dist/`.
   - `/api/*` is handled by PHP (e.g. document root or alias pointing at the repo, with `api/` as the PHP script path for `/api`).
   - **HTTPS** is enforced for all requests.
3. **Environment:** Ensure the server can read `.env` (project root or `api/`) with `SM_SMTP_*`, `SM_SALES_TO`, and `SM_CREATE_PROPOSAL_SECRET` set (see `api/.env.example`).
4. **Create proposals** when you send a proposal to a client: call `create-proposal.php` with header `X-API-Key: <SM_CREATE_PROPOSAL_SECRET>` and body `{ "email": "..." }`; send the returned link to the client, or tell them to open the site and enter their email to access their proposal.
5. **Backup:** Schedule `api/backup-proposals.sh` (e.g. daily cron) and retain backups according to your policy.
