# Saudi Events — Event Booking System

A web-based event booking system built with **PHP and MySQL** that lets users browse events, book tickets, and receive a booking confirmation, while administrators manage events through a dedicated dashboard. Event operations are handled through **MySQL stored procedures**, and the application runs on a local **XAMPP** server. Developed as a team project with a classmate.

## Features

- Browse event information and filter events by city.
- Sign in with a server-side PHP session; passwords use PHP's password hashing API.
- Book 1–4 tickets, with the account and total price determined by the server.
- View and print booking confirmations; only the booking owner or an administrator can access them.
- Add, edit, and delete events through an administrator dashboard.
- See event counts, booking counts, and total demo booking value from the database.
- Protect state-changing requests with CSRF tokens and server-side role checks.

This is an **educational demo**, not a live ticketing or payment service. Event dates and prices are sample data. No card details or payments are collected. Booking value is not payment revenue. Events with bookings cannot be deleted, preserving existing booking records.

## Screenshots

![Event browsing](docs/screenshots/events.jpg)
![Administrator dashboard](docs/screenshots/admin.jpg)
![Printable booking confirmation](docs/screenshots/ticket.jpg)

## Technology and architecture

| Layer | Implementation |
| --- | --- |
| Interface | HTML, CSS, JavaScript, Bootstrap 5.3 |
| Application | PHP 8.2+, PHP sessions, shared request and CSRF helpers |
| Business rules | `event_bl.php` validates event data |
| Data access | `event_dalnew.php` uses PDO prepared calls |
| Database | MySQL / MariaDB, relational keys and stored procedures |
| Local environment | XAMPP (Apache, PHP, MariaDB) and phpMyAdmin |

Event CRUD uses `get_events`, `add_event`, `update_event`, and `delete_event`. Authentication and bookings use PDO prepared statements. Pages call the shared application layer directly; no second device, fixed IP address, or internal HTTP calls are required. Prices use whole SAR amounts, matching the database schema.

## Run locally with XAMPP

Tested with PHP **8.2.12** and MariaDB **10.4.32**. Enable PHP's `pdo_mysql` extension.

1. Clone or download this repository into `C:\xampp\htdocs\Events`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open phpMyAdmin and create a new, empty database named `event_system` with `utf8mb4` encoding.
4. Import **`event_system.sql`**. It contains tables, sample events, hashed demo accounts, and the four stored procedures. Import once into an empty database; do not overwrite an existing database.
5. Copy `db.example.php` to `db.php`. Set the connection values for your local database. Defaults are `127.0.0.1:3306`, database `event_system`, user `root`, and an empty password for local XAMPP. Keep `db.php` private; it is ignored by Git.
6. Open **http://localhost/Events/**. A different folder name also works because application links are relative.

Connection values can also be supplied through `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` environment variables. Configure PHP's `session.save_path` to a writable directory outside the web root. Bootstrap is loaded from a CDN and needs internet access for styling and interactive components.

### Demo accounts — local testing only

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@example.test` | `DemoAdmin!2026` |
| Customer | `user@example.test` | `DemoUser!2026` |

These are intentionally public demo credentials. Remove or replace demo accounts before any hosted deployment. Seed accounts are fictional, and the password column contains hashes rather than plaintext passwords.

### Existing local database

Back up your database first. If you already use the earlier schema and plaintext password records, do **not** reimport the seed. Update `db.php` to the PDO configuration, then run:

```powershell
C:\xampp\php\php.exe scripts\migrate_passwords.php
```

This CLI-only migration widens the password column and hashes existing plaintext passwords with `password_hash`. It preserves existing hashes and is safe to rerun. Login only uses `password_verify`; it never falls back to plaintext comparisons. Existing accounts retain their passwords after migration, so replace weak passwords separately.

## Repository map

```text
assets/                     Images and frontend scripts
docs/screenshots/           Screenshots from the working demo
scripts/migrate_passwords.php  Existing-database password migration
tests/integration.py        HTTP integration and security regression checks
bootstrap.php               Sessions, database access, CSRF and authorization
User.php / Booking.php      Authentication and booking data access
event_bl.php                Event validation and business rules
event_dalnew.php            PDO stored-procedure calls
index.html                  Home page
Events.php / details.php    Event listing and booking form
Admin.php / edit_event.php  Administrator pages
*_event.php / *_event_api.php  Protected event mutations
login-new.php / login_process.php / login-api.php  Login flows
session.php / logout.php    Session status and logout
booking_process.php         Server-validated bookings
confirmation.php / PrintTicket.php  Authorized printable tickets
get_events.php / get_booking.php    Read endpoints
db.example.php              Copyable connection configuration
event_system.sql            Canonical fresh-database seed
```

### API usage

Keep the session cookie returned by `GET session.php`. Send its `csrf_token` as `X-CSRF-Token` when posting JSON email/password credentials to `login-api.php`. Login rotates the session ID and returns a new CSRF token. Event mutation endpoints accept form-encoded POST data and `csrf_token` (or the header), and require an administrator session. `get_events.php` is public; `get_booking.php?booking_id=...` requires the owner or an administrator. Login does not issue bearer tokens.

## Validation

Run syntax checks and the integration suite against a **disposable** database imported from the canonical seed. The suite creates bookings and test events; never point it at a personal or production database.

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { C:\xampp\php\php.exe -l $_.FullName }
# With the demo running against the disposable database:
python tests\integration.py http://localhost/Events
```

Checks cover forged admin URLs, anonymous/customer access, hashed-password login, session rotation, CSRF, invalid quantities, server-calculated prices and ownership, printable tickets, stored-procedure CRUD, output escaping, booked-event deletion, safe redirects, and logout. Browser checks also cover city filtering and completing a booking.

## Team contribution

Developed collaboratively by **Doaa and her classmate Fai**. Both teammates worked together across the project, including interface development, PHP application logic, database and stored-procedure implementation, integration, and testing. Responsibilities were shared rather than divided into exclusive components.

## Scope and next steps

The demo has no payment gateway, capacity tracking, cancellation workflow, password reset, account registration, or user-management dashboard. Before production use, add login rate limiting, operational monitoring, backups, deployment-specific HTTPS/cookie configuration, and a full security review. Apache's `.htaccess` blocks direct access to source helpers, database dumps and development scripts; configure equivalent rules for other servers. The PHP development server is for local testing only.
