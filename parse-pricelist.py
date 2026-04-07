#!/usr/bin/env python3
"""
Parse PricelistE.txt and generate PHP seeder data
"""

import re

# Read the file
with open(r'c:\Users\Mary Rose\Pictures\PricelistE.txt', 'r', encoding='utf-8') as f:
    content = f.read()

# Split by newlines and process each line
products = []
lines = content.split('\n')

for line in lines:
    line = line.strip()
    if not line or line.startswith('Qty\tItemName\tPrice'):
        continue
    
    # Split by tabs
    parts = line.split('\t')
    if len(parts) < 3:
        continue
    
    qty_str = parts[0].strip()
    item_name = parts[1].strip()
    price_str = parts[2].strip()
    
    # Remove quotes and commas from price
    price = int(price_str.replace('"', '').replace(',', ''))
    
    # Determine unit type
    unit = 'pcs'
    qty = int(re.sub(r'[^\d]', '', qty_str)) if qty_str else 1
    
    if re.search(r'SETS?', qty_str, re.IGNORECASE):
        unit = 'sets'
    elif re.search(r'PAIRS?', qty_str, re.IGNORECASE):
        unit = 'pairs'
    elif re.search(r'BOX', qty_str, re.IGNORECASE):
        unit = 'box'
    elif re.search(r'PACK', qty_str, re.IGNORECASE):
        unit = 'pack'
    
    products.append({
        'qty': qty,
        'name': item_name,
        'price': price,
        'unit': unit
    })

# Print PHP array format
print("// New products from PricelistE")
for p in products:
    print(f"[{p['qty']}, '{p['name']}', {p['price']}, '{p['unit']}'],")

print(f"\n// Total products: {len(products)}")
