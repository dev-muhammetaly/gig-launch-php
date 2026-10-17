# GigLaunch

A PHP and MySQL job-board project with separate areas for workers, employers and administrators.

Workers browse jobs and track applications. Employers post listings and review applicants. Administrators manage users, jobs and applications.

## Run locally with XAMPP

You need Apache, PHP 8 and MySQL.

1. Put the repository contents in `C:\xampp\htdocs\giglaunch\` on Windows, or the equivalent Apache document folder on your system.
2. Start Apache and MySQL.
3. Create a database named `giglaunch` and import `giglaunch.sql`.
4. Copy `config/db.sample.php` to `config/db.php` and set your local database credentials.
5. Open `http://localhost/giglaunch/`.

Keep the folder name `giglaunch` for the supplied local URL setup.

## Demo accounts

The SQL seed includes these accounts for local testing. Their password is `password`.

| Role | Email |
| --- | --- |
| Worker | worker@demo.com |
| Employer | employer@demo.com |
| Admin | admin@giglaunch.com |

These are sample accounts, not credentials to keep in a public deployment.

## Finding your way around

- `worker/` — browsing jobs and applying
- `employer/` — posting jobs and reviewing applications
- `admin/` — management pages
- `includes/` — shared layout and session/role helpers
- `config/` — database connection
- `assets/` — CSS and JavaScript

The app uses PHP sessions for sign-in and MySQL for its records. It is a local portfolio project; the presence of authentication does not mean it has had a production security audit.
