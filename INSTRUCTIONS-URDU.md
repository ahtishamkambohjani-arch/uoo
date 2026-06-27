# Admin Panel Setup Instructions (اردو)

## مسئلہ
Admin panel login karne ke baad show nahi ho raha kyunki database setup nahi hai.

## ✅ آسان ترین حل (EASIEST SOLUTION - 1 Click!)

### Step 1: XAMPP/WAMP Start Karo
- XAMPP ya WAMP control panel kholo
- **Apache** aur **MySQL** start karo (green light honi chahiye)

### Step 2: Project Ko htdocs Mein Copy Karo
Yeh folder:
```
C:\Users\ahmad\Desktop\admin panel\uo-main\uo-main\
```

Copy karo aur yahan paste karo:
- **XAMPP users**: `C:\xampp\htdocs\uo\`
- **WAMP users**: `C:\wamp64\www\uo\`

### Step 3: Browser Mein Setup Page Kholo
Browser mein yeh address type karo:
```
http://localhost/uo/admin/setup.php
```

**Bus ho gaya!** 🎉 Setup page automatically sab kuch kar dega:
- Database banayega
- Tables create karega
- Admin user banayega

### Step 4: Login Karo
Setup complete hone ke baad:
```
http://localhost/uo/admin/login.php
```

**Username**: `3killers`  
**Password**: `patnership`

---

## 🔧 Alternative Methods (Agar upar wala kaam na kare)

### طریقہ 2: phpMyAdmin Use Karke

1. **phpMyAdmin Kholo**
   - Browser mein jao: `http://localhost/phpmyadmin`
   - Left side mein "New" button par click karo

2. **Database Import Karo**
   - phpMyAdmin ke top menu mein "Import" tab par click karo
   - "Choose File" button par click karo
   - Yeh file select karo:
     ```
     C:\Users\ahmad\Desktop\admin panel\uo-main\uo-main\admin\db\database.sql
     ```
   - Neeche "Go" button par click karo
   - Wait karo jab tak "Import has been successfully finished" message na aaye

## Login Credentials

Database setup ke baad yeh credentials use karo:

- **Username**: `3killers`
- **Password**: `patnership`

## Important Notes

1. XAMPP mein Apache aur MySQL **dono running** honi chahiye
2. Login URL: `http://localhost/uo/admin/login.php`
3. Agar "uo" folder root directory mein nahi hai to config.php mein SITE_URL change karo

## Config File Update (Agar zaroorat ho)

Agar project ka path alag hai to yeh file edit karo:
```
C:\Users\ahmad\Desktop\admin panel\uo-main\uo-main\admin\config.php
```

Line 17 mein:
```php
define('SITE_URL', 'http://localhost/uo/');
```

Apne actual path ke mutabiq change karo, jaise:
```php
define('SITE_URL', 'http://localhost/admin_panel/uo-main/uo-main/');
```

## Test Karo

1. Browser mein jao: `http://localhost/uo/admin/login.php`
2. Username: `3killers` aur Password: `patnership` dalo
3. "Login to Admin Panel" button click karo
4. Dashboard load hona chahiye!

## Agar Problem Aaye To

1. XAMPP mein MySQL restart karo
2. Check karo ke `uo_admin` database ban gaya hai phpMyAdmin mein
3. Browser cache clear karo (Ctrl + Shift + Delete)
4. URL sahi hai ya nahi confirm karo
