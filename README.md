# Campus Events

**Student:** Ahmad Ibrahim El Mufti

A small notice board for events at LIMU. It shows what is on, when, where and how many seats there are. Built with Laravel 13, Blade and SQLite.

## What it does

- List events, nearest date first, and filter them by category
- View, add, edit and delete events
- Add, rename and delete categories (a category that has events cannot be deleted)

There is no login: anyone can use every page.

## How to run it

You need PHP 8.3 or newer, Composer and Git. npm is not needed. In PowerShell:

```powershell
git clone https://github.com/ahm4dmufti/campus-events-ahmadelmufti.git
cd campus-events-ahmadelmufti
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

If `migrate` asks to create the SQLite database, answer **yes**. Then open http://127.0.0.1:8000.

## Screenshots

### Events list

![Events list](screenshots/events-list.png)

### Event form

![Event form](screenshots/event-form.png)
