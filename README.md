# Presensi SDN 19 Kepahiang

Attendance system built for SDN 19 Kepahiang (an elementary school in Bengkulu, Indonesia). Teachers record student attendance per class, subject, and meeting, and staff download an attendance recap as PDF.

> This is the first version of the project. The improved version is [sistem-absensi](https://github.com/ivanjessiccaprihandana/sistem-absensi).

![Screenshot](docs/screenshot.png)

## Features

- **Master data (CRUD):** classes, subjects, students (name and class), and meetings (subject, class, date, meeting number).
- **Attendance input:** choose a class, subject, and meeting, then mark each student as *Hadir*, *Izin* or *Tidak Hadir*. Saving again updates the existing records.
- **Attendance recap** page with a **PDF download** (DomPDF). The download requires a signed-in user.
- **Login rate limiting:** the Filament login form allows 5 attempts per minute.

## Tech stack

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-2-FDAE4B)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)

- Laravel 10 and Filament 2 admin panel
- barryvdh/laravel-dompdf for PDF export
- MySQL (tests run on in-memory SQLite)

## Local installation

Requirements: PHP 8.1+ with the `intl` extension, Composer, Node.js and npm, and MySQL.

```bash
# 1. Clone
git clone https://github.com/ivanjessiccaprihandana/absensi-sdn-19-kepahiang.git
cd absensi-sdn-19-kepahiang

# 2. Install dependencies
composer install
npm install

# 3. Environment
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
# Create a MySQL database named absensi19 and set DB_USERNAME / DB_PASSWORD in .env

# 4. Database with demo users
php artisan migrate --seed

# 5. Build assets and run
npm run build
php artisan serve
```

Open http://localhost:8000/admin.

## Demo accounts

| Email | Password |
|---|---|
| `test@example.com` | `password` |
| `test2@example.com` | `password2` |

Created by `database/seeders/DatabaseSeeder.php`. There is no public registration: every account is a staff account. Change these passwords before deploying anywhere public.

## Running tests

```bash
php artisan test
```

## Project structure

```
app/
  Filament/Pages/          AttendancePage (input) and AttendanceRecapPage (recap)
  Filament/Resources/      Class, Subject, Student, Meeting
  Http/Controllers/        RekapPresensiController (PDF export)
  Models/                  Attendances, Classes, Meetings, Student, Subject, User
database/                  migrations and seeders
resources/views/           Filament page views and the PDF template
tests/Feature/             PDF access and login rate limiting tests
```

## Author

**Ivan Dhany Jessicca Prihandana** · [GitHub @ivanjessiccaprihandana](https://github.com/ivanjessiccaprihandana)
