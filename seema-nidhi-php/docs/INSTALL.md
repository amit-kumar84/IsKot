# Seema Nidhi Limited — Local XAMPP Installation Guide

This guide walks you through running the project on **Windows + XAMPP** (also works on Mac/Linux with appropriate paths).

## 1. Prerequisites

- **XAMPP** with PHP 8.2+ → https://www.apachefriends.org/
- **Composer 2.x** → https://getcomposer.org/
- **Node.js 18+ & npm**  → https://nodejs.org/
- **Git** (optional)

Verify versions:
```bash
php -v       # Should show 8.2 or above
composer -V
node -v
```

## 2. Place project in XAMPP

Copy the entire `seema-nidhi-php` folder to:
```
C:\xampp\htdocs\seema-nidhi-php
```

## 3. Install dependencies

Open a terminal inside the project folder:
```bash
cd C:\xampp\htdocs\seema-nidhi-php
composer install
npm install
```

If `composer install` fails on PHP extensions, enable the following in `C:\xampp\php\php.ini`:
- `extension=fileinfo`
- `extension=gd`
- `extension=mbstring`
- `extension=openssl`
- `extension=pdo_mysql`
- `extension=zip`
- `extension=curl`

Then restart Apache from the XAMPP Control Panel.

## 4. Create the database

Open phpMyAdmin (http://localhost/phpmyadmin) and create a new database:
```
Name: seema_nidhi
Collation: utf8mb4_unicode_ci
```

## 5. Configure environment

```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env` and verify these lines:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seema_nidhi
DB_USERNAME=root
DB_PASSWORD=
```
(Leave password empty for default XAMPP MySQL).

## 6. Run migrations + seed demo data

```bash
php artisan migrate --seed
php artisan storage:link
```

You should see all tables created and these accounts:

| Role | Login | Credential |
|------|-------|------------|
| Admin    | admin@seemanidhi.com   | Admin@123 |
| Officer  | officer@seemanidhi.com | Officer@123 |
| Customer | 9999999999             | OTP `123456` → MPIN `1234` |

## 7. Build frontend assets

```bash
npm run build
```

Or for live development:
```bash
npm run dev
```
(keep this terminal open while developing)

## 8. Run the app

### Option A — Laravel built-in server (recommended for dev):
```bash
php artisan serve
```
Open **http://localhost:8000**

### Option B — Through Apache (XAMPP):
- Start Apache + MySQL from XAMPP Control Panel
- Open **http://localhost/seema-nidhi-php/public/**

### Option C — Virtual host (cleanest):
1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:
   ```apache
   <VirtualHost *:80>
       ServerName seema.local
       DocumentRoot "C:/xampp/htdocs/seema-nidhi-php/public"
       <Directory "C:/xampp/htdocs/seema-nidhi-php/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
2. Add to `C:\Windows\System32\drivers\etc\hosts`:
   ```
   127.0.0.1 seema.local
   ```
3. Restart Apache. Open **http://seema.local**

## 9. Common Issues

### "404 Not Found" on routes other than `/`
- Ensure `mod_rewrite` is enabled in Apache (it is by default in XAMPP).
- Open `httpd.conf` and verify the line `LoadModule rewrite_module modules/mod_rewrite.so` is uncommented.

### "Class XXX not found"
```bash
composer dump-autoload
```

### "SQLSTATE[HY000] [1045] Access denied"
Update `DB_PASSWORD` in `.env` to match your MySQL root password.

### Tailwind styles missing
Make sure you ran `npm run build` and that `public/build/` folder exists.

## 10. Test the app

1. Open the home page
2. Click **Login** → Enter `9999999999` → Use OTP `123456` → MPIN `1234`
3. Explore the customer dashboard, apply for a loan
4. Logout and visit `/admin/login` with `admin@seemanidhi.com / Admin@123`
5. Review and approve the application

Enjoy 🚀
