# VillageConnect — Village Survey & Household Management Portal

A PHP and MySQL academic web application with an emerald-green, white and cream interface.

## Features
- Administrator sign-in with password hashing and session protection
- Dashboard statistics and latest household registrations
- Household registration, listing, search, editing and deletion
- Community survey response entry and review
- Household CSV export
- Responsive interface for desktop and mobile
- PDO prepared statements, output escaping and CSRF checks

## Requirements
- XAMPP (Apache, PHP 8+, MySQL/MariaDB)
- A modern browser

## Local installation
1. Copy the `02_VillageConnect` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/schema.sql`, and run it.
5. Open `http://localhost/02_VillageConnect/setup_admin.php`.
6. Create an administrator with a valid email and a password of at least 10 characters.
7. Immediately delete `setup_admin.php` after successful setup.
8. Open `http://localhost/02_VillageConnect/login.php` and sign in.

Default local database settings are in `config.php` (database `villageconnect`, user `root`, blank password). Change them to match your local MySQL setup.

## Important security notes
- Never publish real resident personal data in a classroom demo.
- Do not commit database credentials or `.env` files.
- Delete `setup_admin.php` after creating the first administrator.
- Before public deployment, configure HTTPS, secure session cookie settings, backups, access controls and production database credentials.
- Use fictional sample residents when capturing screenshots.

## Main pages
- `index.php` — dashboard
- `households.php` — household directory and CRUD
- `surveys.php` — survey response management
- `export.php` — CSV export
- `login.php` / `logout.php` — administrator authentication

## Academic experiment mapping
1. Responsive HTML/CSS interface: dashboard, directory, forms and responsive stylesheet.
2. JavaScript: responsive navigation and client-side browser validation are available through native form controls; server-side validation is also used. Extend with additional JS interactions if required by the instructor.
3. Git/GitHub: initialise a repository, commit the project, create a feature branch and merge it.
4. PHP + MySQL: PDO database connection, authentication, household CRUD and survey records.
5. Cloud deployment: deploy only to a PHP-compatible host with a reachable MySQL service. Vercel does not natively run conventional PHP applications; verify the selected host supports PHP before deployment.

## Database tables
- `admins`
- `households`
- `surveys`

## Evidence checklist
Capture real screenshots after testing:
- Homepage/dashboard
- Household registration form
- Household list with sample records
- Survey entry and response list
- phpMyAdmin tables / inserted records
- GitHub repository and commit history
- Live deployment after it is genuinely working
