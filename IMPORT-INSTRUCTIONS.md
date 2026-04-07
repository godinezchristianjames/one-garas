# STOCK IMPORT INSTRUCTIONS

## Quick Start - 2 Options:

### Option 1: Single-Click Import (Easiest)
- Double-click: **IMPORT-STOCKS.bat**
- Wait for completion
- Done! All 100+ products will be added

### Option 2: Command Line
```bash
php artisan db:seed --class=ImportProductsSeeder
```

---

## What Gets Imported:

✅ 100+ Motor Parts from your Pricelist.csv
✅ Quantities (stock levels)
✅ Prices (selling & cost)
✅ Auto-categorization (Oil, Spark Plugs, Bearings, etc.)
✅ Low-stock thresholds (automatic)

---

## After Import:

1. ✅ Products appear in **Admin > Inventory**
2. ✅ Cashier POS auto-loads all products
3. ✅ Stock levels are tracked
4. ✅ Low-stock items flagged automatically

---

## Access Your System:

### Admin Panel:
- URL: http://127.0.0.1:8000
- Email: admin@onegaras.com
- Password: 6015

### Cashier (POS):
- Email: cashier@onegaras.com  
- Password: 6015

---

## Troubleshooting:

If IMPORT-STOCKS.bat doesn't work:

1. Open Command Prompt
2. Navigate to: c:\Users\Mary Rose\Pictures\one-garas
3. Run: `php artisan db:seed --class=ImportProductsSeeder`

If you get "file not found" error:
- Make sure Pricelist.csv is in: c:\Users\Mary Rose\Pictures\

---

Done! Your motor shop inventory is ready to go! 🏍️
