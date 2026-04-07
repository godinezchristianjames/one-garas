# 🚀 GET STARTED IN 2 STEPS

## Step 1: Run the Setup Script

Open PowerShell in your project folder and run:

```bash
COMPLETE-SETUP.bat
```

This will:
- Create database structure
- Add `role` column to users table
- Create **2 user accounts** in the database
- Set up middleware
- Clean up temporary files

⏱️ **Takes about 30 seconds**

---

## Step 2: Start the Server & Login

```bash
php artisan serve
```

Open browser: **http://localhost:8000**

### Login with These Credentials:

#### 👨‍💼 **ADMIN** (Full Access)
```
Email:    admin1
Password: OneGaras2024!
```
- See Dashboard with all statistics
- Access Inventory Management
- View Reports & Analytics
- Process Sales & POS

#### 🛍️ **CASHIER** (POS Only)
```
Email:    admin2
Password: Cashier2024!
```
- Direct access to POS
- Can add items and process sales
- **Cannot** access inventory or reports

---

## Where Are the Accounts?

✅ **Before Setup:** Defined in `database/seeders/DatabaseSeeder.php` (lines 23-36)

✅ **After Setup:** Created in your SQLite database

---

## What Happens When You Run Setup:

```
Step 1: Create directories
Step 2: Move middleware file  
Step 3: Run migrations
        - Adds 'role' column to users table
Step 4: Seed database
        - Creates admin user
        - Creates cashier user
        - Creates 8 product categories
        - Creates 10 sample products
```

---

## ✨ Features

✅ **Role-Based Access Control**
- Admin sees everything
- Cashier sees POS only

✅ **Removed Features**
- No more Repair Jobs
- No more Customer Management

✅ **Secured Routes**
- Admin routes protected by middleware
- Cashier automatically redirected to POS

✅ **Beautiful UI**
- Orange (#FF6B35) and Navy (#1B2B4D) branding
- Responsive design
- Smooth transitions

---

## 🔧 Troubleshooting

### "View [sales.pos] not found"
**Solution:** Run `COMPLETE-SETUP.bat` - it creates the POS view

### "Access denied" on admin routes  
**Solution:** Log in as admin (admin@onegaras.com) not cashier

### Database errors
**Solution:** Run: `php artisan migrate:fresh --seed`

### Can't run batch file
**Solution:** Open PowerShell, go to project folder, type:
```bash
php artisan migrate:fresh --seed
```

---

## 📋 System Accounts Location

**File:** `database/seeders/DatabaseSeeder.php`

```php
// Admin User (Line 23)
User::create([
    'name' => 'Admin',
    'email' => 'admin@onegaras.com',
    'password' => Hash::make('OneGaras2024!'),
    'role' => 'admin',
]);

// Cashier User (Line 31)
User::create([
    'name' => 'Cashier',
    'email' => 'cashier@onegaras.com',
    'password' => Hash::make('Cashier2024!'),
    'role' => 'cashier',
]);
```

These users are **created in the database** when you run the seeder.

---

## ✅ Verification Checklist

After running `COMPLETE-SETUP.bat`:

- [ ] Can I access login page at http://localhost:8000?
- [ ] Can I login with admin@onegaras.com?
- [ ] Does admin see Dashboard with 3 modules?
- [ ] Can I logout?
- [ ] Can I login with cashier@onegaras.com?
- [ ] Does cashier see only POS?
- [ ] Try accessing /inventory as cashier → Should get 403

If all ✓, your system is ready! 🎉

---

**Questions?** Check:
- `RBAC-SETUP-GUIDE.md` - Detailed FAQ
- `IMPLEMENTATION-CHECKLIST.md` - Technical details
- `README.md` - General system info

---

**Status:** ✅ Ready to Deploy
