# ONE GARAS MOTORSHOP - ROLE-BASED ACCESS CONTROL SETUP

## What's New

Your One Garas system now includes **Role-Based Access Control (RBAC)** with two distinct user roles:

### 👨‍💼 ADMIN ROLE
**Full System Access** - Unrestricted access to all features
- Dashboard with complete analytics and statistics
- Inventory Management (add/edit/delete products, manage categories)
- Sales & POS operations
- Reports & Analytics
- System administration

### 🛍️ CASHIER ROLE  
**Point of Sale Only** - Restricted to sales operations
- Sales & POS terminal (quick access to add items and process transactions)
- Cannot access inventory management, reports, or system settings
- Simple and focused interface for counter operations

---

## Features Removed

The following features have been removed per your request:

- ✗ **Repair Jobs Management** - No longer available in any role
- ✗ **Customer Management** - No longer available in any role

---

## Installation

### Option 1: Quick Setup (Recommended)

Run the installation script to automatically configure everything:

```batch
INSTALL-RBAC.bat
```

This will:
1. Install middleware for role checking
2. Run database migrations (adds 'role' column to users table)
3. Seed the database with both Admin and Cashier users
4. Clean up temporary files
5. Display login credentials

**Time needed:** ~30 seconds

### Option 2: Manual Setup

If the batch script doesn't work, follow these steps:

```bash
# 1. Move middleware file
# Move: app\Http\Controllers\CheckAdmin.php 
# To:   app\Http\Middleware\CheckAdmin.php

# 2. Run migrations
php artisan migrate --force

# 3. Seed the database
php artisan db:seed

# 4. Clear all caches
php artisan cache:clear
php artisan config:clear
```

---

## Login Credentials

After installation, use these credentials to log in:

### Admin Account
- **Email:** `admin1`
- **Password:** `OneGaras2024!`
- **Access Level:** Full system access

### Cashier Account
- **Email:** `admin2`
- **Password:** `Cashier2024!`
- **Access Level:** POS only

---

## Starting the Server

After installation, start the Laravel development server:

```bash
php artisan serve
```

Then open your browser to: **http://localhost:8000**

---

## Database Structure

### Users Table Changes
- New column: `role` (enum: 'admin', 'cashier')
- Default role for new users: 'cashier'

### User Model Methods
New helper methods added to the User model:
- `$user->isAdmin()` - Returns true if user is admin
- `$user->isCashier()` - Returns true if user is cashier

---

## Routing & Access Control

### Public Routes (No Login Required)
- `/login` - Login page

### Protected Routes (Auth Required)
- `/` or `/dashboard` - Redirects to admin dashboard (admin) or sales POS (cashier)
- `/sales` - Sales & POS (all authenticated users)

### Admin-Only Routes (Blocked for Cashiers)
- `/inventory` - All inventory management endpoints
- `/reports` - All reporting and analytics endpoints

---

## How Role-Based Access Works

1. **Middleware Layer**: The `CheckAdmin` middleware protects admin routes
2. **Route Protection**: Admin routes are grouped with `->middleware('check.admin')`
3. **Controller Logic**: Dashboard redirects cashiers directly to POS
4. **UI Rendering**: Dashboard shows different modules based on user role

---

## Troubleshooting

### Problem: "Admin access required" error
**Solution:** Log in with admin account (admin@onegaras.com)

### Problem: Cashier can't see inventory
**Solution:** This is by design. Cashiers only see POS. Log in as admin to manage inventory.

### Problem: Database migration failed
**Solution:** Try running:
```bash
php artisan migrate:fresh --seed
```
This will reset the database and reseed with both users.

### Problem: Installation script won't run
**Solution:** Run manually:
```bash
mkdir app\Http\Middleware
copy app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php
del app\Http\Controllers\CheckAdmin.php
php artisan migrate --force
php artisan db:seed
```

---

## System Requirements

- PHP 8.2+
- Laravel 12+
- SQLite database (database/database.sqlite)

---

## File Changes Made

### New Files
- `database/migrations/2025_03_29_000007_add_role_to_users.php` - Adds role column

### Modified Files
- `app/Models/User.php` - Added role property and helper methods
- `app/Http/Controllers/DashboardController.php` - Role-based dashboard logic
- `bootstrap/app.php` - Registered CheckAdmin middleware
- `routes/web.php` - Added role-based route protection
- `resources/views/dashboard.blade.php` - Conditional rendering based on role
- `database/seeders/DatabaseSeeder.php` - Creates both admin and cashier users

### Removed Controllers
- `app/Http/Controllers/RepairJobController.php` - REMOVED
- `app/Http/Controllers/CustomerController.php` - REMOVED

---

## Next Steps

1. Run `INSTALL-RBAC.bat` or follow manual setup steps
2. Start the server with `php artisan serve`
3. Log in with admin account
4. Test by logging in with cashier account (should see POS only)
5. Verify cashier cannot access inventory or reports

---

## Support

If you encounter any issues, check the Laravel logs in `storage/logs/laravel.log`

For questions about the system, refer to README.md in the project root.

---

**Installation Date:** March 29, 2025  
**System:** One Garas Motorshop Management System v2.0  
**Version:** Role-Based Access Control Edition
