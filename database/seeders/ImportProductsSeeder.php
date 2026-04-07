<?php

namespace Database\Seeders;

use App\Models\{Product, Category};
use Illuminate\Database\Seeder;

class ImportProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Create specific categories
        $categories = [
            'Oils & Lubricants' => Category::firstOrCreate(['name' => 'Oils & Lubricants'], ['slug' => 'oils-lubricants']),
            'Spark Plugs' => Category::firstOrCreate(['name' => 'Spark Plugs'], ['slug' => 'spark-plugs']),
            'Batteries' => Category::firstOrCreate(['name' => 'Batteries'], ['slug' => 'batteries']),
            'Filters' => Category::firstOrCreate(['name' => 'Filters'], ['slug' => 'filters']),
            'Brake System' => Category::firstOrCreate(['name' => 'Brake System'], ['slug' => 'brake-system']),
            'Clutch & Transmission' => Category::firstOrCreate(['name' => 'Clutch & Transmission'], ['slug' => 'clutch-transmission']),
            'Suspension & Steering' => Category::firstOrCreate(['name' => 'Suspension & Steering'], ['slug' => 'suspension-steering']),
            'Electrical Parts' => Category::firstOrCreate(['name' => 'Electrical Parts'], ['slug' => 'electrical-parts']),
            'Gaskets & Seals' => Category::firstOrCreate(['name' => 'Gaskets & Seals'], ['slug' => 'gaskets-seals']),
            'Bearings' => Category::firstOrCreate(['name' => 'Bearings'], ['slug' => 'bearings']),
            'Fasteners & Hardware' => Category::firstOrCreate(['name' => 'Fasteners & Hardware'], ['slug' => 'fasteners-hardware']),
            'Cables & Hoses' => Category::firstOrCreate(['name' => 'Cables & Hoses'], ['slug' => 'cables-hoses']),
            'Accessories & Misc' => Category::firstOrCreate(['name' => 'Accessories & Misc'], ['slug' => 'accessories-misc']),
        ];

        $categoryMap = [
            'MOTUL' => 'Oils & Lubricants', 'OIL' => 'Oils & Lubricants', 'SHELL' => 'Oils & Lubricants', 'PRO HONDA' => 'Oils & Lubricants',
            'PRESTONE' => 'Oils & Lubricants', 'CVT CLEANER' => 'Oils & Lubricants', 'FORK OIL' => 'Oils & Lubricants',
            'SPARK PLUG' => 'Spark Plugs', 'SPARK' => 'Spark Plugs',
            'BATTERY' => 'Batteries',
            'AIR CLEANER' => 'Filters', 'FILTER' => 'Filters',
            'BRAKE' => 'Brake System', 'BRAKE PAD' => 'Brake System', 'BRAKE SHOE' => 'Brake System', 'BRAKE SWITCH' => 'Brake System', 'BRAKE MASTER' => 'Brake System', 'BRAKE FLUID' => 'Brake System',
            'CLUTCH' => 'Clutch & Transmission', 'PULLEY' => 'Clutch & Transmission', 'GEAR OIL' => 'Clutch & Transmission', 'CVT' => 'Clutch & Transmission', 'JVT' => 'Clutch & Transmission', 'SUN' => 'Clutch & Transmission', 'SRF' => 'Clutch & Transmission', 'RS8' => 'Clutch & Transmission', 'SLIDER' => 'Clutch & Transmission', 'FLYBALL' => 'Clutch & Transmission',
            'AXLE' => 'Suspension & Steering', 'FORK' => 'Suspension & Steering', 'CHAIN ADJUSTER' => 'Suspension & Steering', 'SHOCK' => 'Suspension & Steering', 'MIRROR' => 'Suspension & Steering',
            'BULB' => 'Electrical Parts', 'LED' => 'Electrical Parts', 'HORN' => 'Electrical Parts', 'FLASHER' => 'Electrical Parts', 'RELAY' => 'Electrical Parts',
            'GASKET' => 'Gaskets & Seals', 'SEAL' => 'Gaskets & Seals', 'O-RING' => 'Gaskets & Seals',
            'BEARING' => 'Bearings',
            'BOLT' => 'Fasteners & Hardware', 'DRAIN PLUG' => 'Fasteners & Hardware',
            'CABLE' => 'Cables & Hoses', 'HOSE' => 'Cables & Hoses',
            'HANDLE' => 'Accessories & Misc', 'GRIP' => 'Accessories & Misc', 'SEALANT' => 'Accessories & Misc', 'CARBON CLEANER' => 'Accessories & Misc',
        ];

        // Product data with unit types preserved
        $products = [
            [5, 'AIR CLEANER /MIO I125 /GPC-FMV', 147, 'pcs'],
            [3, 'AXLE REAR W/ NUT /(12X245) XRM125 / YSK - FMV', 58, 'pcs'],
            [3, 'BALL RACE KNUCKLE TYPE/ DREAM/W100/W125/BEAT/DASH/ZOOMER/CLICK125/CLICK150/PCX160/ SUNTAL - LZD - FMV', 150, 'sets'],
            [3, 'BALL RACE KNUCKLE TYPE/ TMX/TMX125/CG125/XL125/ SUNTAL - FMZ -LZD', 150, 'sets'],
            [3, 'BATTERY MF SEP. ACID/ RAIDER150/CLICK/NMAX/AEROX/FAZZIO YTX7L-BS/YTZ6S/KAGE(10PCS/BOX) - LZD - FMV', 630, 'pcs'],
            [3, 'BATTERY MF SEP. ACID/ XRM/BEAT/SMASH155/MIO I125 YTXL4L-BS/ HI-AMP(6PCS/BOX) - FMV', 600, 'pcs'],
            [2, 'BATTERY MF SEP. ACID/ YB2.5L STX125/ KAGE(10PCS/BOX) - MZD - FMV', 450, 'pcs'],
            [3, 'BATTERY SEALED/ XRM/BEAT/SMASH115/MIO I125 YT4XL-BS/ HI-AMP(10PCS/BOX) - FMV', 520, 'pcs'],
            [3, 'BEARING /6001 CM /KOYO JAPAN(250PCS/BOX) - FMV - LZD', 100, 'pcs'],
            [3, 'BEARING /6002 CM /KOYO JAPAN(300PCS/BOX) - FMV - LZD', 100, 'pcs'],
            [5, 'BEARING /6200 CM /KOYO JAPAN(250PCS/BOX) - FMV - LZD', 100, 'pcs'],
            [5, 'BEARING /6201 CM /KOYO JAPAN(240PCS/BOX) - FMV - LZD', 147, 'pcs'],
            [3, 'BEARING /6301 CM /KOYO JAPAN(240PCS/BOX) - FMV - LZD', 109, 'pcs'],
            [3, 'BEARING /6304 CM /KOYO JAPAN(120PCS/BOX) - FMV - LZD', 151, 'pcs'],
            [2, 'BEARING FOR CAMSHAFT /MIO SPORTY 6904 CM /KOYO JAPAN(300PCS/BOX) - FMV - LZD', 140, 'pcs'],
            [20, 'BOLT DRAIN PLUG 12MM /XRM/DREAM/TMX/W110/W125/BRAVO/ HPI-FMV', 40, 'pcs'],
            [5, 'BOLT SPRKT W/ NUT /XRM/W125/YSK(4PCS/SET) - FMV', 40, 'sets'],
            [1, 'BOM X SHOCK CLICK X2 WHITE/BLACK', 1380, 'pcs'],
            [1, 'BOMX SHOCK V2 MIO', 1380, 'pcs'],
            [2, 'BOSCH HORN', 780, 'pcs'],
            [5, 'BRAKE MASTER REP KIT /SMASH/W125/XRM FRONT /KSK-FMV', 49, 'sets'],
            [5, 'BRAKE PAD / RAIDER150 FI REAR MD72 / BENDIX - LZD - FMV', 267, 'sets'],
            [5, 'BRAKE PAD /DASH/3NITY/RS150/SKYDRIVE125 FRONT/ OKM-FMV-LZD', 67, 'sets'],
            [5, 'BRAKE PAD /DASH/XRM 3NITY FRONT / VAICO-FMV', 53, 'sets'],
            [5, 'BRAKE PAD /RAIDER150/SHOGUN/3NITY REAR /OKM-FMV', 70, 'sets'],
            [5, 'BRAKE PAD /RAIDER150/XRM 3NITY REAR MD25/ BENDIX-FMV-LZD', 197, 'sets'],
            [5, 'BRAKE PAD /W125/W100R/XRM NEW /OKM-LZD-FMV', 70, 'sets'],
            [5, 'BRAKE PAD/ BEAT CARB/BEAT FI/SCOOPY FRONT /OKM-FMV', 67, 'sets'],
            [5, 'BRAKE PAD/ DASH/XRM 3NITY FRONT MD26-FMV /BENDIX-LZD', 190, 'sets'],
            [5, 'BRAKE SHOE W/O GROOVE /XRM/DREAM/W125/VIZA GRAY(100PRS/BOX) -FMV', 78, 'pairs'],
            [2, 'BRAKE SWITCH /XRM/W125 FRONT/VAICO(5PCS/PACK) - FMV', 66, 'packs'],
            [5, 'BULB HEAD HALOGEN /12V 35W /KMX/CT100/FURY SUPER WHITE /MAKOTO-FMV-LZD', 108, 'pcs'],
            [1, 'BULB NEUTRAL WEDGE TYPE /T10 12V 3.4W /SUNTAL(10PCS/BOX) -FMV-LZD', 36, 'box'],
            [2, 'BULB WINDER ORD/ 12V 10W /MAKOTO(10PCS/BOX) -FMV-LZD', 90, 'box'],
            [1, 'BULB WINKER WEDGE TYPE /T13 12V 10W CLEAR /SUNTAL(10PCS/BOX)-FMV-LZD', 44, 'box'],
            [3, 'CABLE BRAKE /SMASH110-115 /SUNTAL -FMV', 97, 'pcs'],
            [3, 'CABLE CLUTCH /RAIDER150 /SUNTAL-FMV', 109, 'pcs'],
            [2, 'CABLE CLUTCH /RUSI TC160/ YSK-FMV', 89, 'pcs'],
            [3, 'CABLE CLUTCH RUSH TC125 / VAICO-FMV', 95, 'pcs'],
            [3, 'CABLE SPEED /MIO /SUNTAL-FMV', 85, 'pcs'],
            [3, 'CARB REP KIT OEM /XRM125/W125/ VAICO-FMV', 139, 'sets'],
            [5, 'CARBON BRUSH /XRM125/W125 /VAICO-FMV', 22, 'sets'],
            [5, 'CHAIN ADJUSTER W/ NUT & CAP /XRM125/SHOGUN/SMASH115 /SUNTAL-FMV', 48, 'pcs'],
            [2, 'CLUTCH LINING /W125/XRM125/ HPI-FMV', 284, 'pcs'],
            [3, 'CLUTCH LINING /W125/XRM125/ LHK-FMV', 50, 'pcs'],
            [2, 'COMPLETE FRONT PULLEY SET /BEAT FI K44 /SUNTAL-CVT-LZD-FMV', 707, 'sets'],
            [2, 'COMPLETE FRONT PULLEY SET /BEAT FI V2/ GPC-CVT-FMV-LZD', 833, 'pcs'],
            [2, 'COMPLETE FRONT PULLEY SET /MIO I125/ SOUL I125/FAZIO/ GPC-CVT-FMZ-LZD', 1001, 'pcs'],
            [20, 'DRAIN PLUG WASHER /XRM/DREAM/TMX/W110-125/BRAVO/ HPI-FMV', 24, 'pcs'],
            [5, 'FLASHER RELAY W/O SOUND /12V UNIV /QUANTUM-FMV', 53, 'pcs'],
            [10, 'FORK OIL/ 60X200ML SRP50(PM) /LANDER-FMV', 49, 'pcs'],
            [2, 'FRONT FORK ASSY /CLICK125-150/BEAT CARB-FI /SPD-FMV', 909, 'pcs'],
            [5, 'FUEL PUMP FILTER /XRM125 FI/BEAT FI/CLICK125 V2/ OKM-FMV', 66, 'pcs'],
            [5, 'GASKET CRANKCASE /W125/XRM125 RH/ YSK-FMV', 28, 'pcs'],
            [5, 'GASKET EXHAUST PIPE /BEAT FI /APPLE MALAYSIA-FMV', 35, 'pcs'],
            [5, 'GASKET EXHAUST PIPE /MIO /NOUVO /APPLE MALAYSIA-FMV', 44, 'pcs'],
            [5, 'GASKET EXHAUST PIPE /MIO I125 /APPLE MALAYSIA-FMV', 42, 'pcs'],
            [3, 'GAVIN TIRE SEALANT', 120, 'pcs'],
            [2, 'G-LED MDL', 760, 'pcs'],
            [2, 'HANDLE GRIP SRP VERSACE', 250, 'pcs'],
            [4, 'JVT CENTER SPRING 1200RFM - CLICK', 630, 'pcs'],
            [1, 'JVT CENTER SPRING 1200RPM - NMAX', 630, 'pcs'],
            [3, 'JVT CLUTCH ASSY - BEAT F.I', 2380, 'pcs'],
            [3, 'JVT CLUTCH BELL - BEAT F.I', 2480, 'pcs'],
            [1, 'JVT CLUTCH SHOE - NMAX/AEROX', 1380, 'pcs'],
            [48, 'JVT GEAR OIL', 65, 'pcs'],
            [3, 'JVT PULLEY SET - BEAT FI', 2480, 'pcs'],
            [5, 'MIRROR DAHON TYPE /BT-201 HONDA /OKIMURA-FMV', 163, 'pairs'],
            [5, 'MIRROR DAHON TYPE /BT-201 YAMAHA /OKIMURA-FMV', 163, 'pairs'],
            [20, 'MOTUL 3000 PLUS 4T 10W40 1L', 340, 'pcs'],
            [4, 'MOTUL SCOOTER 10W-40 - 800ML', 310, 'pcs'],
            [1, 'MOTUL SCOOTER 1V', 320, 'pcs'],
            [20, 'MOTUL SCOOTER 4T 10W40 1L', 330, 'pcs'],
            [24, 'MOTUL SCOOTER GEAR 80W90', 190, 'pcs'],
            [12, 'MOTUL SCOOTER POWER LE 4T 5W40 1L', 550, 'pcs'],
            [1, 'MUTARRU PREMIUM CVT SET W/ BELT PC', 4480, 'pcs'],
            [1, 'MUTARRU PREMIUM OVT SET W/ BELT NM', 4480, 'pcs'],
            [5, 'OIL LEVEL GAUGE W/O RING /XRM/TMX/CG125 /SUNTAL-FMV', 22, 'pcs'],
            [10, 'OIL SEAL FRONT FORK/ 26-37-10.5 /XRM/SMASH/MIO I125 /NOK JAPAN-FMV', 51, 'pcs'],
            [10, 'O-RING CAP TAPPET /W125/XRM125 /HPI-FMV', 56, 'pcs'],
            [5, 'PRESTONE BRAKE FLUID DOT 3- 150ML', 90, 'pcs'],
            [3, 'PRO HONDA CARBON CLEANER 30ML', 165, 'pcs'],
            [3, 'PRO HONDA MULTI 1L ENGINE OIL 10W-30', 270, 'pcs'],
            [3, 'PRO HONDA SCOOTER FULLY SYN OIL 800ML', 310, 'pcs'],
            [1, 'RACING MONKEY BRAKEPAD CLICK', 250, 'pcs'],
            [1, 'RACING MONKEY BRAKEPAD M3', 250, 'pcs'],
            [3, 'RCB HANDLE GRIP', 220, 'pcs'],
            [1, 'RS8 CLUTCH ASSY NMAX', 2480, 'pcs'],
            [1, 'RS8 CLUTCH BELL CLICK', 2480, 'pcs'],
            [1, 'RS8 CLUTCH BELL NMAX', 2480, 'pcs'],
            [3, 'RS8 CLUTCH SHOE - NMAX/AEROX', 1280, 'pcs'],
            [2, 'RS8 CLUTCH SPRING 1000RPM NMAX/AER', 295, 'pcs'],
            [5, 'RS8 CVT CLEANER - 450ML', 120, 'pcs'],
            [3, 'RS8 FLYBALL NMAX/AEROX (BY6) 11G', 500, 'pcs'],
            [1, 'RS8 FLYBALL NMAX/AEROX (BY6) 12G', 500, 'pcs'],
            [4, 'RS8 GEAR OIL 80W-90', 80, 'pcs'],
            [3, 'RS8 OIL NEW SCOOTER ULTRA', 310, 'pcs'],
            [1, 'RS8 PULLEY SET NMAX', 3200, 'pcs'],
            [1, 'RS8 ULTRA SCOOTER 1V', 310, 'pcs'],
            [6, 'SHELL ADVANCE W/ GEAR OIL', 350, 'pcs'],
            [5, 'SLIDER SET /BEAT (3PCS/SET) /BWIN-FMV', 71, 'sets'],
            [5, 'SLIDER SET /MIO 125/M3 (3PCS/SET) /BWIN-FMV', 71, 'sets'],
            [3, 'SMOK 3 WAY SWITCH LEFT', 130, 'pcs'],
            [3, 'SMOK 3 WAY SWITCH RIGHT', 130, 'pcs'],
            [4, 'SMOK HANDLE GRIP', 160, 'pcs'],
            [3, 'SMOK SHOCK TI W/ TANK INV NMAX 305MM', 2950, 'pcs'],
            [10, 'SPARK PLUG /CPR8EA-9/CBE SPINER 155R/X1/NMAX155/AEROX155/FZ I150/ NGK THAIL-FMV-LZD', 131, 'pcs'],
            [10, 'SPARK PLUG CAP /UNIV BLACK /MAKOTO-FMV', 17, 'pcs'],
            [10, 'SPARK PLUG CAP /UNIV LD10F /RESISTOR /FI/TB/FMV', 55, 'pcs'],
            [3, 'SPEEDO GEAR BOX ASSY /XRM 3NITY /YSK-FMV', 152, 'pcs'],
            [1, 'SRF CLUTCH ASSY NMAX', 1480, 'pcs'],
            [4, 'SRF CLUTCH BELL - CLICK125/150', 1380, 'pcs'],
            [3, 'SRF CLUTCH SHOE - NMAX/AEROX', 1050, 'pcs'],
            [2, 'SRF CLUTCH SHOE - NMAX/AEROX', 1050, 'pcs'],
            [1, 'SRF CLUTCH SHOE ONLY NMAX', 1050, 'pcs'],
            [1, 'SRF CLUTCH SPRING 1000RPM', 130, 'pcs'],
            [1, 'SRF CLUTCH SPRING 1200RPM', 130, 'pcs'],
            [1, 'SRF CLUTCH SPRING 1500RPM', 130, 'pcs'],
            [1, 'SRF PULLEY SET - CLICK125/150', 1780, 'pcs'],
            [1, 'SRF PULLEY SET - NMAX', 1950, 'pcs'],
            [1, 'SRF PULLEY SET - PCX/ADV', 1950, 'pcs'],
            [3, 'SUN CENTER SPRING 1000RPM - CLICK', 480, 'pcs'],
            [4, 'SUN CENTER SPRING 1200RPM - BEAT F.I', 480, 'pcs'],
            [1, 'SUN CENTERSPRING NMAX 1200RPM', 1880, 'pcs'],
            [4, 'SUN CLUTCH ASSEMBLY - AEROX', 1880, 'pcs'],
            [3, 'SUN CLUTCH ASSEMBLY - CLICK', 1880, 'pcs'],
            [1, 'SUN CLUTCH SPRING CLICK 1000RPM', 480, 'pcs'],
            [1, 'SUN CLUTCH SPRING CLICK 1200RPM', 480, 'pcs'],
            [3, 'SUN CLUTCH SPRING CLICK/PCX - 1000RPM', 380, 'pcs'],
            [3, 'SUN CLUTCH SPRING CLICK/PCX - 1200RPM', 380, 'pcs'],
            [1, 'SUN CLUTCH SPRING NMAX 1000RPM', 480, 'pcs'],
            [1, 'SUN CLUTCH SPRING NMAX 1200RPM', 480, 'pcs'],
            [1, 'SUN CLUTCH SPRING NMAX 1500RPM', 480, 'pcs'],
            [3, 'SUN CLUTCH SPRING NMX/AEROX 1000RPM', 380, 'pcs'],
            [3, 'SUN CLUTCH SPRING NMX/AEROX 1200RPM', 380, 'pcs'],
            [1, 'SUN FLYBALL CLICK 10G', 500, 'pcs'],
            [1, 'SUN FLYBALL CLICK 15G', 500, 'pcs'],
            [3, 'SUN FLYBALL CLICK/SKYDRIVE 15G', 500, 'pcs'],
            [1, 'SUN FLYBALL M3 10G', 500, 'pcs'],
            [1, 'SUN FLYBALL M3 14G', 500, 'pcs'],
            [3, 'SUN FLYBALL M3/NMAX/AEROX 14G', 500, 'pcs'],
            [3, 'SUN FLYBALL NMAX/M3 15G', 500, 'pcs'],
            [3, 'SUN PULLEY SET - CLICK 125', 2180, 'pcs'],
            [3, 'SUN PULLEY SET - PCX 160', 3100, 'pcs'],
            [4, 'SUN SLIDER - BEAT FI', 180, 'pcs'],
            [3, 'SUN SLIDER - NMAX STD', 180, 'pcs'],
            [1, 'SUN SLIDER NMAX', 180, 'pcs'],
            [1, 'CVT PULLEY SET - PCX/ADV', 3200, 'pcs'],
        ];

        $this->command->info("Importing " . count($products) . " products...");

        $imported = 0;
        foreach ($products as [$qty, $name, $price, $unit]) {
            $categoryName = 'Accessories & Misc';
            foreach ($categoryMap as $keyword => $catName) {
                if (stripos($name, $keyword) !== false) {
                    $categoryName = $catName;
                    break;
                }
            }

            $category = $categories[$categoryName];

            try {
                $sku = substr(preg_replace('/[^a-z0-9]+/i', '-', $name), 0, 50);
                $costPrice = max(10, (int)($price * 0.55));

                Product::create([
                    'name' => $name,
                    'sku' => $sku,
                    'category_id' => $category->id,
                    'cost_price' => $costPrice,
                    'selling_price' => $price,
                    'stock_quantity' => $qty,
                    'low_stock_threshold' => max(1, (int)($qty * 0.2)),
                    'unit' => $unit,
                    'is_active' => true,
                ]);
                $imported++;
            } catch (\Exception $e) {
                //
            }
        }

        $this->command->info("✅ Successfully imported {$imported} products!");
    }
}
