# GigLaunch — Setup Guide for XAMPP

## Project Overview
GigLaunch is a PHP/MySQL job board platform with three user roles:
- **Worker** — browse & apply for jobs
- **Employer** — post jobs & manage applications
- **Admin** — full system oversight

---

## Step 1 — Install XAMPP
Download and install XAMPP from https://www.apachefriends.org
- Tested on XAMPP 8.x (PHP 8.0+)
- Start **Apache** and **MySQL** from the XAMPP Control Panel

---

## Step 2 — Place Project Files
1. Extract `giglaunch.zip`
2. Copy the `giglaunch/` folder into:
   ```
   C:\xampp\htdocs\giglaunch\       (Windows)
   /Applications/XAMPP/htdocs/giglaunch/  (Mac)
   /opt/lampp/htdocs/giglaunch/     (Linux)
   ```

---

## Step 3 — Create the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** in the left sidebar
3. Create a database named `giglaunch`
4. Click the `giglaunch` database, then click the **SQL** tab
5. Open `giglaunch/giglaunch.sql` in a text editor, copy all contents
6. Paste into the SQL tab and click **Go**

This creates all tables and inserts sample data including demo accounts.

---

## Step 4 — Configure Database Connection
Open `giglaunch/config/db.php` and verify these settings match your XAMPP setup:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // XAMPP default is empty
define('DB_NAME', 'giglaunch');
```

---

## Step 5 — Access the Application
Open your browser and go to:
```
http://localhost/giglaunch/
```

---

## Demo Accounts
All demo accounts use the password: **password**

| Role     | Email                 | Password |
|----------|-----------------------|----------|
| Admin    | admin@giglaunch.com   | password |
| Employer | employer@demo.com     | password |
| Worker   | worker@demo.com       | password |

---

## File Structure
```
giglaunch/
├── config/
│   └── db.php                  ← Database connection
├── includes/
│   ├── auth.php                ← Session & role helpers
│   ├── header.php              ← Global navbar + HTML head
│   └── footer.php              ← Global footer
├── worker/
│   ├── dashboard.php           ← Worker home
│   ├── jobs.php                ← Browse all jobs
│   ├── job-details.php         ← View single job
│   ├── apply.php               ← Submit application
│   └── my-applications.php     ← Track applications
├── employer/
│   ├── dashboard.php           ← Employer home
│   ├── post-job.php            ← Create new job
│   ├── my-jobs.php             ← List & delete jobs
│   └── applications.php        ← View & update applications
├── admin/
│   ├── dashboard.php           ← System overview
│   ├── manage-users.php        ← List & delete users
│   ├── manage-jobs.php         ← List & delete jobs
│   └── manage-applications.php ← View & delete applications
├── assets/
│   ├── css/style.css           ← All styling
│   └── js/main.js              ← Client-side JS
├── index.php                   ← Public landing page
├── register.php                ← Registration form
├── login.php                   ← Login form
├── logout.php                  ← Session destroy & redirect
└── giglaunch.sql               ← Database schema + seed data
```

---

## Security Features
- Passwords hashed with `password_hash()` (bcrypt)
- Password verification with `password_verify()`
- All DB queries use **MySQLi prepared statements** (SQL injection safe)
- All output uses `htmlspecialchars()` (XSS safe)
- Role-based access via PHP sessions (`$_SESSION['role']`)
- Session ID regenerated on login (`session_regenerate_id(true)`)
- Admin cannot delete own account

---

## Changing the Admin Password
After first login, you can update via phpMyAdmin:
```sql
UPDATE users
SET password = '$2y$10$NEW_HASH_HERE'
WHERE email = 'admin@giglaunch.com';
```
Or add a "Change Password" page using `password_hash()`.

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| White page / errors | Enable PHP errors: add `ini_set('display_errors', 1);` to db.php temporarily |
| Database connection failed | Check DB_USER/DB_PASS in config/db.php |
| Pages redirect to login | Clear browser cookies/session |
| CSS not loading | Check the giglaunch folder name matches exactly (lowercase) |
| Base URL wrong | Check that folder is named `giglaunch` exactly |
