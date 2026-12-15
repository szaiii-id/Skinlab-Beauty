<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Pemulihan katalog produk dari file gambar lama di storage/app/public/products.
 *
 * Konteks: database MariaDB lama tidak sempat di-export sebelum komputer
 * berpindah, sehingga hanya file upload yang tersisa. ProductService
 * menyimpan thumbnail sebagai "<slug-nama-produk>-<random 10>.webp",
 * jadi nama produknya masih bisa dibaca dari nama file.
 *
 * Yang TIDAK bisa dipulihkan dari file gambar: harga, stok, volume varian,
 * deskripsi, dan tautan gambar varian -> produk. Produk hasil pemulihan
 * diberi 1 varian placeholder (harga 0, stok 0, volume "-", SKU SLB-REC-*)
 * agar bisa langsung dilengkapi lewat panel admin.
 *
 * Seeder ini idempotent: produk yang thumbnail-nya sudah ada dilewati.
 * Gambar yatim di products/variants/ (71 file, SKU-nya terbaca dari nama
 * file tetapi produk induknya tidak tercatat di mana pun) tidak di-import
 * di sini; daftarnya ada di database/recovery/varian-yatim.csv.
 */
class RecoveredProductSeeder extends Seeder
{
    /** Brand yang namanya terdiri dari dua kata / tidak cukup kata pertama. */
    private array $brandPrefixes = [
        'grace-glow-' => 'Grace & Glow',
        'dalba-' => "d'Alba",
        'skin1004-' => 'SKIN1004',
        'cosrx-' => 'COSRX',
        'seo-senka-' => 'Senka',
        'pigeon-teens-' => 'Pigeon Teens',
        'viva-' => 'Viva Cosmetics',
    ];

    /** Token yang tetap ditulis huruf kapital di nama produk. */
    private array $acronyms = [
        'spf' => 'SPF', 'uv' => 'UV', 'pa' => 'PA', 'aha' => 'AHA',
        'bha' => 'BHA', 'xl' => 'XL', 'edt' => 'EDT',
    ];

    /** [regex pada slug, nama kategori] — urutan penting, yang spesifik duluan. */
    private array $categoryRules = [
        ['/sunscreen|spf/' , 'Sunscreen'],
        ['/hair/' , 'Hair Care'],
        ['/deodorant|antiperspirant|body-wash|body-scrub|body-lotion|hand-body/' , 'Body Care'],
        ['/eau-de-toilette|parfum|perfume|fragrance/' , 'Parfum'],
        ['/collagen-drink|supplement|detox-tea/' , 'Suplemen'],
        ['/sheet-mask|clay-mask|-mask($|-)/' , 'Masker'],
        ['/lip-|lipstick|tinted|foundation|cushion/' , 'Makeup'],
        ['/micellar-water|cleanser|cleansing|facial-wash|face-wash/' , 'Cleanser'],
        ['/serum/' , 'Serum'],
        ['/toner|face-tonic/' , 'Toner'],
        ['/moisturizer|-cream|cream-/' , 'Moisturizer'],
        ['/oil/' , 'Treatment'],
    ];

    public function run(): void
    {
        $dir = storage_path('app/public/products');
        $files = collect(File::exists($dir) ? File::files($dir) : [])
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['webp', 'jpg', 'jpeg', 'png']))
            ->sortBy(fn ($f) => $f->getFilename())
            ->values();

        $this->command?->info("Memulihkan {$files->count()} produk dari storage/app/public/products ...");

        // Scout driver di .env adalah elastic; jangan index saat pemulihan massal.
        // Product, Brand, dan Category sama-sama Searchable, matikan ketiganya.
        Brand::disableSearchSyncing();
        Category::disableSearchSyncing();
        Product::disableSearchSyncing();
        try {
            foreach ($files as $file) {
                $filename = $file->getFilename();
                $thumbnail = 'products/' . $filename;

                // Buang "-<random 10>" di akhir nama file -> slug nama asli.
                $slugBase = preg_replace('/-[A-Za-z0-9]{10}$/', '', pathinfo($filename, PATHINFO_FILENAME));
                $sku = 'SLB-REC-' . strtoupper(substr(md5($slugBase), 0, 8));

                $existing = Product::where('thumbnail', $thumbnail)->first();
                if ($existing) {
                    // Import sebelumnya bisa berhenti di tengah: lengkapi varian yang kurang.
                    if ($existing->variants()->count() === 0) {
                        ProductVariant::create([
                            'product_id' => $existing->id,
                            'volume' => '-',
                            'price' => 0,
                            'stock' => 0,
                            'sku' => $sku,
                        ]);
                    }
                    continue;
                }

                $brand = Brand::firstOrCreate(
                    ['name' => $this->brandName($slugBase)],
                    ['slug' => Str::slug($this->brandName($slugBase))]
                );
                $category = Category::firstOrCreate(
                    ['name' => $this->categoryName($slugBase)],
                    ['slug' => Str::slug($this->categoryName($slugBase))]
                );

                $product = Product::create([
                    'category_id' => $category->id,
                    'brand_id' => $brand->id,
                    'name' => $this->productName($slugBase),
                    'description' => 'Hasil pemulihan otomatis dari file gambar lama. Deskripsi asli belum tersedia, silakan lengkapi di panel admin.',
                    'thumbnail' => $thumbnail,
                    'slug' => $slugBase . '-' . substr(md5($slugBase), 0, 4),
                ]);

                ProductVariant::create([
                    'product_id' => $product->id,
                    'volume' => '-',
                    'price' => 0,
                    'stock' => 0,
                    'sku' => $sku,
                ]);
            }
        } finally {
            Brand::enableSearchSyncing();
            Category::enableSearchSyncing();
            Product::enableSearchSyncing();
        }

        $this->command?->info('Pemulihan selesai: ' . Product::count() . ' produk di database.');
    }

    private function brandName(string $slugBase): string
    {
        foreach ($this->brandPrefixes as $prefix => $name) {
            if (str_starts_with($slugBase, $prefix)) {
                return $name;
            }
        }

        return Str::title(Str::before($slugBase, '-'));
    }

    private function categoryName(string $slugBase): string
    {
        foreach ($this->categoryRules as [$regex, $name]) {
            if (preg_match($regex, $slugBase)) {
                return $name;
            }
        }

        return 'Lainnya';
    }

    private function productName(string $slugBase): string
    {
        $words = array_map(function ($word) {
            return $this->acronyms[$word] ?? ucfirst($word);
        }, explode('-', $slugBase));

        return implode(' ', $words);
    }
}
