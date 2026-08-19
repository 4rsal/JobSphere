# JobSphere 🌐

A full-stack job portal web application built with Laravel — connecting employers with job seekers through a clean, role-based platform.

## Overview

JobSphere allows employers to post and manage job listings, while job seekers can browse, search, filter, and apply to jobs with a resume and cover letter. An admin panel oversees users and job postings across the platform. The project also exposes a token-authenticated REST API for programmatic access.

## Features

- **Role-based authentication** — Employer, Job Seeker, and Admin roles with separate permissions
- **Job management** — Employers can create, edit, close, and delete job listings
- **Search & filters** — Search by keyword/location, filter by category and job type
- **Applications** — Seekers apply with a cover letter and resume upload; employers review and update application status (pending, shortlisted, rejected, hired)
- **Admin dashboard** — Platform-wide stats, user management, and job moderation
- **REST API** — Token-based (Laravel Sanctum) endpoints for registration, login, and job CRUD
- **Responsive UI** — Built with Tailwind CSS, custom design system (navy & emerald theme)

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Auth:** Laravel Breeze (web), Laravel Sanctum (API)
- **Tools:** XAMPP, Composer, Vite

## Database Structure

- `users` — includes role (admin/employer/seeker), company_name, phone
- `categories` — job categories
- `job_listings` — job posts linked to employer and category
- `applications` — seeker applications linked to job listings, with status tracking

## Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- MySQL
- Node.js & npm

### Installation

```bash
git clone https://github.com/4rsal/JobSphere.git
cd JobSphere
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Update your `.env` with your database credentials, then:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Visit `http://127.0.0.1:8000`

### Creating an Admin Account

```bash
php artisan tinker
```
```php
\App\Models\User::create(['name' => 'Admin', 'email' => 'admin@jobsphere.com', 'password' => bcrypt('password123'), 'role' => 'admin']);
```

## API Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/register` | Register a new user | No |
| POST | `/api/login` | Login and receive token | No |
| GET | `/api/jobs` | List open jobs (search/filter) | No |
| GET | `/api/jobs/{id}` | Get job details | No |
| POST | `/api/jobs` | Create a job listing | Employer |
| PUT | `/api/jobs/{id}` | Update a job listing | Employer (owner) |
| DELETE | `/api/jobs/{id}` | Delete a job listing | Employer (owner) |
| GET | `/api/my-jobs` | List authenticated employer's jobs | Employer |
| GET | `/api/me` | Get authenticated user | Yes |
| POST | `/api/logout` | Revoke current token | Yes |

## License

This project is open-sourced for portfolio and educational purposes.
