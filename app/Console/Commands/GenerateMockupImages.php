<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\MockupSvgService;
use App\Services\StudioConfigService;
use Illuminate\Console\Command;

class GenerateMockupImages extends Command
{
    protected $signature = 'mockups:generate
        {--product= : Slug produk tertentu (opsional)}
        {--force : Timpa file SVG yang sudah ada}';

    protected $description = 'Generate gambar mockup SVG per varian warna dari template mockup produk';

    public function handle(MockupSvgService $mockups): int
    {
        $query = Product::with('variants')->orderBy('name');

        if ($slug = $this->option('product')) {
            $query->where('slug', $slug);
        }

        $products = $query->get();

        if ($products->isEmpty()) {
            $this->error('Produk tidak ditemukan.');

            return self::FAILURE;
        }

        $files = 0;
        $variants = 0;

        foreach ($products as $product) {
            if ($product->variants->isEmpty()) {
                continue;
            }

            $count = $mockups->generateForProduct($product, (bool) $this->option('force'));
            $files += $count;
            $variants += $product->variants->count();

            $this->line("  {$product->name}: {$count} gambar warna");
        }

        app(StudioConfigService::class)->flushAllProducts();

        $this->info("Selesai. {$files} file SVG dibuat/diperbarui untuk {$variants} varian.");

        return self::SUCCESS;
    }
}
