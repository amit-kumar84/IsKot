# Seema Nidhi — Deployment Guide

## Production Server Requirements

- Ubuntu 22.04 / RHEL 9 / Debian 12
- PHP 8.2+ with extensions: `fileinfo`, `pdo_mysql`, `mbstring`, `bcmath`, `gd`, `xml`, `zip`, `curl`, `openssl`, `tokenizer`
- MySQL 8.x
- Nginx (preferred) or Apache 2.4
- Composer 2
- Node.js 18+
- Redis (optional, for queues + cache)
- Supervisor (for queue workers)
- SSL certificate (Let's Encrypt)

## Step 1: Server provisioning

```bash
sudo apt update && sudo apt install -y nginx mysql-server redis-server supervisor \
    php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml \
    php8.2-bcmath php8.2-gd php8.2-curl php8.2-zip php8.2-redis
```

## Step 2: Deploy code

```bash
cd /var/www
sudo git clone <your-repo-url> seema-nidhi
cd seema-nidhi
sudo chown -R www-data:www-data .
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

## Step 3: Configure env

```bash
cp .env.example .env
nano .env
# Set APP_ENV=production, APP_DEBUG=false
# Update DB_*, SMS_PROVIDER=twilio, TWILIO_*, MAIL_* etc.
php artisan key:generate
php artisan storage:link
```

## Step 4: Database

```bash
mysql -u root -p -e "CREATE DATABASE seema_nidhi CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --force
php artisan db:seed --force      # ONLY if you want demo data
```

## Step 5: Nginx config

`/etc/nginx/sites-available/seema-nidhi`:
```nginx
server {
    listen 80;
    server_name seemanidhi.com www.seemanidhi.com;
    root /var/www/seema-nidhi/public;
    index index.php;

    client_max_body_size 32M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "no-referrer-when-downgrade";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    location ~ /\.ht { deny all; }
}
```

Enable + reload:
```bash
sudo ln -s /etc/nginx/sites-available/seema-nidhi /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

## Step 6: HTTPS via Let's Encrypt

```bash
sudo snap install --classic certbot
sudo certbot --nginx -d seemanidhi.com -d www.seemanidhi.com
```

## Step 7: Optimisations

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

## Step 8: Queue worker (Supervisor)

`/etc/supervisor/conf.d/seema-worker.conf`:
```
[program:seema-worker]
command=php /var/www/seema-nidhi/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
numprocs=2
stdout_logfile=/var/log/seema-worker.log
```

```bash
sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl start seema-worker:*
```

## Step 9: Cron (for scheduled tasks)

```bash
crontab -e -u www-data
# Add:
* * * * * cd /var/www/seema-nidhi && php artisan schedule:run >> /dev/null 2>&1
```

## Step 10: Backups

`/etc/cron.daily/seema-backup`:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d)
mysqldump -u root seema_nidhi | gzip > /var/backups/seema_$DATE.sql.gz
find /var/backups -name "seema_*.sql.gz" -mtime +30 -delete
```

## Security Checklist

- [ ] `APP_DEBUG=false`, `APP_ENV=production`
- [ ] Strong `APP_KEY` generated
- [ ] HTTPS enforced (302 redirect from HTTP)
- [ ] DB user has least privileges
- [ ] Firewall: only 80, 443, 22 (key-based SSH only)
- [ ] Fail2ban configured
- [ ] Storage folder writable but not web-accessible
- [ ] PHP `display_errors=Off` in production
- [ ] Regular backups verified
