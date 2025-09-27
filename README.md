# ProjectMgr Backend

## Setup
```bash
composer install
cp .env.example .env
# set DB + QUEUE_CONNECTION=database, MAIL_MAILER=log
php artisan key:generate
php artisan migrate --seed
php artisan serve
