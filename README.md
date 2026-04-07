# 🔧 ONE GARAS MOTORSHOP — System Setup Guide
**Kusog Mo Pahinay** 🏁

---

## ⚡ Quick Setup (Step-by-Step)

### 1. Install Laravel
```bash
composer create-project laravel/laravel one-garas
cd one-garas
```

### 2. Copy All System Files
Copy all provided files into your Laravel project, matching the directory structure shown.

### 3. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=one_garas_db
DB_USERNAME=root
DB_PASSWORD=your_password

APP_NAME="One Garas Motorshop"
APP_URL=http://localhost:8000
```

### 4. Create the Database
```sql
CREATE DATABASE one_garas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Create Individual Migration Files
Create these files in `database/migrations/` (copy from migrations_reference.php):

```
2024_01_01_000001_create_users_table.php
2024_01_01_000002_create_categories_table.php
2024_01_01_000003_create_products_table.php
2024_01_01_000004_create_stock_adjustments_table.php
2024_01_01_000005_create_customers_table.php
2024_01_01_000006_create_sales_table.php
2024_01_01_000007_create_sale_items_table.php
2024_01_01_000008_create_repair_jobs_table.php
2024_01_01_000009_create_job_parts_table.php
```

### 6. Run Migrations & Seed
```bash
php artisan migrate --seed
```

### 7. Install Laravel Auth (Breeze)
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
```

### 8. Start the Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔐 Default Login
```
Email:    admin@onegaras.com
Password: OneGaras2024!
```
**Change this immediately after first login!**

---

## 📁 File Structure
```
one-garas/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── InventoryController.php
│   │   ├── SalesController.php
│   │   ├── RepairJobController.php
│   │   ├── CustomerController.php
│   │   └── ReportsController.php
│   └── Models/
│       ├── Product.php
│       ├── Category.php
│       ├── Customer.php
│       ├── Sale.php
│       ├── SaleItem.php
│       ├── RepairJob.php
│       ├── JobPart.php
│       └── StockAdjustment.php
├── database/migrations/      ← 9 migration files
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard/index.blade.php
│   ├── inventory/index.blade.php
│   ├── sales/pos.blade.php
│   ├── sales/index.blade.php
│   ├── jobs/index.blade.php
│   ├── customers/index.blade.php
│   └── reports/index.blade.php
├── routes/web.php
└── public/
    ├── css/app.css
    └── js/app.js
```

---

## 🚀 Features Included

### 📦 Stock Management
- Add / Edit / Delete products
- Categories (Engine Parts, Oils, Tires, etc.)
- Stock level indicators (Good / Low / Out)
- Manual stock adjustments with audit trail
- Low stock alerts with configurable thresholds
- CSV export / import
- Auto-generated SKU codes

### 💰 Point of Sale (POS)
- Fast product grid with search & category filter
- Add to cart with quantity control
- Customer selection (Walk-in or registered)
- Discount percentage
- Multiple payment methods (Cash, GCash, Maya, Credit)
- Cash received + change calculator
- Receipt generation + print

### 🔧 Repair Jobs
- Create job orders with vehicle details
- Assign mechanics
- Status tracking: Pending → In Progress → Done → Released
- Link parts used (auto-deducts from stock)
- Labor cost + parts cost = total
- One-click status update from the table

### 👥 Customers (CRM)
- Customer profiles with contact info
- Purchase history per customer
- Repair job history per vehicle

### 📊 Reports
- Revenue, profit, transaction counts
- Sales trend chart by day
- Top selling products
- Payment method breakdown
- Filter by Today / Week / Month / Year
- Export to CSV

---

## 🎨 Branding
- **Primary Color**: #E8400C (Orange)
- **Secondary Color**: #1B2A4A (Navy)
- **Font**: Bebas Neue (headings) + Barlow (body)
- Racing checkered flag design elements
- "KUSOG MO PAHINAY" tagline

---

## 🔮 Future Upgrades (Easy to Add)
- [ ] Barcode scanner support (HTML5 Camera API)
- [ ] SMS notifications for job status (Semaphore/Vonage PH)
- [ ] Multiple user roles (mechanic can't see financials)
- [ ] Supplier management & purchase orders
- [ ] Vehicle service history by plate number
- [ ] WhatsApp receipt sending
- [ ] Mobile app (PWA wrapper)

---

*Built for One Garas Motorshop, Cebu* 🇵🇭
