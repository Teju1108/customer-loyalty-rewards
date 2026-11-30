# Customer Loyalty Rewards System

A PHP/MySQL loyalty portal for product-box code collection and rewards redemption.

## Features
- Customer signup/login, profile, points dashboard and activity history.
- One-time product code redemption using row locking and transaction handling.
- Admin dashboard, customer blocking, products, bulk code generation, rewards, logs and CSV exports.
- PDO prepared statements, CSRF tokens, password hashing, sessions and output escaping.

## Requirements
XAMPP (Apache, PHP 8+, MySQL), browser, phpMyAdmin.

## Install on Windows/XAMPP
1. Extract the ZIP to `C:\xampp\htdocs\customer-loyalty-rewards` (folder must contain `index.php`).
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql` from the project folder using Import tab (or run SQL contents). It creates `loyalty_rewards`.
5. Default database connection is root with blank password. If your MySQL credentials differ, update `config/database.php`.
6. Open `http://localhost/customer-loyalty-rewards/`. Customer signup is at `auth/register.php`.
7. Admin login: `http://localhost/customer-loyalty-rewards/auth/admin_login.php` — **admin@loyalty.local / Admin@123**.
8. Add product(s), then generate codes. Give codes to customers; test with customer account.

## Troubleshooting
- Apache/MySQL not starting: resolve XAMPP port conflict or use XAMPP's logs.
- Database connection error: verify MySQL is running, database imported and credentials in config.
- 404: confirm the folder name and location under `htdocs`.
- Reset admin password in database using a PHP-generated `password_hash()`.
- External Bootstrap and Font Awesome CDNs require internet access; basic styling remains available locally.

**Security note:** Change default admin credentials before deployment. This starter is intended for local demonstration; harden deployment, audit roles, rate limiting, password reset and HTTPS before public hosting.

## Assignment 2 repository checklist
- `ASSUMPTIONS.md`: decisions made where requirements were incomplete.
- `AI_LOG.md`: verify/edit the prompt log and add two real AI mistakes with detection and corrections.
- `ARCHITECTURE.md`: stack, data model and diagram.
- `TESTING.md`: record actual test results, not just expected results.
- `.env.example`: placeholders only.
- `.gitignore`: avoid uploading local secrets.
- `GITHUB_GUIDE.md`: steps to publish and make meaningful commits.

The assignment requires a public GitHub repository. Add your repository URL when available.
