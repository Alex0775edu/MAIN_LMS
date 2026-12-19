# Dhurandhar LMS — PHP + MySQL

A full learning management system with student, instructor and admin dashboards: courses, enrollments, quizzes, assignments, certificates, payments, blog/CMS and reporting.

Built with PHP 8, MySQL (mysqli), Bootstrap 5 and vanilla JavaScript.

## Features

**Students** — browse courses, enroll, continue learning, take quizzes, download certificates, wishlist, bookmarks, leaderboard, profile.

**Instructors** — course builder and curriculum manager, resources and content upload, assignments, quizzes, earnings, students, announcements, calendar, analytics.

**Admins** — users and staff management, roles and permissions, course categories, enrollments, payments, transactions, coupons, subscriptions, reports and analytics, blog/CMS, media library, email templates, SMTP settings, announcements, notifications, support tickets, audit logs, activity logs, backup and restore, maintenance mode.

## Tech stack

| Layer | Technology |
| --- | --- |
| Server | PHP 8 (mysqli, `password_hash`) |
| Database | MySQL / MariaDB |
| Front end | HTML5, CSS3, Bootstrap 5, Chart.js |
| Auth | Session-based, role-based access control |

## Run locally

Requires PHP 8+ with the `mysqli` extension and a MySQL/MariaDB server.

```bash
git clone https://github.com/Alex0775edu/MAIN_LMS.git
cd MAIN_LMS

# 1. Create the config from the template and fill in your database details
cp config.example.php config.php
#    edit config.php: LMS_DB_HOST, LMS_DB_USER, LMS_DB_PASS, LMS_DB_NAME

# 2. Create an empty database, then start PHP
php -S localhost:8000
```

Open <http://localhost:8000>. `includes/schema.php` creates and upgrades the tables on the first request, so no manual SQL import is needed.

## Database credentials

`config.php` is gitignored and must never be committed. `connection.php` loads it and stops with a clear message if it is missing. Use `config.example.php` as the template.

## Deployment note

This is a PHP application and needs a host that runs PHP with MySQL. A static or serverless-static deployment only serves the source files, not a working site.

## Project structure

```
MAIN_LMS/
├── admin/          # Admin panel modules
├── instructor/     # Instructor dashboard modules
├── auth/           # Login, registration, password reset
├── includes/       # db.php, schema.php (table bootstrap)
├── assets/, css/, js/
├── connection.php  # Loads config.php and opens the DB connection
├── config.example.php
└── *.php           # Public pages: courses, blog, pricing, certificates ...
```

---

## Author

**Aditya Kumar** — Computer Science student and founder of SkillSum Innovations.

- GitHub: [@Alex0775edu](https://github.com/Alex0775edu)
- LinkedIn: [aditya-kumar-cse](https://www.linkedin.com/in/aditya-kumar-cse/)
- Email: aaditya0775@gmail.com
- Website: [skillsum.in](https://skillsum.in)
