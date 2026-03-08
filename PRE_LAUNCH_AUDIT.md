# Pre-Launch Audit Report
## Proposal Deck – proposal.smartmacmane.co.za

**Audit Date:** March 2026  
**System:** Vue SPA + PHP API for proposal viewing and response (Accept/Decline + signature)  
**Scope:** Functional, security, performance, compliance, infrastructure, and release readiness

---

## 1. FUNCTIONAL TESTING

| Area | Finding | Severity |
|------|---------|----------|
| **Request access** | Flow works: allowed emails get token or new proposal created; others get 404. Responded proposals correctly blocked. | OK |
| **Get proposal** | GET `?token=xxx` returns proposal info; no validation that token is alphanumeric (24-char hex expected). Non-existent token returns 404. | Low |
| **Submit response** | All required fields validated; signature required; reject reason required when declining. Response + PDF emails sent. | OK |
| **Email validation** | `submit-response.php` requires email but does **not** validate format with `filter_var(..., FILTER_VALIDATE_EMAIL)`. Invalid email could be stored/used. | **Medium** |
| **Create proposal** | Unprotected: any client can POST any email and create a proposal/link. No auth. | **High** |
| **Edge: empty proposals.json** | If file missing, request-access creates it; get-proposal returns 404. create-proposal creates new file. | OK |
| **Edge: malformed JSON** | If `proposals.json` is corrupted, `json_decode` returns null and code may treat as empty array; could cause overwrite or data loss. | **Medium** |
| **Date validation** | No server-side check that `date` is a valid date format; client sends any string. | Low |
| **Signature size** | No limit on `signature_data_url` length; very large base64 could cause memory/DoS. | **Medium** |

**Recommendations:**  
- Add `filter_var($email, FILTER_VALIDATE_EMAIL)` in submit-response for the required email field.  
- Restrict `create-proposal.php` (admin auth or secret key).  
- Validate token format in get-proposal (e.g. `ctype_xdigit` and length 24).  
- Add max length for name, company, rejection_reasons, and signature_data_url (e.g. 1–2 MB for signature).  
- Add server-side date format validation.

---

## 2. UI / UX

| Area | Finding | Severity |
|------|---------|----------|
| **Responsiveness** | Tailwind used; max-w-4xl, responsive padding; tables use overflow-x-auto. Print styles and bottom padding for form section. | OK |
| **Landing** | Single form, clear CTA; error message shown inline. No loading skeleton. | OK |
| **Proposal** | Long document; Accept/Decline cards; decline reason + info box. Signature canvas works with mouse and touch. | OK |
| **Loading feedback** | Submit shows loading modal then success modal. Good. | OK |
| **Accessibility** | No `aria-*` attributes, no skip links, no explicit focus management in modals. Form labels associated with inputs (good). No `role` on custom controls. | **Medium** |
| **Print** | Print styles in App.vue; proposal form hidden when printing. Section break-inside avoid. | OK |
| **Error states** | Network/API errors show generic “Something went wrong.” No retry button. | Low |
| **Empty state** | If get-proposal fails, proposal email stays empty; form still submittable. | Low |

**Recommendations:**  
- Add `aria-live` for submit success/error, `aria-modal="true"` and focus trap for modals.  
- Add skip link and ensure focus moves to modal when opened.  
- Consider “Try again” button on API error.

---

## 3. PERFORMANCE

| Area | Finding | Severity |
|------|---------|----------|
| **Frontend** | Vue 3 + Vite; lazy-loaded routes. Single bundle for app. No visible heavy assets except Google Fonts. | OK |
| **API** | No caching headers on get-proposal or request-access. proposals.json read from disk on every request. | Low |
| **PDF generation** | Dompdf runs on every submit; can be CPU/memory heavy for large HTML. No queue. | **Medium** |
| **proposals.json** | Grows unbounded; every request reads full file. At scale (thousands of proposals) this will be slow. | **High** |
| **Concurrent writes** | request-access and submit-response and create-proposal all read-modify-write proposals.json with no locking; race can corrupt file. | **High** |

