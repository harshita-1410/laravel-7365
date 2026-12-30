# Online Course Management System - Milestone 3 (Laravel 10 + MySQL)

Student: Harshita Sisodiya | Enrollment No.: 92400527365

Works with PHP 8.1 or higher (Laragon default PHP is fine).
Covers: Laravel project structure, Database connectivity (MySQL), Models/migrations,
Blade templates, Forms & validation, and full Create/Read/Update/Delete.

## How to run (Laragon)
1. Laragon -> Start All
2. Create an empty database `course_db` (Laragon -> Database -> HeidiSQL)
3. Laragon Terminal:
   cd /d D:\laragon\www\Online_Course_Management_System
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan serve
4. Open http://127.0.0.1:8000

## Where things are
| Requirement | File |
|---|---|
| Database connectivity | `.env`, `config/database.php` |
| Model | `app/Models/Course.php` |
| Migration | `database/migrations/2026_11_01_000000_create_courses_table.php` |
| Seeder (sample data) | `database/seeders/CourseSeeder.php` |
| Routes | `routes/web.php` |
| CRUD logic | `app/Http/Controllers/CourseController.php` |
| Validation | `app/Http/Requests/CourseRequest.php` |
| Blade templates | `resources/views/layouts/app.blade.php`, `resources/views/courses/*.blade.php` |

## Admin login

Set `ADMIN_PASSWORD` in `.env`, then open `/login` to manage courses.
