# passprints. DTF CRM — PHP + MySQL Setup Guide

## 📁 File Structure

```
passprints/
├── index.php           ← Main app (frontend + login)
├── config/
│   └── db.php          ← Database connection + helpers
├── api/
│   ├── login.php       ← POST: authenticate user
│   ├── logout.php      ← POST: clear session
│   ├── orders.php      ← GET / POST / PUT / DELETE orders
│   ├── clients.php     ← GET / POST / PUT / DELETE clients
│   └── stats.php       ← GET dashboard summary stats
└── sql/
    └── passprints.sql  ← Run this once to set up the database
```

---

## 🚀 Setup Steps

### Step 1 — Requirements
- PHP 8.0+ with PDO MySQL extension
- MySQL 5.7+ or MariaDB 10.3+
- Apache (with mod_rewrite) or Nginx
- XAMPP / WAMP / LAMP stack works perfectly

### Step 2 — Create the Database
Open **phpMyAdmin** or MySQL console and run:
```sql
-- Either paste the entire sql/passprints.sql content
-- OR run it from terminal:
mysql -u root -p < sql/passprints.sql
```

### Step 3 — Configure Database Connection
Edit `config/db.php` — change these 3 lines:
```php
define('DB_HOST', 'localhost');   // usually localhost
define('DB_USER', 'root');        // your MySQL username
define('DB_PASS', '');            // your MySQL password
```

### Step 4 — Copy Files to Your Server
Copy the entire `passprints/` folder to:
- **XAMPP:** `C:/xampp/htdocs/passprints/`
- **WAMP:**  `C:/wamp64/www/passprints/`
- **Linux:** `/var/www/html/passprints/`

### Step 5 — Open the App
Go to: `http://localhost/passprints/`

**Default login:**
- Username: `admin`
- Password:  `passprints2026`

---

## 🔐 Changing the Password

Run this in MySQL to update the admin password:
```sql
USE passprints;
UPDATE users
SET password = '$2y$10$YOUR_NEW_BCRYPT_HASH'
WHERE username = 'admin';
```

To generate a bcrypt hash in PHP:
```php
echo password_hash('your_new_password', PASSWORD_BCRYPT);
```

Or run this one-liner from terminal:
```bash
php -r "echo password_hash('mynewpassword', PASSWORD_BCRYPT);"
```

---

## 🌐 Deploying to a Live Server (e.g. cPanel / Hostinger)

1. Upload all files via **File Manager** or FTP
2. Create a MySQL database and user in **cPanel → MySQL Databases**
3. Import `sql/passprints.sql` via **phpMyAdmin**
4. Edit `config/db.php` with your live DB credentials
5. Visit your domain: `https://yourdomain.com/passprints/`

---

## 📡 API Reference

| Method | URL | Description |
|--------|-----|-------------|
| POST | `api/login.php` | `{username, password}` → login |
| POST | `api/logout.php` | Clear session |
| GET | `api/orders.php` | List orders (filters: `?status=paid&month=2026-01`) |
| POST | `api/orders.php` | Create order `{client_id, order_date, qty, rate, status}` |
| PUT | `api/orders.php` | Update order `{id, status}` |
| DELETE | `api/orders.php?id=5` | Delete order |
| GET | `api/clients.php` | List all clients with totals |
| GET | `api/clients.php?id=5` | Single client + their orders |
| POST | `api/clients.php` | Create client `{name, phone, notes, color}` |
| PUT | `api/clients.php` | Update client `{id, name, ...}` |
| DELETE | `api/clients.php?id=5` | Delete client + all orders |
| GET | `api/stats.php` | Dashboard stats (filter: `?month=2026-01`) |

---

## ✅ Features

- 🔐 Login system with secure bcrypt passwords
- 📊 Live dashboard with real DB data
- 📦 Full order management (add, mark paid, delete)
- 👥 Customer management with transaction history
- 🧾 Quote & receipt builder
- 🤖 AI agents (local logic, no extra API needed)
- 🏦 Bank info page (BPI, BDO, GCash)
- 🌙 Dark / light mode
- 📱 Mobile-friendly design
