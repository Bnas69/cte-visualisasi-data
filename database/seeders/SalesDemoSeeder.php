<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalesDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            SaleDetail::query()->delete();
            Sale::query()->delete();
            Product::query()->delete();
            Category::query()->delete();

            $categories = collect([
                ['name' => 'Elektronik', 'description' => 'Perangkat pendukung belajar dan kerja harian.'],
                ['name' => 'Makanan', 'description' => 'Produk makanan ringan dan siap santap.'],
                ['name' => 'Minuman', 'description' => 'Minuman yang sering dibeli saat kegiatan kampus.'],
                ['name' => 'Aksesoris', 'description' => 'Pelengkap perangkat dan kebutuhan pribadi mahasiswa.'],
                ['name' => 'Alat Tulis', 'description' => 'Perlengkapan kuliah, kelas, dan administrasi.'],
            ])->mapWithKeys(fn (array $category) => [
                $category['name'] => Category::create($category),
            ]);

            $products = collect([
                ['category' => 'Elektronik', 'name' => 'Mouse Wireless', 'price' => 85000, 'stock' => 45],
                ['category' => 'Elektronik', 'name' => 'Keyboard Mechanical', 'price' => 245000, 'stock' => 18],
                ['category' => 'Elektronik', 'name' => 'Flashdisk 64GB', 'price' => 75000, 'stock' => 52],
                ['category' => 'Elektronik', 'name' => 'Kabel USB Type-C', 'price' => 30000, 'stock' => 70],
                ['category' => 'Elektronik', 'name' => 'Earphone', 'price' => 65000, 'stock' => 38],
                ['category' => 'Makanan', 'name' => 'Roti Coklat', 'price' => 9000, 'stock' => 110],
                ['category' => 'Makanan', 'name' => 'Nasi Ayam Geprek', 'price' => 22000, 'stock' => 80],
                ['category' => 'Makanan', 'name' => 'Biskuit Gandum', 'price' => 12000, 'stock' => 95],
                ['category' => 'Makanan', 'name' => 'Mie Cup', 'price' => 8500, 'stock' => 120],
                ['category' => 'Minuman', 'name' => 'Kopi Susu', 'price' => 16000, 'stock' => 90],
                ['category' => 'Minuman', 'name' => 'Air Mineral', 'price' => 5000, 'stock' => 160],
                ['category' => 'Minuman', 'name' => 'Teh Botol', 'price' => 7000, 'stock' => 130],
                ['category' => 'Minuman', 'name' => 'Jus Jeruk', 'price' => 14000, 'stock' => 70],
                ['category' => 'Aksesoris', 'name' => 'Lanyard Kampus', 'price' => 18000, 'stock' => 75],
                ['category' => 'Aksesoris', 'name' => 'Gantungan Kunci', 'price' => 12000, 'stock' => 88],
                ['category' => 'Aksesoris', 'name' => 'Totebag Kanvas', 'price' => 45000, 'stock' => 42],
                ['category' => 'Aksesoris', 'name' => 'Sticker Laptop', 'price' => 10000, 'stock' => 140],
                ['category' => 'Alat Tulis', 'name' => 'Pulpen Gel', 'price' => 6000, 'stock' => 150],
                ['category' => 'Alat Tulis', 'name' => 'Buku Catatan', 'price' => 18000, 'stock' => 85],
                ['category' => 'Alat Tulis', 'name' => 'Spidol Whiteboard', 'price' => 11000, 'stock' => 60],
            ])->map(function (array $product) use ($categories): Product {
                return Product::create([
                    'category_id' => $categories[$product['category']]->id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]);
            });

            mt_srand(411232037);

            $customers = [
                'Mahasiswa Reguler',
                'Mahasiswa Kelas Karyawan',
                'Dosen',
                'Staf Akademik',
                'Pengunjung Kampus',
            ];
            $paymentMethods = ['Cash', 'Transfer', 'QRIS', 'E-Wallet'];
            $monthlyTransactionTargets = [18, 20, 22, 24, 27, 30];
            $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
            $invoiceNumber = 1;

            foreach ($monthlyTransactionTargets as $monthOffset => $target) {
                $monthDate = $startMonth->copy()->addMonths($monthOffset);
                $maxDay = $monthDate->isSameMonth(Carbon::now())
                    ? max(1, Carbon::now()->day)
                    : $monthDate->daysInMonth;
                $transactionsInMonth = $target + mt_rand(0, 4);

                for ($i = 0; $i < $transactionsInMonth; $i++) {
                    $saleDate = Carbon::create(
                        (int) $monthDate->year,
                        (int) $monthDate->month,
                        mt_rand(1, $maxDay),
                        mt_rand(8, 20),
                        mt_rand(0, 59),
                        0
                    );

                    $sale = Sale::create([
                        'invoice_number' => 'INV-'.str_pad((string) $invoiceNumber++, 5, '0', STR_PAD_LEFT),
                        'sale_date' => $saleDate,
                        'customer_name' => $customers[array_rand($customers)],
                        'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    ]);

                    $selectedProducts = $products->random(mt_rand(1, 4));

                    foreach ($selectedProducts as $product) {
                        $quantity = mt_rand(1, 5);
                        $price = (float) $product->price;

                        SaleDetail::create([
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'quantity' => $quantity,
                            'price' => $price,
                            'subtotal' => $price * $quantity,
                        ]);
                    }
                }
            }
        });
    }
}