**Recommendations:**  
- Add file locking (e.g. `flock`) around all read-modify-write of proposals.json.  
- Plan migration to a proper database (e.g. SQLite/MySQL) with indexes.  
- Optional: cache get-proposal by token (short TTL) to reduce disk reads.  
- Consider queue/background job for PDF generation and email to avoid long request time.

---

## 4. SECURITY

| Area | Finding | Severity |
|------|---------|----------|
| **CORS** | `Access-Control-Allow-Origin: *` on all API responses. Any site can call the API. Acceptable for public proposal flow but broad. | Low |
| **Authentication** | No auth on create-proposal, get-proposal, or submit-response. Token in URL is the only “auth” for viewing; tokens are 24-char hex (guessable in theory, high entropy). | **Medium** (create-proposal) |
| **XSS** | Email body and PDF use `htmlspecialchars()` for user input. Signature image in PDF is data URL (not user HTML). Vue binds escape by default. | OK |
| **CSRF** | No CSRF tokens. API is JSON POST; origin not validated. Attacker site could trigger submit if user is logged in elsewhere (limited impact for this app). | Low |
| **SQL injection** | No database; N/A. | OK |
| **Secrets** | SMTP credentials in .env. **No .gitignore found** – risk of committing .env and proposals.json. | **Critical** |
| **Token handling** | Token in URL path and in JSON body; not stored in cookies. No token expiry. | OK |
| **Signature data** | Large base64 in JSON; no size limit. Could be used for DoS or storage exhaustion. | **Medium** |
| **Headers** | No Content-Security-Policy, X-Frame-Options, or X-Content-Type-Options in PHP or index.html. | **Medium** |
| **HTTPS** | Not enforced in code; must be enforced at server/reverse proxy in production. | High (env) |

