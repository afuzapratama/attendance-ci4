# CI4 Attendance Scaffold (MySQL + Bootstrap + SweetAlert2)

A simple attendance system for schools, built on **CodeIgniter 4**, **MySQL**, **Bootstrap**, and **SweetAlert2**.

## Features
- Login (session-based) using `users` table (simple, no email verification).
- Manage Classes, Students, and Subjects.
- Link Subjects to Classes.
- **Bulk import/export Students via CSV**.
- Attendance per **(Date + Class + Subject)** with **checkbox** (mutually exclusive) statuses:
  - **H** = Hadir / Present
  - **I** = Izin / Permission
  - **S** = Sakit / Sick
  - **A** = Alpa / Absent
- Auto-save on checkbox toggle via `fetch()` + SweetAlert2 toast.
- CSRF-protected AJAX (token auto-refreshed in page).

## Quick Start
```bash
# 1) Create a fresh CI4 project
composer create-project codeigniter4/appstarter attendance-ci4
cd attendance-ci4

# 2) Extract this scaffold (unzip) into the root of your CI4 project (overwrite files if asked).
unzip ../ci4-attendance-scaffold.zip -d .

# 3) Configure .env (copy from provided .env.example if needed)
cp .env.example .env
# Edit DB settings & app.baseURL in .env

# 4) Migrate + seed
php spark migrate --seed CreateAdminSeeder

# 5) Run
php spark serve
```

## Default Admin Login
- **Username:** `admin`
- **Password:** `admin123`

> For production, change the password immediately.

## CSV Import/Export (Students)
- Export template or current list from **Students > Export CSV**.
- Import via **Students > Import CSV** (columns: `name, nis, class_id`).

## CSRF with AJAX
- This scaffold sets `csrfRegenerate` to `false` in `app/Config/Security.php` to avoid token mismatch on rapid checkbox changes.
- A meta tag with the token is updated after each successful save.

## Routing
- Public: `/login`
- Authenticated group: `/`, `/classes`, `/students`, `/subjects`, `/attendance`
- AJAX save endpoint: `POST /attendance/save`

## Folder Highlights
- `app/Controllers/*` — Main controllers
- `app/Models/*` — Models for tables
- `app/Views/*` — Bootstrap views
- `app/Database/Migrations/*` — Migrations
- `app/Database/Seeds/*` — Seeders
- `app/Filters/AuthFilter.php` — Simple auth filter
- `public/assets/js/attendance.js` — Auto-save JS logic
