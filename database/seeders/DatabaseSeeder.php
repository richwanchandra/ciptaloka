<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Address;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\SupportTicket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Primary Demo User
        $user = User::updateOrCreate(
            ['email' => 'budi@ciptaloka.com'],
            [
                'name' => 'Budi Santoso',
                'role' => 'customer',
                'password' => Hash::make('secret123'),
                'phone' => '+62 812-8829-1092',
                'loyalty_points' => 2450,
            ]
        );

        // 1b. Admin & Staff Accounts
        User::updateOrCreate(
            ['email' => 'admin@ciptaloka.com'],
            [
                'name' => 'Super Admin Ciptaloka',
                'role' => 'super_admin',
                'password' => Hash::make('admin123'),
                'phone' => '+62 811-0001-0001',
                'loyalty_points' => 0,
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@ciptaloka.com'],
            [
                'name' => 'Admin Operasional',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
                'phone' => '+62 811-0001-0002',
                'loyalty_points' => 0,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@ciptaloka.com'],
            [
                'name' => 'Staff Produksi',
                'role' => 'staff',
                'password' => Hash::make('staff123'),
                'phone' => '+62 811-0001-0003',
                'loyalty_points' => 0,
            ]
        );

        // 2. Categories
        $categoriesData = [
            [
                'name' => 'Kaos & Jaket',
                'slug' => 'kaos-jaket',
                'subtitle' => '30+ Varian',
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 1,
            ],
            [
                'name' => 'Mug & Botol',
                'slug' => 'mug-botol',
                'subtitle' => 'Tahan Panas',
                'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 2,
            ],
            [
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'subtitle' => 'Pin & Gantungan',
                'image_url' => 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 3,
            ],
            [
                'name' => 'Home Decor',
                'slug' => 'home-decor',
                'subtitle' => 'Bantal & Kanvas',
                'image_url' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 4,
            ],
            [
                'name' => 'Cetak Foto',
                'slug' => 'cetak-foto',
                'subtitle' => 'Pigura & Polaroid',
                'image_url' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 5,
            ],
            [
                'name' => 'Casing HP',
                'slug' => 'casing-hp',
                'subtitle' => 'Semua Tipe',
                'image_url' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=300&auto=format&fit=crop&q=80',
                'sort_order' => 6,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $categories[$data['slug']] = Category::updateOrCreate(['slug' => $data['slug']], $data);
        }

        // 3. Products
        $productsData = [
            [
                'category_id' => $categories['kaos-jaket']->id,
                'name' => 'Kaos RedMango Cotton Combed 30s',
                'slug' => 'kaos-redmango',
                'description' => 'Bahan 100% cotton combed 30s reaktif bertekstur lembut, adem menyerap keringat. Dijahit rantai standar distro dengan sablon digital transfer film (DTF) resolusi 300 DPI tahan cuci.',
                'base_price' => 59000,
                'min_order' => 1,
                'rating' => 4.9,
                'reviews_count' => 1240,
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'Sablon Digital DTF HD',
                'material' => '100% Cotton Combed 30s Reaktif',
                'etd_days' => '1 - 3 hari kerja',
                'print_area_spec' => 'Area Cetak A3 (32 x 48 cm)',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['mug-botol']->id,
                'name' => 'Mug Keramik Coating Sublimasi 11oz',
                'slug' => 'mug-keramik',
                'description' => 'Mug keramik putih tebal ber-SNI dengan lapisan coating impor super glossy. Hasil cetak foto tajam dan aman microwave/mesin cuci piring.',
                'base_price' => 35000,
                'min_order' => 1,
                'rating' => 4.8,
                'reviews_count' => 840,
                'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'Digital Sublimation High-Gloss',
                'material' => 'Keramik Tebal Ber-SNI',
                'etd_days' => '1 - 2 hari kerja',
                'print_area_spec' => 'Keliling 20 x 8.5 cm',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['aksesoris']->id,
                'name' => 'Tote Bag Kanvas Premium Kantong Resleting',
                'slug' => 'tote-bag-canvas',
                'description' => 'Tote bag kanvas tebal 12 oz dilengkapi resleting utama dan kantong dalam. Sablon tajam tidak mudah luntur dan kuat membawa laptop.',
                'base_price' => 45000,
                'min_order' => 1,
                'rating' => 4.8,
                'reviews_count' => 512,
                'image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'Direct to Film (DTF)',
                'material' => 'Canvas Premium 12 oz',
                'etd_days' => '1 - 2 hari kerja',
                'print_area_spec' => 'A4 (21 x 29.7 cm)',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['kaos-jaket']->id,
                'name' => 'Hoodie Jumper Fleece Tebal 280 GSM',
                'slug' => 'hoodie-jumper',
                'description' => 'Jaket hoodie bertali dengan saku kangguru berbahan cotton fleece lembut dan hangat. Sablon DTF kuat tidak pecah.',
                'base_price' => 135000,
                'min_order' => 1,
                'rating' => 4.9,
                'reviews_count' => 390,
                'image_url' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'Sablon Digital DTF',
                'material' => 'Cotton Fleece 280 GSM',
                'etd_days' => '2 - 3 hari kerja',
                'print_area_spec' => 'A3 Depan / Belakang',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['mug-botol']->id,
                'name' => 'Tumbler Stainless Vacuum Insulated 500ml',
                'slug' => 'tumbler-vacuum',
                'description' => 'Tumbler stainless double-wall food grade tahan suhu panas & dingin hingga 12 jam. Grafir laser atau print UV tahan gores.',
                'base_price' => 75000,
                'min_order' => 1,
                'rating' => 4.9,
                'reviews_count' => 620,
                'image_url' => 'https://images.unsplash.com/photo-1517256064527-09c73fc73e38?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'Laser Engraving / UV Print',
                'material' => 'Stainless Steel 304 Double Wall',
                'etd_days' => '1 - 3 hari kerja',
                'print_area_spec' => 'Area Grafir 15 x 3 cm',
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['casing-hp']->id,
                'name' => 'Casing Armor Anti-Shock Hybrid Case',
                'slug' => 'casing-armor',
                'description' => 'Casing kombinasi akrilik bening keras dan bumper TPU fleksibel anti benturan sudut. Cetak UV Jepang bertekstur timbul emboss.',
                'base_price' => 65000,
                'min_order' => 1,
                'rating' => 4.7,
                'reviews_count' => 410,
                'image_url' => 'https://images.unsplash.com/photo-1586953208448-b95a79798f07?w=600&auto=format&fit=crop&q=80',
                'print_technique' => 'UV Emboss High Durability',
                'material' => 'Hybrid Acrylic + Soft TPU',
                'etd_days' => '1 - 2 hari kerja',
                'print_area_spec' => 'Full Back Plate Area',
                'is_featured' => true,
            ],
        ];

        $products = [];
        foreach ($productsData as $data) {
            $product = Product::updateOrCreate(['slug' => $data['slug']], $data);
            $products[$data['slug']] = $product;

            // Generate variants for Kaos RedMango
            if ($data['slug'] === 'kaos-redmango') {
                $colors = [
                    ['Putih', '#FFFFFF'],
                    ['Hitam', '#191C1D'],
                    ['Merah', '#DC2626'],
                    ['Navy', '#1E3A8A'],
                    ['Kuning Mustard', '#FBBF24'],
                ];
                $sizes = ['S', 'M', 'L', 'XL', 'XXL'];

                foreach ($colors as [$colorName, $colorHex]) {
                    foreach ($sizes as $size) {
                        ProductVariant::updateOrCreate(
                            [
                                'product_id' => $product->id,
                                'color_name' => $colorName,
                                'size' => $size,
                            ],
                            [
                                'color_hex' => $colorHex,
                                'sku' => "RM-{$colorName}-{$size}",
                                'stock' => 150,
                                'additional_price' => ($size === 'XXL') ? 5000 : 0,
                            ]
                        );
                    }
                }
            }
        }

        // 4. User Addresses
        $primaryAddress = Address::updateOrCreate(
            [
                'user_id' => $user->id,
                'recipient_name' => 'Budi Santoso',
                'phone' => '+62 812-8829-1092',
            ],
            [
                'full_address' => 'Jl. Tebet Barat Dalam VII No. 14, RT 05 / RW 03, Tebet Barat',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12810',
                'is_primary' => true,
            ]
        );

        Address::updateOrCreate(
            [
                'user_id' => $user->id,
                'recipient_name' => 'Budi Santoso (Kantor)',
                'phone' => '+62 812-8829-1092',
            ],
            [
                'full_address' => 'Gedung Menara Sudirman Lt. 12, Jl. Jend. Sudirman Kav. 60',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12190',
                'is_primary' => false,
            ]
        );

        // 5. User Saved Design
        $design = Design::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $products['kaos-redmango']->id,
                'title' => 'Kreasi Spesial Kaos RedMango',
            ],
            [
                'preview_image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=600&auto=format&fit=crop&q=80',
                'custom_text' => 'KREASI SPESIAL',
                'text_color' => '#F26B45',
                'side' => 'depan',
                'rotation' => 0,
                'scale' => 1.0,
                'metadata' => [
                    'font_family' => 'Inter',
                    'font_weight' => '900',
                    'resolution_dpi' => 300,
                    'print_area' => 'A3 (32 x 48 cm)',
                ],
            ]
        );

        // 6. Live Active Order (Figma 102:303, 102:3967)
        $order = Order::updateOrCreate(
            ['order_number' => 'CPT-2026-001'],
            [
                'user_id' => $user->id,
                'address_id' => $primaryAddress->id,
                'status' => 'in_production',
                'payment_status' => 'paid',
                'payment_method' => 'bca_va',
                'va_number' => '8849 2010 3982 1102',
                'va_expired_at' => now()->addDay(),
                'subtotal' => 59000,
                'shipping_cost' => 15000,
                'insurance_fee' => 1000,
                'points_redeemed' => 2000,
                'points_discount' => 20000,
                'total_amount' => 55000,
                'courier' => 'JNE',
                'courier_service' => 'Reguler (1-2 hari)',
                'tracking_number' => 'JNE-8829103982',
                'estimated_delivery' => '26 - 27 Nov 2026',
                'notes' => 'Pesanan custom on-demand disetujui untuk produksi digital DTF 300 DPI.',
            ]
        );

        // Order Item
        OrderItem::updateOrCreate(
            [
                'order_id' => $order->id,
                'product_id' => $products['kaos-redmango']->id,
            ],
            [
                'design_id' => $design->id,
                'product_name' => 'Kaos O-Neck RedMango Custom',
                'variant_description' => 'Putih · L · Cotton Combed 30s',
                'print_side' => 'Sisi Depan A3 (Sablon Digital DTF)',
                'price' => 59000,
                'quantity' => 1,
                'subtotal' => 59000,
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=300&auto=format&fit=crop&q=80',
            ]
        );

        // Order Status Logs (Figma 102:3971)
        $logs = [
            [
                'stage_title' => 'Pesanan Berhasil Dibuat',
                'stage_time_text' => '24 Nov 2026, 09:30 WIB',
                'stage_description' => 'Pesanan kustom on-demand terdaftar di sistem Ciptaloka.',
                'is_completed' => true,
                'is_current' => false,
                'sort_order' => 1,
            ],
            [
                'stage_title' => 'Pembayaran Diverifikasi',
                'stage_time_text' => '24 Nov 2026, 09:35 WIB',
                'stage_description' => 'Virtual Account BCA otomatis diverifikasi lunas oleh sistem bank.',
                'is_completed' => true,
                'is_current' => false,
                'sort_order' => 2,
            ],
            [
                'stage_title' => 'Masuk Antrean Cetak & Sablon DTF',
                'stage_time_text' => '24 Nov 2026, 10:15 WIB',
                'stage_description' => 'File cetak 300 DPI disetujui dan masuk mesin digital printing industri.',
                'is_completed' => true,
                'is_current' => true,
                'sort_order' => 3,
            ],
            [
                'stage_title' => 'Quality Control (Pemeriksaan Kualitas)',
                'stage_time_text' => 'Estimasi Hari Ini, 14:00 WIB',
                'stage_description' => 'Pemeriksaan akurasi warna sablon, kerapian jahitan, dan kebersihan kain.',
                'is_completed' => false,
                'is_current' => false,
                'sort_order' => 4,
            ],
            [
                'stage_title' => 'Pengemasan & Serah Terima Kurir',
                'stage_time_text' => 'Estimasi Besok, 09:00 WIB',
                'stage_description' => 'Dipacking rapi anti basah dan diserahkan ke kurir JNE Reguler.',
                'is_completed' => false,
                'is_current' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($logs as $log) {
            OrderStatusLog::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'stage_title' => $log['stage_title'],
                ],
                $log
            );
        }

        // 7. Support Ticket (Figma 167:6810)
        SupportTicket::updateOrCreate(
            ['ticket_number' => 'TKT-2026-992'],
            [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'issue_type' => 'print_defect',
                'issue_title' => 'Hasil Sablon Miring / Cacat Cetak',
                'description' => 'Hasil sablon pada kaos agak miring sekitar 2 cm dari garis tengah dada, mohon dicetak ulang sesuai garansi 100%.',
                'status' => 'under_review',
                'resolution_notes' => 'Tim QA Ciptaloka sedang meninjau foto bukti komplain.',
            ]
        );
    }
}