**Recommendations:**  
- Add `.gitignore` with `.env`, `api/.env`, `api/proposals.json`, `vendor/`, `node_modules/`, `dist/`.  
- Protect create-proposal (e.g. API key or admin-only).  
- Add security headers in PHP or server config: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY` (or SAMEORIGIN), CSP as appropriate.  
- Enforce HTTPS and HSTS in production.  
- Add max request body size and signature_data_url length limit.

---

## 5. DATA & DATABASE

| Area | Finding | Severity |
|------|---------|----------|
| **Schema** | No database; single JSON file. Structure: `[{ token, email, created_at, responded_at? }]`. | N/A |
| **Integrity** | No migrations. If schema changes (e.g. new fields), existing records have no default. Malformed JSON can cause overwrite. | **Medium** |
| **Backups** | No automated backup of proposals.json. File is critical for “who has responded” and re-access block. | **High** |
| **PII** | Email and response data (name, phone, company, signature) are PII. Stored in emails and in PDF; proposals.json holds email + token. No retention or deletion policy in code. | **High** (compliance) |

**Recommendations:**  
- Schedule daily (or per-deploy) backups of proposals.json with versioning.  
- Document retention and deletion policy; implement if required by POPIA/GDPR.  
- Plan migration to DB with proper schema and backups.

---

## 6. API & INTEGRATIONS

| Area | Finding | Severity |
|------|---------|----------|
| **External** | Only SMTP for email. No other external APIs. | OK |
| **Rate limiting** | None. request-access and submit-response can be spammed (enumeration, DoS, email flood). | **High** |
| **Error handling** | API returns JSON errors; SMTP failures return 500 and log. No retry for SMTP. | OK |
| **Documentation** | README describes flow and env vars. No OpenAPI/Swagger. | Low |

**Recommendations:**  
- Add rate limiting (e.g. by IP or by email) on request-access and submit-response (and create-proposal if kept public).  
- Document API (method, path, body, responses) in README or OpenAPI.

---

## 7. INFRASTRUCTURE & DEVOPS

| Area | Finding | Severity |
|------|---------|----------|
| **Deployment** | README: build with `yarn build`, serve dist/ and /api via PHP. No CI/CD, Docker, or deployment script. | Medium |
| **Environment** | .env in project root or api/; no distinction for staging vs production in code. VITE_API_URL optional (empty = same-origin). | OK |
| **Logging** | Only error_log for SMTP and PDF failures. No request logging, no structured logs. | **Medium** |
| **Monitoring** | No health check endpoint, no metrics, no alerting. | **High** |
| **Rollback** | No versioned releases or rollback procedure documented. | Medium |
| **Secrets** | .env contains SMTP password; must not be in repo. No .gitignore. | **Critical** |

**Recommendations:**  
- Add .gitignore; ensure .env and proposals.json are never committed.  
- Add a simple health check (e.g. GET /api/health.php returning 200 if env and proposals file are readable).  
- Configure logging (access + errors) and basic alerting (e.g. 5xx rate, disk full).  
- Document deployment and rollback steps.

---

## 8. COMPLIANCE & LEGAL

| Area | Finding | Severity |
|------|---------|----------|
| **Privacy policy** | No link or content for privacy policy on landing or proposal page. | **High** |
| **Data protection** | PII collected (name, email, phone, company, signature). No consent checkbox, no notice that data is sent to sales@ and stored. | **High** |
| **POPIA / GDPR** | No explicit consent, no data subject rights (access, deletion) implemented, no DPA or processor terms in code. | **High** |
| **Cookies** | No cookie banner or policy. App may not set cookies; confirm and document. | Medium |
| **Terms** | No terms of use. | Low |

**Recommendations:**  
- Add privacy policy and link from landing and proposal footer.  
- Add short notice and consent (e.g. “By submitting you agree to our privacy policy and that we may contact you.”).  
- Implement and document how users can request access or deletion of their data.  
- Add cookie policy if any cookies are used.

---

## 9. ANALYTICS & BUSINESS METRICS

| Area | Finding | Severity |
|------|---------|----------|
| **Tracking** | No analytics (GA, Plausible, etc.) in index.html or Vue app. | Medium |
| **Events** | No events for “proposal opened”, “response submitted”, “accept” vs “decline”. | Medium |
| **Admin reporting** | No admin UI. Only proposals.json and email for responses. | Low |

**Recommendations:**  
- Add privacy-compliant analytics if needed; document in privacy policy.  
- Optionally add server-side logging of key actions (e.g. response submitted, outcome) for internal reporting.

---

## 10. EDGE CASES & FAILURE SCENARIOS

| Scenario | Current behaviour | Severity |
|----------|-------------------|----------|
| **Server crash** | No graceful degradation; no health check. | High |
| **SMTP down** | submit-response returns 500; user sees error. Response not stored; user can retry. No queue. | Medium |
| **proposals.json unwritable** | request-access/create-proposal file_put_contents can fail; 500 or silent overwrite. submit-response marks responded_at then write; if write fails, state inconsistent. | **High** |
| **Network drops** | User sees “Something went wrong” or success after timeout; no idempotency – retry could double-send email. | Medium |
| **PDF generation fails** | Caught; response email still sent; PDF emails skipped. User not informed that PDF was not attached. | Low |
| **Concurrent submit** | Two tabs submit same form; two emails and possibly double responded_at update; race on file write. | **Medium** |

**Recommendations:**  
- Use file locking for proposals.json and consider idempotency key for submit (e.g. client-generated UUID; server dedupes).  
- On SMTP failure, still persist “response received” state so user sees success and can be contacted later; queue PDF for retry.  
- Optionally show “PDF may take a moment to arrive” if PDF is sent asynchronously.

---

## 11. RELEASE READINESS CHECKLIST

### Critical (must fix before production)

- [x] **Add .gitignore** – exclude `.env`, `api/.env`, `api/proposals.json`, `vendor/`, `node_modules/`, `dist/`, and ensure secrets are never committed.
- [x] **Backup proposals.json** – automated daily (or per-deploy) backups with retention. Implemented: `api/backup-proposals.sh` (run via cron or deploy); README documents retention (default 30).
- [x] **Privacy and consent** – privacy policy and explicit consent (or clear notice) before submit; link on landing and proposal. Implemented: `PRIVACY.md` and `/privacy` page; consent checkbox and notice before submit in Proposal.vue; footer links on Landing and Proposal.

### High (should fix before production)

- [x] **Protect create-proposal.php** – require API key or admin auth so only your team can create proposals. Implemented: `X-API-Key` or `Authorization: Bearer` must match `SM_CREATE_PROPOSAL_SECRET`.
- [x] **Rate limiting** – on request-access and submit-response (and create-proposal) to prevent abuse and enumeration. Implemented: file-based rate limit per IP in `api/common.php` (10/min for request-access and submit-response, 5/min for create-proposal).
- [x] **File locking** – use `flock()` around every read-modify-write of proposals.json to prevent corruption. Implemented: `api_load_proposals(true/false)` and `api_save_proposals()` in `api/common.php`; all read-modify-write uses exclusive lock.
- [x] **Security headers** – X-Content-Type-Options, X-Frame-Options, and optionally CSP in production. Implemented: `api_security_headers()` (X-Content-Type-Options: nosniff, X-Frame-Options: DENY, Referrer-Policy) in all API scripts.
- [x] **HTTPS** – enforce in production (server/reverse proxy). Documented in README; no code change (server responsibility).
- [x] **Email format validation** – validate email with `filter_var(..., FILTER_VALIDATE_EMAIL)` in submit-response. Implemented in submit-response.php.
- [x] **Health check** – simple endpoint for monitoring/alerting. Implemented: `api/health.php` returns 200/503 and checks env and proposals file.
- [x] **PII and retention** – document and, if required, implement data retention and deletion (POPIA/GDPR). Implemented: PRIVACY.md and README section; deletion on request via sales@smartmacmane.co.za.

### Medium (fix soon after launch)

- [x] **Limit input sizes** – max length for name, company, rejection_reasons; max size for signature_data_url (e.g. 2 MB). Implemented: name 500, company 500, rejection_reasons 2000 chars; signature decoded max 2 MB in submit-response.php.
- [x] **Token format validation** – in get-proposal, reject invalid token format. Implemented: token must be 24 hex chars; 400 otherwise.
- [x] **Accessibility** – aria attributes, modal focus trap, skip link. Implemented: skip link in App.vue; aria-live for submit message; aria-modal and focus on Done in success modal; id="main-content" for skip target.
- [x] **Logging and monitoring** – request/error logs and basic alerting. Implemented: PHP error_log for failures; request log (method + path) in `api/config.php` → `api/logs/requests.log` for all endpoints using common.php.
- [x] **Malformed proposals.json** – handle gracefully (e.g. don’t overwrite; alert). Implemented: api_load_proposals returns null if JSON decode fails on non-empty file; endpoints return 503 and do not overwrite.

### Low (improvements)

- [x] **API documentation** – list endpoints, request/response format. Implemented: API reference table in README with method, path, body, response codes.
- [ ] **Analytics** – if needed, add with consent and document in privacy policy.
- [x] **Date validation** – server-side valid date for `date` field. Implemented: DateTime::createFromFormat('Y-m-d', $date) in submit-response.php; 400 if invalid.
- [x] **Retry button** – on submit failure. Implemented: "Try again" button shown when submit fails in Proposal.vue.

---

## 12. FINAL VERDICT

### NOT READY FOR PRODUCTION

**Reason:** Critical and high-severity issues must be addressed first:

1. **Secrets and .gitignore** – Risk of committing .env (SMTP credentials) and proposals.json is unacceptable for production.
2. **Data and reliability** – No backups and no file locking; high risk of data loss or corruption under load or concurrent use.
3. **Compliance** – No privacy policy or consent; PII is collected and processed without clear legal basis for production use.
4. **Security and abuse** – create-proposal is open; no rate limiting on sensitive endpoints.

### Path to “READY WITH WARNINGS”

- Implement all **Critical** and **High** items above.
- Then the system can be considered **READY WITH WARNINGS**, with the understanding that:
  - JSON-file storage and no DB will not scale to “thousands of users” without a migration plan.
  - Monitoring and runbooks should be in place for production support.

### Path to “READY FOR PRODUCTION” (world-class)

- Complete all Critical and High items.
- Add file locking and backups; then plan migration to a database.
- Add rate limiting, security headers, and input limits.
- Implement privacy policy, consent, and basic PII handling (retention/deletion).
- Add health check, logging, and alerting.
- Address Medium items (accessibility, token validation, logging).
- Document deployment, rollback, and incident response.
- Optionally add idempotency for submit and background PDF generation.

---

*End of audit.*
