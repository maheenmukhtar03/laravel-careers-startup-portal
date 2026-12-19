# Careers & Startup Proposals Portal

> Careers portal extended with a startup proposal pipeline

A second deployment of the careers portal for a technology company, extended so founders can submit startup proposals alongside regular job applications.

## Features

- Everything in the careers portal: profiles, job search, applications, referrals and HR back office
- 'For startups' section where founders submit proposals with supporting documents
- Cover-letter editing on applications
- City-specific job listings

## Tech stack

`PHP 8` · `Laravel 8` · `MySQL` · `Blade` · `Bootstrap` · `jQuery & AJAX` · `Spatie Permission`

## Getting started

```bash
git clone https://github.com/maheenmukhtar03/laravel-careers-startup-portal.git
cd laravel-careers-startup-portal
composer install
cp .env.example .env
php artisan key:generate
# create a MySQL database called careers_startup_portal and set DB_* in .env
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```

Scheduled jobs (reminders, syncs) run through the Laravel scheduler, so add the usual cron entry in production:

```
* * * * * php /path/to/project/artisan schedule:run >> /dev/null 2>&1
```

**Demo login** (from the seeder): `admin@example.com` / `admin123`

## Database

This repository contains the application code only. The production database schema is not included: the migrations here cover authentication, password resets and permissions, and the remaining tables were managed directly in MySQL. The Eloquent models in `app/Models` show the data structure and relationships.

## Author

Designed and developed by **Maheen Mukhtar**, Laravel / full-stack developer.
[LinkedIn](https://www.linkedin.com/in/maheen-mukhtar-745627236) · [Portfolio](https://maheenmukhtar03.github.io)
