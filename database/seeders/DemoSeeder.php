<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockInItem;
use App\Models\StockOut;
use App\Models\StockOutItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        AuditLog::truncate();
        Expense::truncate();
        StockOutItem::truncate();
        StockOut::truncate();
        StockInItem::truncate();
        StockIn::truncate();
        Product::truncate();
        Category::truncate();
        User::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // ── Users ──────────────────────────────────────────────────────────────
        $user = User::create([
            'name' => 'Bernice Admin',
            'email' => 'admin@bernice.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // ── Categories ─────────────────────────────────────────────────────────
        $cats = collect([
            'Cement & Binders',
            'Steel & Rebar',
            'Lumber & Wood',
            'Electrical',
            'Plumbing & PVC',
            'Paint & Coatings',
            'Hardware & Fasteners',
            'Tools & Equipment',
        ])->mapWithKeys(function ($name) {
            return [$name => Category::create(['name' => $name])];
        });

        // ── Products ───────────────────────────────────────────────────────────
        // [ name, sku, unit, min_stock, category ]
        $productDefs = [
            ['Portland Cement (40kg)',         'CEM-40KG',  'bag',   20, 'Cement & Binders'],
            ['White Cement (25kg)',             'CEM-25WH',  'bag',   10, 'Cement & Binders'],
            ['Sand (fine)',                     'SND-FINE',  'cu.m',   5, 'Cement & Binders'],
            ['Gravel (3/4")',                   'GRV-034',   'cu.m',   5, 'Cement & Binders'],
            ['Deformed Bar 10mm x 6m',         'RBR-10MM',  'pc',    30, 'Steel & Rebar'],
            ['Deformed Bar 12mm x 6m',         'RBR-12MM',  'pc',    20, 'Steel & Rebar'],
            ['Flat Bar 1/8" x 1" x 20ft',      'FLT-18X1',  'pc',    15, 'Steel & Rebar'],
            ['Coco Lumber 2x2x10',              'LUM-2X2',   'pc',    25, 'Lumber & Wood'],
            ['Coco Lumber 2x3x10',              'LUM-2X3',   'pc',    20, 'Lumber & Wood'],
            ['Plywood 1/4 (4x8)',               'PLY-14',    'sheet', 15, 'Lumber & Wood'],
            ['Plywood 1/2 (4x8)',               'PLY-12',    'sheet', 10, 'Lumber & Wood'],
            ['Wire #12 (200m)',                 'WIR-12',    'roll',   5, 'Electrical'],
            ['Wire #14 (200m)',                 'WIR-14',    'roll',   5, 'Electrical'],
            ['Circuit Breaker 20A',             'CB-20A',    'pc',     8, 'Electrical'],
            ['Electrical Junction Box',         'JBX-STD',   'pc',    10, 'Electrical'],
            ['PVC Pipe 1/2" x 10ft',           'PVC-05X10', 'pc',    20, 'Plumbing & PVC'],
            ['PVC Pipe 3/4" x 10ft',           'PVC-075X10','pc',    15, 'Plumbing & PVC'],
            ['PVC Elbow 1/2"',                 'ELB-05',    'pc',    30, 'Plumbing & PVC'],
            ['Gate Valve 1/2"',                'GV-05',     'pc',    10, 'Plumbing & PVC'],
            ['Roof Sealant 4L',                'RSL-4L',    'can',    5, 'Paint & Coatings'],
            ['Paint Thinner 1L',               'PTH-1L',    'can',   10, 'Paint & Coatings'],
            ['Boysen Flat Latex 4L',           'BFL-4L',    'can',    8, 'Paint & Coatings'],
            ['Common Wire Nails 1" (1kg)',     'NL-1X1KG',  'kg',    10, 'Hardware & Fasteners'],
            ['Common Wire Nails 2" (1kg)',     'NL-2X1KG',  'kg',    10, 'Hardware & Fasteners'],
            ['Concrete Nails 2" (1kg)',        'CNL-2KG',   'kg',    10, 'Hardware & Fasteners'],
            ['Gi Wire #16 (1kg)',              'GIW-16',    'kg',    10, 'Hardware & Fasteners'],
            ['Hacksaw Blade (12pc)',            'HSB-12PC',  'pack',   5, 'Tools & Equipment'],
            ['Hand Trowel (steel)',             'HT-STL',    'pc',     3, 'Tools & Equipment'],
        ];

        $products = [];
        foreach ($productDefs as $def) {
            [$name, $sku, $unit, $min, $catName] = $def;
            $products[$sku] = Product::create([
                'category_id'   => $cats[$catName]->id,
                'sku'           => $sku,
                'name'          => $name,
                'unit'          => $unit,
                'quantity'      => 0,
                'minimum_stock' => $min,
                'is_active'     => true,
            ]);
        }

        // ── Buying costs ───────────────────────────────────────────────────────
        $buyCost = [
            'CEM-40KG'  => 280,  'CEM-25WH'  => 320,  'SND-FINE'  => 850,  'GRV-034'  => 950,
            'RBR-10MM'  => 185,  'RBR-12MM'  => 265,  'FLT-18X1'  => 190,
            'LUM-2X2'   => 85,   'LUM-2X3'   => 115,  'PLY-14'    => 420,  'PLY-12'   => 680,
            'WIR-12'    => 1450, 'WIR-14'    => 980,  'CB-20A'    => 320,  'JBX-STD'  => 65,
            'PVC-05X10' => 95,   'PVC-075X10'=> 130,  'ELB-05'    => 18,   'GV-05'    => 185,
            'RSL-4L'    => 540,  'PTH-1L'    => 95,   'BFL-4L'    => 580,
            'NL-1X1KG'  => 68,   'NL-2X1KG'  => 72,   'CNL-2KG'   => 78,   'GIW-16'   => 95,
            'HSB-12PC'  => 180,  'HT-STL'    => 145,
        ];

        $sellPrice = array_map(fn ($c) => round($c * 1.25, -1), $buyCost); // ~25% markup

        // ── Stock In records (4 weeks back → now) ──────────────────────────────
        $today = Carbon::today();
        $stockInBatches = [
            // date offset from today, [sku => qty]
            [-28, ['CEM-40KG'=>80,'RBR-10MM'=>120,'LUM-2X2'=>100,'PLY-14'=>60,'NL-1X1KG'=>30,'NL-2X1KG'=>30]],
            [-26, ['CEM-25WH'=>40,'WIR-12'=>15,'WIR-14'=>20,'CB-20A'=>25,'JBX-STD'=>40]],
            [-24, ['SND-FINE'=>15,'GRV-034'=>12,'RBR-12MM'=>80,'FLT-18X1'=>50]],
            [-21, ['PVC-05X10'=>80,'PVC-075X10'=>60,'ELB-05'=>150,'GV-05'=>30]],
            [-18, ['CEM-40KG'=>60,'LUM-2X3'=>80,'PLY-12'=>40,'RSL-4L'=>20,'BFL-4L'=>25]],
            [-14, ['RBR-10MM'=>100,'RBR-12MM'=>60,'NL-2X1KG'=>40,'CNL-2KG'=>35,'GIW-16'=>25]],
            [-11, ['CEM-40KG'=>50,'CEM-25WH'=>25,'PTH-1L'=>30,'HSB-12PC'=>15,'HT-STL'=>12]],
            [-7,  ['LUM-2X2'=>80,'PLY-14'=>50,'WIR-12'=>10,'CB-20A'=>15]],
            [-4,  ['CEM-40KG'=>40,'RBR-10MM'=>80,'PVC-05X10'=>60,'PVC-075X10'=>40]],
            [-1,  ['SND-FINE'=>8,'GRV-034'=>8,'NL-1X1KG'=>20,'GIW-16'=>15,'HSB-12PC'=>8]],
        ];

        foreach ($stockInBatches as [$offset, $items]) {
            $date = $today->copy()->addDays($offset)->toDateString();
            foreach ($items as $sku => $qty) {
                $p = $products[$sku];
                $cost = $buyCost[$sku];
                $sub = round($qty * $cost, 2);
                $t = StockIn::create([
                    'reference_no'     => 'IN-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                    'transaction_date' => $date,
                    'total_cost'       => $sub,
                    'notes'            => null,
                ]);
                StockInItem::create([
                    'stock_in_id' => $t->id,
                    'product_id'  => $p->id,
                    'quantity'    => $qty,
                    'unit_cost'   => $cost,
                    'subtotal'    => $sub,
                ]);
                $p->increment('quantity', $qty);
                usleep(1000);
            }
        }

        // ── Stock Out / Sales (past 4 weeks) ───────────────────────────────────
        $salesBatches = [
            [-27, ['CEM-40KG'=>15, 'LUM-2X2'=>20, 'NL-1X1KG'=>5]],
            [-25, ['RBR-10MM'=>25, 'PLY-14'=>12, 'WIR-14'=>5]],
            [-23, ['CEM-40KG'=>20, 'SND-FINE'=>4, 'GRV-034'=>3]],
            [-20, ['PVC-05X10'=>30, 'ELB-05'=>60, 'GV-05'=>8]],
            [-19, ['CEM-25WH'=>10, 'BFL-4L'=>6, 'PTH-1L'=>8]],
            [-17, ['RBR-12MM'=>20, 'FLT-18X1'=>15, 'CNL-2KG'=>10]],
            [-15, ['CEM-40KG'=>25, 'LUM-2X3'=>18, 'PLY-12'=>10]],
            [-13, ['WIR-12'=>4, 'CB-20A'=>8, 'JBX-STD'=>15]],
            [-10, ['CEM-40KG'=>30, 'RBR-10MM'=>35, 'NL-2X1KG'=>12]],
            [-8,  ['PVC-075X10'=>20, 'GV-05'=>5, 'RSL-4L'=>5]],
            [-6,  ['CEM-40KG'=>20, 'LUM-2X2'=>30, 'PLY-14'=>15]],
            [-5,  ['RBR-10MM'=>40, 'RBR-12MM'=>25, 'GIW-16'=>8]],
            [-3,  ['CEM-40KG'=>18, 'SND-FINE'=>3, 'NL-1X1KG'=>7]],
            [-2,  ['WIR-14'=>4, 'CB-20A'=>5, 'HSB-12PC'=>4, 'HT-STL'=>3]],
            [-1,  ['CEM-40KG'=>12, 'LUM-2X2'=>10, 'PLY-12'=>6]],
            [0,   ['RBR-10MM'=>15, 'CEM-40KG'=>10, 'NL-2X1KG'=>5]],
        ];

        foreach ($salesBatches as [$offset, $items]) {
            $date = $today->copy()->addDays($offset)->toDateString();
            foreach ($items as $sku => $qty) {
                $p = $products[$sku];
                if ((float) $p->quantity < $qty) continue; // skip if not enough
                $cost = $buyCost[$sku];
                $sell = $sellPrice[$sku];
                $totalCost = round($qty * $cost, 2);
                $totalSales = round($qty * $sell, 2);
                $profit = round($totalSales - $totalCost, 2);

                $t = StockOut::create([
                    'reference_no'     => 'OUT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                    'transaction_date' => $date,
                    'total_sales'      => $totalSales,
                    'total_cost'       => $totalCost,
                    'gross_profit'     => $profit,
                    'notes'            => null,
                ]);
                StockOutItem::create([
                    'stock_out_id'  => $t->id,
                    'product_id'    => $p->id,
                    'quantity'      => $qty,
                    'unit_cost'     => $cost,
                    'subtotal_sales'=> $totalSales,
                    'subtotal_cost' => $totalCost,
                    'gross_profit'  => $profit,
                ]);
                $p->decrement('quantity', $qty);
                usleep(1000);
            }
        }

        // ── Expenses (past 4 weeks) ────────────────────────────────────────────
        $expenseDefs = [
            [-28, 'Delivery truck rental',       1200.00],
            [-25, 'Store electricity bill',       980.00],
            [-22, 'Staff wages (week 1)',         3500.00],
            [-21, 'Packing materials & bags',     380.00],
            [-18, 'Fuel for delivery (3 trips)',  450.00],
            [-15, 'Store water bill',             220.00],
            [-14, 'Staff wages (week 2)',         3500.00],
            [-12, 'Internet & telephone',         999.00],
            [-10, 'Delivery truck rental',       1200.00],
            [-9,  'Office supplies',              320.00],
            [-7,  'Staff wages (week 3)',         3500.00],
            [-6,  'Store electricity bill',       970.00],
            [-5,  'Fuel for delivery (2 trips)',  300.00],
            [-3,  'Repair & maintenance',         850.00],
            [-2,  'Packing materials & bags',     250.00],
            [-1,  'Staff wages (week 4)',         3500.00],
            [0,   'Miscellaneous store expenses', 180.00],
        ];

        foreach ($expenseDefs as [$offset, $desc, $amount]) {
            Expense::create([
                'expense_date' => $today->copy()->addDays($offset)->toDateString(),
                'description'  => $desc,
                'amount'       => $amount,
            ]);
        }

        // ── Audit Log seed entries ─────────────────────────────────────────────
        AuditLog::create(['user_id' => $user->id, 'module' => 'System', 'action' => 'Demo seeded', 'description' => 'Demo data seeded for BERNICE Inventory', 'ip_address' => '127.0.0.1']);

        $this->command->info('✅  Demo data seeded successfully!');
        $this->command->info('   Login  : admin@bernice.com');
        $this->command->info('   Password: password');
        $this->command->info('   Products: ' . count($productDefs) . ' items across 8 categories');
        $this->command->info('   Stock In batches : ' . count($stockInBatches));
        $this->command->info('   Sales batches    : ' . count($salesBatches));
        $this->command->info('   Expenses         : ' . count($expenseDefs));
    }
}
