# Seema Nidhi Limited — Fintech Web Application (Laravel 12)

A complete enterprise-grade web application for **Seema Nidhi Limited** (CIN: U64990UP2023PLN179877) — a Nidhi financial services company.

> **Generated for local XAMPP / dev environment.** You must run `composer install`, configure `.env`, run migrations & seeders, then `php artisan serve` (or use XAMPP's Apache + MySQL).

---

## 🚀 Quick Start (XAMPP / Local)

### Prerequisites
- PHP **8.2+** (PHP 8.3 recommended)
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.x (bundled with XAMPP)
- XAMPP (Apache + MySQL)

### Installation Steps

```bash
# 1. Copy this project into your XAMPP htdocs (or anywhere)
#    e.g., C:\xampp\htdocs\seema-nidhi-php

# 2. Install PHP dependencies
composer install

# 3. Install JS dependencies
npm install

# 4. Copy env file and generate app key
cp .env.example .env
php artisan key:generate

# 5. Create MySQL database "seema_nidhi" (via phpMyAdmin or CLI)
#    Update .env with your DB credentials

# 6. Run migrations and seeders (creates admin + demo data)
php artisan migrate --seed

# 7. Create symlink for storage (file uploads, PDFs)
php artisan storage:link

# 8. Build frontend assets (Tailwind CSS)
npm run build
# or for dev with hot-reload:
# npm run dev

# 9. Start the server
php artisan serve
# Visit: http://localhost:8000
```

### XAMPP-specific
- Put project under `C:\xampp\htdocs\seema-nidhi-php`
- Access via: `http://localhost/seema-nidhi-php/public/`
- Or set up a virtual host pointing to the `public/` directory (recommended).

---

## 🔐 Default Seeded Credentials

| Role | Mobile / Email | Password / MPIN |
|------|----------------|-----------------|
| **Super Admin** | admin@seemanidhi.com | `Admin@123` |
| **Loan Officer** | officer@seemanidhi.com | `Officer@123` |
| **Demo Customer** | 9999999999 | MPIN: `1234` |

> For customer login, use mobile **9999999999** → OTP `123456` (in dev mode OTPs are logged & flashed on screen) → MPIN `1234`.

---

## 📦 Modules Included

- ✅ Customer authentication (Mobile + OTP + MPIN, device binding, session mgmt)
- ✅ Customer dashboard with KPIs and quick actions
- ✅ Loan application (multi-step wizard with draft save/resume)
- ✅ Loan workflow: Draft → Submitted → KYC → Credit → Field → Video KYC → Approved → Offer → Acceptance → Agreement → Disbursement → Active → Closed
- ✅ Loan offer generation, agreement PDF (DomPDF)
- ✅ EMI schedule generation, payment tracking, penalty calc
- ✅ RD / FD / Savings account modules
- ✅ Admin panel (Super Admin / Admin / Officer / Auditor / Recovery Agent)
- ✅ Reports (collection, loan, FD, RD, defaulter) with PDF / Excel / CSV export
- ✅ Accounting (cash book, ledger, journal, P&L, trial balance)
- ✅ Notifications (SMS / WhatsApp / Email / In-app)
- ✅ Audit logs, activity tracking, RBAC
- ✅ Tailwind CSS + Alpine.js + Glassmorphism UI
- ✅ Dark mode support
- ✅ PWA-ready (manifest + service worker stubs)

---

## 🏗️ Project Structure

```
seema-nidhi-php/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/         # OTP, MPIN login
│   │   │   ├── Customer/     # Customer-facing
│   │   │   ├── Admin/        # Admin panel
│   │   │   └── Api/          # REST API endpoints
│   │   ├── Middleware/       # RBAC, audit logging
│   │   └── Requests/         # Form request validators
│   ├── Models/               # Eloquent models (User, LoanApplication, EMI, etc.)
│   ├── Services/             # Business logic (EmiCalculator, OtpService, etc.)
│   └── Providers/
├── config/                   # Laravel config files
├── database/
│   ├── migrations/           # MySQL schema
│   ├── seeders/              # Demo data
│   └── factories/
├── public/                   # Web root (point Apache here)
├── resources/
│   ├── views/                # Blade templates
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── customer/
│   │   ├── admin/
│   │   └── pdf/              # Loan agreement / FD certificate templates
│   ├── css/                  # Tailwind sources
│   └── js/                   # Alpine.js bootstrapping
├── routes/
│   ├── web.php
│   └── api.php
└── docs/                     # API docs, ER diagram, deployment guide
```

---

## 🔌 REST API

Base URL: `/api/v1`

### Auth
- `POST /api/v1/auth/send-otp` — send OTP to mobile
- `POST /api/v1/auth/verify-otp` — verify and return token
- `POST /api/v1/auth/set-mpin` — create MPIN
- `POST /api/v1/auth/login-mpin` — login with mobile + MPIN
- `POST /api/v1/auth/logout`

### Customer
- `GET /api/v1/me` — profile + dashboard summary
- `POST /api/v1/loans` — submit loan application
- `GET /api/v1/loans` — list my loans
- `GET /api/v1/loans/{id}` — loan detail
- `POST /api/v1/loans/{id}/accept-offer`
- `GET /api/v1/emi` — EMI schedule
- `POST /api/v1/emi/{id}/pay`
- `POST /api/v1/fd` — open FD
- `POST /api/v1/rd` — open RD
- `GET /api/v1/transactions`

### Admin
- `GET /api/v1/admin/dashboard`
- `GET /api/v1/admin/loans?status=pending`
- `POST /api/v1/admin/loans/{id}/approve`
- `POST /api/v1/admin/loans/{id}/reject`
- `POST /api/v1/admin/loans/{id}/disburse`

Full API docs in `docs/API.md`.

---

## 🛡️ Security

- ✅ CSRF protection (Laravel default)
- ✅ XSS protection (Blade escaping)
- ✅ SQL injection protection (Eloquent / prepared statements)
- ✅ Rate limiting on OTP & login
- ✅ Argon2id / bcrypt password hashing
- ✅ Encrypted MPIN storage
- ✅ Role-based access control
- ✅ Audit logs for every sensitive action
- ✅ Secure file uploads (mime/size validation)
- ✅ JWT/Sanctum tokens for API

---

## 📄 PDF Generation

Uses `barryvdh/laravel-dompdf` (declared in `composer.json`). Templates in `resources/views/pdf/`:
- `loan-agreement.blade.php`
- `fd-certificate.blade.php`
- `emi-schedule.blade.php`
- `statement.blade.php`

---

## 📨 SMS / WhatsApp Integration

Configured in `.env`:
```
SMS_PROVIDER=twilio       # or "log" for dev (just writes to laravel.log)
TWILIO_SID=
TWILIO_TOKEN=
TWILIO_FROM=
WHATSAPP_FROM=
```

`App\Services\OtpService` handles dev/prod switching.

---

## 🧪 Testing

```bash
php artisan test
```

PHPUnit suite covers auth, loan workflow, EMI calculations.

---

## 🚀 Deployment Notes

- Set `APP_ENV=production` and `APP_DEBUG=false`
- Run `php artisan config:cache route:cache view:cache`
- Use a process manager (Supervisor) for queues
- Serve via Nginx/Apache pointing to `public/`
- HTTPS mandatory in production
- Configure backups (`mysqldump` cron or Laravel Backup package)

See `docs/DEPLOYMENT.md` for full guide.

---

## ⚠️ Compliance Disclaimer

This software is a **technology platform** for managing Nidhi company operations. Before using in production:
- Ensure compliance with **MCA Nidhi Rules 2014**
- Follow **RBI** & local Nidhi guidelines
- Get legal review of loan agreements
- KYC/AML compliance is the operator's responsibility

---

## 📞 Support

For issues, refer to `docs/` folder or contact your development team.
