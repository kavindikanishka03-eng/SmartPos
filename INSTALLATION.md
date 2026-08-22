# 📋 Step-by-Step XAMPP Setup & Installation Guide

Follow these 6 simple steps to run SmartMart POS locally on your computer:

---

### Step 1: Install & Start XAMPP
1. Download and install [XAMPP for Windows/Mac/Linux](https://www.apachefriends.org/) (ensure PHP 8+ is included).
2. Open the **XAMPP Control Panel**.
3. Click **Start** for both **Apache** and **MySQL**.

---

### Step 2: Extract Project Files to `htdocs`
1. Extract the downloaded `SmartMart-POS-System.zip` or copy the `smartmart-pos` folder directly into:
   ```
   C:\xampp\htdocs\smartmart-pos
   ```
2. Verify that `C:\xampp\htdocs\smartmart-pos\index.php` exists.

---

### Step 3: Import Database in phpMyAdmin
1. Open your browser and navigate to:
   ```
   http://localhost/phpmyadmin/
   ```
2. Click **New** in the left sidebar to create a new database.
3. Name the database:
   ```
   smartmart_pos
   ```
   Collation: `utf8mb4_unicode_ci` (or default) and click **Create**.
4. With `smartmart_pos` selected, click the **Import** tab in the top navigation bar.
5. Click **Choose File** and browse to:
   ```
   C:\xampp\htdocs\smartmart-pos\database\smartmart_pos.sql
   ```
6. Scroll down and click **Import** (or **Go**).
7. You should see a green success message with 12 tables and seed data created.

---

### Step 4: Verify Database Configuration (Optional)
Check `config/database.php` if your local MySQL has a custom password:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // default in XAMPP is empty
define('DB_NAME', 'smartmart_pos');
define('DB_PORT', '3306');
```

---

### Step 5: Launch the Application
Open your web browser and go to:
```
http://localhost/smartmart-pos/
```

---

### Step 6: Log In with Demo Credentials

* **System Admin**:
  * Email: `admin@smartmart.com`
  * Password: `Admin@123`
* **Store Manager**:
  * Email: `manager@smartmart.com`
  * Password: `Manager@123`
* **Lane Cashier**:
  * Email: `cashier@smartmart.com`
  * Password: `Cashier@123`

---

## ⚡ Keyboard Shortcuts in POS Terminal
* `F1` : Focus Barcode Scanner / Search Input
* `F2` : Toggle Payment Tender Modal
* `F4` : Clear / Void Active Shopping Cart
* `Enter` : Add Scanned Item / Complete Payment
* `Esc` : Close Modals / Dialogs
