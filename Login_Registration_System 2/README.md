# UM Student Portal – Login and Registration System

Plain PHP login and registration system with **JSON file storage (no database)**, built from my Figma wireframe.

**Figma design:** [PASTE YOUR FIGMA LINK HERE]

## Technologies
PHP, HTML5, CSS3, JavaScript, JSON file storage, PHP sessions. No database, no framework.

## Requirements
Laravel Herd (its built-in PHP + Nginx). Laravel itself is NOT used.

## Setup with Laravel Herd
1. Put this folder inside your Herd folder (e.g. `~/Herd/` or the folder Herd watches).
2. In a terminal inside the project folder run: `herd link login-registration`
3. If Herd asks for or lets you choose the site's folder, make sure the web root is the **`public`** folder.
4. Open `http://login-registration.test/login.php`.
5. **Check:** `http://login-registration.test/storage/users.json` must show *404 Not Found*. If it shows JSON, the web root is wrong (it must be `public/`).

No database setup is needed. `storage/users.json` is created automatically on first run.

## Pages
- Login: `/login.php`  - Register: `/register.php`  - Dashboard (login required): `/dashboard.php`

## How JSON storage works
- Registering adds a record (id, name, email, password hash, created_at) to `storage/users.json`.
- Passwords are saved with `password_hash()`; login uses `password_verify()`.
- `storage/` is outside `public/`, so the browser can't open it.
- Reads/writes use `flock()` on `storage/users.lock`, and existing users are loaded before a new one is added.
- `users.json` and `users.lock` are in `.gitignore`. `storage/users.example.json` shows an empty file.
- This is for a local demo only, not production account storage.

## How to test
Register a new account, log in, open the dashboard, log out, then try the dashboard URL again (it redirects to login).
Also try empty fields, a bad email, a duplicate email, a short password and mismatched passwords.
