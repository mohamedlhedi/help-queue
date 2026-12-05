# Help Queue

A Laravel application to manage a classroom help queue.

## Installation

```bash
git clone https://github.com/mohamedlhedi/help-queue.git help-queue
cd help-queue
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

> The database file is not in Git. When `php artisan migrate` asks to create it, answer **yes**.
