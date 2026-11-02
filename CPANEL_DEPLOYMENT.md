# Bogura — Local PC & cPanel Deployment Guide

This project is pre-configured with **Universal Dual-Environment Compatibility**, meaning the exact same script and repository can run seamlessly on both your **Local PC (XAMPP / Artisan)** and **cPanel Shared/VPS Hosting**.

---

## 🚀 Running on Local PC

### Method 1: Using PHP Artisan (Fastest)
1. Open PowerShell or Command Prompt in the project folder (`d:\xampp\htdocs\Bogura`):
   ```bash
   php artisan serve
   ```
2. Open your browser at:
   ```
   http://127.0.0.1:8000
   ```

### Method 2: Using XAMPP Apache
1. Start **Apache** and **MySQL** (optional) from XAMPP Control Panel.
2. Because the project is located in `d:\xampp\htdocs\Bogura`, you can directly open:
   ```
   http://localhost/Bogura/
   ```
   *Thanks to the included root `.htaccess` and `index.php` fallback, you do NOT need to type `/public`!*

---

## 🌐 Deploying to cPanel Hosting

You can deploy using either of the two standard cPanel setups:

### Approach A: Standard Root Deployment (Zero Configuration)
If you are uploading the project directly into `public_html` via cPanel File Manager or FTP:

1. **Upload files**:
   - Compress the project into a `.zip` file (exclude `node_modules` and `.git`).
   - In cPanel **File Manager**, upload the zip into `public_html` and click **Extract**.
2. **Make sure `.htaccess` and `.env` were extracted**:
   - In cPanel File Manager, click **Settings** (top right) and check **"Show Hidden Files (dotfiles)"**.
   - Verify `.env` is present. If missing, copy `.env.example` to `.env` and set:
     ```env
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://yourdomain.com
     ```
3. **Generate App Key** (if not already set in `.env`):
   - In cPanel Terminal:
     ```bash
     php artisan key:generate
     ```
4. **File Permissions**:
   - Ensure `storage` and `bootstrap/cache` are writable (permissions `755` or `775`).

*Your root `.htaccess` protects all sensitive files (`.env`, `storage`, `composer.json`, etc.) with `403 Forbidden` and routes all visitors straight to the interactive coming soon page.*

---

### Approach B: Subfolder / Addon Domain Deployment (Best Practice)
1. Upload the project to a folder outside or inside cPanel, e.g.:
   `/home/username/Bogura`
2. In cPanel **Domains** (or **Subdomains** / **Addon Domains**), set the **Document Root** to:
   `/home/username/Bogura/public`
3. Point your domain there and it will serve directly from `public/index.php`.

---

## 🗄️ Database Options

### Option 1: SQLite (Default — Zero Setup)
- Works out of the box with zero database creation needed on both Local and cPanel!
- SQLite file is located at `database/database.sqlite`.

### Option 2: MySQL / MariaDB (Standard cPanel Database)
1. Go to cPanel **MySQL Database Wizard**.
2. Create a database, user, and password (e.g. `cpaneluser_bogura`).
3. Update `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cpaneluser_bogura
   DB_USERNAME=cpaneluser_dbuser
   DB_PASSWORD=your_secure_password
   ```
4. Run migrations:
   ```bash
   php artisan migrate --force
   ```

---

## ⏳ Customizing the 10-Day Countdown

In `.env`, you can adjust the launch timer:
- **`LAUNCH_DAYS=10`**: Automatically maintains a 10-day window from activation.
- **`LAUNCH_DATE="2026-11-12 13:00:00"`**: (Optional) Fixes the countdown to an exact target date and time.
- **`LAUNCH_HEADLINE`**, **`LAUNCH_DESCRIPTION`**, and **`LAUNCH_TAGLINE`**: Customize the text directly in `.env`.

---

## 🛠️ Verification & Health Check

Run the built-in diagnostic tool anytime to verify your environment:
```bash
php artisan app:check-env
```
And run automated tests:
```bash
php artisan test
```
