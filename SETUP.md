# University of Okara - Admin Panel Setup Guide

## Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache with mod_rewrite enabled
- Web server (XAMPP / WAMP / Live hosting)

---

## Installation Steps

### Step 1 - Database Setup
1. Open **phpMyAdmin**
2. Create a new database: `uo_admin`
3. Import the file: `admin/db/database.sql`

### Step 2 - Configuration
1. Open `admin/config.php`
2. Update these values:
```php
define('DB_HOST', 'localhost');     // Your DB host
define('DB_USER', 'root');          // Your DB username  
define('DB_PASS', '');              // Your DB password
define('DB_NAME', 'uo_admin');      // Database name
define('SITE_URL', 'http://localhost/uo/');  // Your website URL
```

### Step 3 - Upload Folder
Create this folder and give write permissions:
```
assets/uploads/
```
On Linux: `chmod 755 assets/uploads/`

### Step 4 - Access Admin Panel

#### Hidden Login (Recommended)
1. Open your website homepage
2. Scroll to footer
3. Click **10 times** on: `© 2026 University of Okara. All rights reserved.`
4. A login popup will appear

#### Direct Login
Go to: `http://yourdomain.com/admin/login.php`

#### Default Credentials
- **Username:** `3killers`
- **Password:** `patnership`

> ⚠️ Change password immediately after first login!

---

## Admin Panel Features

| Module | Features |
|--------|----------|
| Dashboard | Stats, recent activity, quick actions |
| Home Page | Sliders, VC message, stats, about |
| Announcements | Add/Edit/Delete, PDF, schedule, pin |
| News | CRUD, featured, categories, thumbnail |
| Research | CRUD, PDF, image, authors |
| Departments | CRUD, logo, HOD, courses |
| Faculty | CRUD, photo, social links |
| Gallery | Multi-upload, albums, lightbox |
| Events | CRUD, banner, venue, date/time |
| Notices | CRUD, pin, auto-expire, attachment |
| Downloads | PDF/Doc upload, categories |
| Achievements | CRUD, image, date |
| Contact Info | Phone, email, address, map |
| Social Media | All platforms |
| SEO Settings | Meta, OG image, analytics, robots.txt |
| Website Settings | Logo, colors, maintenance mode |
| Users | Create/delete users, roles, passwords |
| Backup | Database backup & download |

---

## File Structure
```
uo/
├── admin/
│   ├── assets/
│   │   ├── admin.css
│   │   └── admin.js
│   ├── db/
│   │   └── database.sql
│   ├── includes/
│   │   ├── auth.php
│   │   ├── db.php
│   │   ├── footer.php
│   │   ├── functions.php
│   │   └── header.php
│   ├── config.php
│   ├── index.php (dashboard)
│   ├── login.php
│   ├── logout.php
│   ├── api.php
│   ├── announcements.php
│   ├── news.php
│   ├── sliders.php
│   ├── research.php
│   ├── departments.php
│   ├── faculty.php
│   ├── gallery.php
│   ├── events.php
│   ├── notices.php
│   ├── downloads.php
│   ├── achievements.php
│   ├── homepage.php
│   ├── contact.php
│   ├── social.php
│   ├── seo.php
│   ├── settings.php
│   ├── users.php
│   └── backup.php
├── assets/
│   ├── css/
│   ├── images/
│   ├── js/
│   │   └── dynamic.js  ← Frontend dynamic loader
│   └── uploads/        ← Create this folder!
├── api.php             ← Frontend data API
├── .htaccess
├── index.html
└── (other HTML pages)
```

---

## Security Notes
- Admin panel is hidden - only accessible via 10 clicks on footer
- CSRF protection on all forms
- Rate limiting on login (5 attempts / 15 min)
- Auto logout after 1 hour inactivity
- SQL injection protection via prepared statements
- XSS protection via output escaping
- File upload validation (type + size)

---

## Troubleshooting

**Database connection error?**
→ Check `DB_USER` and `DB_PASS` in `admin/config.php`

**Upload not working?**
→ Create `assets/uploads/` folder and set permissions to 755

**Admin page shows blank?**
→ Enable PHP error reporting temporarily: set `error_reporting(E_ALL)` in config.php

**Dynamic content not loading?**
→ Make sure `api.php` is in root folder and database is set up
