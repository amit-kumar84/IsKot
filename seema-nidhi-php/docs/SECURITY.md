# Security Documentation

## 1. Authentication
- Customer: mobile + OTP (5 min expiry, 5 attempt max) → MPIN (Argon2id hashed).
- Staff/admin: email + password (bcrypt hashed).
- API: Laravel Sanctum bearer tokens.

## 2. Authorization (RBAC)
Roles: `customer`, `admin`, `manager`, `officer`, `auditor`, `recovery`.
Enforced via `EnsureRole` middleware on every route group.

## 3. CSRF
Laravel's `VerifyCsrfToken` middleware on all stateful web routes.

## 4. XSS
- Blade auto-escapes `{{ $var }}`. Only use `{!! !!}` for trusted HTML.
- Sanctum CSRF tokens on AJAX (`X-CSRF-TOKEN` header).

## 5. SQL Injection
All queries via Eloquent / Query Builder which uses PDO prepared statements.

## 6. Rate Limiting
- OTP: 5 / 5 min per mobile.
- Login: 5 / min per IP.
- API: 60 / min per IP+token (configure in `app/Http/Kernel.php`).

## 7. Encryption
- Sensitive fields can be wrapped with Laravel's `Crypt::encryptString` / `decryptString`.
- Aadhaar / PAN are stored as plain in DB by default — recommend enabling `encrypted` cast in production:
```php
protected $casts = ['aadhaar_number' => 'encrypted', 'pan_number' => 'encrypted'];
```

## 8. File Uploads
- Mime type + size validation in every controller.
- Files stored outside `public/` (in `storage/app/public/...`), served via symlink.
- Filenames are random; no user-supplied names.

## 9. Audit Logs
- `audit_logs` records every POST/PUT/DELETE with user, IP, UA.
- `login_history` records every login attempt.
- `loan_applications.workflow_history` JSON tracks every status change.

## 10. PCI / Banking Compliance Notes
- This system stores KYC data; for production deployment in India, ensure compliance with:
  - **Nidhi Rules 2014** (Ministry of Corporate Affairs)
  - **RBI guidelines** for NBFC-like operations
  - **DPDP Act 2023** (Digital Personal Data Protection)
- Get legal review on loan agreement template (in `resources/views/pdf/loan-agreement.blade.php`).

## 11. Headers
Add via Nginx:
```
add_header X-Frame-Options "SAMEORIGIN";
add_header X-Content-Type-Options "nosniff";
add_header X-XSS-Protection "1; mode=block";
add_header Referrer-Policy "no-referrer-when-downgrade";
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains";
```

## 12. Data Retention
- OTPs older than 1 day should be purged. Schedule:
```php
Schedule::command('model:prune')->daily();
```

## 13. Two-Factor (future enhancement)
For admin accounts, add TOTP-based 2FA using `pragmarx/google2fa-laravel`.
