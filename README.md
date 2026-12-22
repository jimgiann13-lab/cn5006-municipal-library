# Municipal Library Web Application (CN5006 - Part A)

**Student:** Dimitrios Marios Giannitsis  
**Student ID:** 3233705  

## Overview
A responsive, bilingual (GR/EN) web application for a Municipal Library built with PHP, MySQL/MariaDB, HTML5, CSS3, and JavaScript. Part A implements the public informational website, database schema, secure user authentication, and Role-Based Access Control (RBAC).

## Key Features
- **Public Homepage (`index.php`):** Library information, bilingual support (GR/EN), filterable events (`js/events.js`), contact form, and an interactive Leaflet.js map (`js/map.js`).
- **Database (`database/municipal_library.sql`):** 6 relational tables (`roles`, `users`, `books`, `reservations`, `loans`, `registration_codes`) connected via PDO and prepared statements (`classes/Database.php`).
- **Registration & Security (`register.php`, `login.php`):** Client-side and server-side validation, single-use registration codes bound to specific emails and roles, and salted password hashing (`password_hash()` / `password_verify()`).
- **Role-Based Access Control (RBAC):** Separate dashboards and protected pages for **Members** (`member_page.php`) and **Librarians** (`librarian_page.php`) with `HTTP 403 Forbidden` protection against unauthorized access.

## Local Setup
1. Place the project folder in your local PHP server root (e.g., ServBay).
2. Create a database named `municipal_library` in phpMyAdmin and import `database/municipal_library.sql`.
3. Update database credentials in `classes/Database.php` if needed.
4. Open the application in your browser.

## Demo Registration Codes
- **Member:** `MEMB-2026-002` (Email: `demo.member@test.gr`)
- **Librarian:** `LIBR-2026-002` (Email: `demo.librarian@test.gr`)
