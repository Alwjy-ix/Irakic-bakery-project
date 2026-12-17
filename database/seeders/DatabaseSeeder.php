<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Awal (tidak ada registrasi publik sesuai PRD)
        User::query()->updateOrCreate(
            ['email' => 'admin@irakicbakery.com'],
            [
                'name' => 'Admin Irakic Bakery',
                'password' => Hash::make('IrakicAdmin2026!'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Pengaturan Profil & Konten Toko
        StoreSetting::query()->updateOrCreate(
            ['id' => 1],
            [
                'store_name' => 'Irakic Bakery',
                'logo' => 'store/logo.jpeg',
                'headline' => 'Roti Berkualitas Setiap Hari',
                'slogan' => 'Pilihan Lezat untuk Keluarga — Bakery, Pempek & Coffee',
                'hero_banner' => 'store/hero-banner.png',
                'description' => 'Toko Roti Irakic adalah usaha kuliner kebanggaan warga Palembang yang menghadirkan aneka roti lembut, kue pilihan, pempek khas Palembang, serta sajian kopi nikmat setiap hari.',
                'history' => 'Berawal dari resep keluarga dan kecintaan terhadap cita rasa roti rumahan yang autentik, Irakic Bakery terus berkembang melayani pelanggan secara langsung di Jalan Ahmad Yani Palembang maupun pemesanan online melalui Shopee dan TikTok.',
                'advantages' => "Bahan Berkualitas — Dipilih dari tepung, mentega, dan bahan segar terbaik.\nRasa Istimewa — Diracik dengan resep khas yang disukai seluruh anggota keluarga.\nSelalu Fresh — Dipanggang hangat setiap hari tanpa pengawet berlebih.\nPilihan Keluarga — Lengkap dengan roti, pempek Palembang, dan kopi nikmat.",
                'product_summary' => 'Menyajikan Roti Tawar Susu, Roti Manis Aneka Isian, Pempek Ikan Tenggiri Asli Palembang, serta Kopi Susu Gula Aren untuk teman bersantai.',
                'whatsapp' => '083802765390',
                'address' => 'Jl. Jenderal Ahmad Yani Lorong Amilin No. 200, RT 4 RW 2, Tangga Takat, Kec. Seberang Ulu II, Kota Palembang, Sumatera Selatan',
                'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=Jl.+Ahmad+Yani+Lorong+Amilin+No.+200+Palembang',
                'operational_hours' => 'Buka Setiap Hari, 07.00 - 21.00 WIB',
                'tiktok_url' => 'https://www.tiktok.com/@irakic_bakery',
                'instagram_url' => 'https://www.instagram.com/irakic_bakery',
                'facebook_url' => null,
                'shopee_store_url' => 'https://shopee.co.id',
            ]
        );

        // 3. Kategori Produk
        $catRotiTawar = Category::query()->firstOrCreate(['name' => 'Roti Tawar']);
        $catRotiManis = Category::query()->firstOrCreate(['name' => 'Roti Manis']);
        $catPempek = Category::query()->firstOrCreate(['name' => 'Pempek Palembang']);
        $catKopi = Category::query()->firstOrCreate(['name' => 'Kopi & Minuman']);

        // 4. Produk & Variasi
        $products = [
            [
                'category_id' => $catRotiTawar->id,
                'name' => 'Roti Tawar Susu Klasik',
                'image' => 'products/sample-roti-tawar.jpg',
                'description' => 'Roti tawar lembut bertekstur halus dengan aroma susu dan mentega premium. Cocok untuk sarapan keluarga bersama selai favorit atau dipanggang hangat.',
                'price' => 18000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
                'variations' => [
                    ['name' => 'Ukuran Reguler (10 Lembar)', 'price' => 18000],
                    ['name' => 'Ukuran Jumbo (16 Lembar)', 'price' => 26000],
                    ['name' => 'Kupas Tanpa Pinggiran', 'price' => 22000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Manis Aneka Rasa',
                'image' => 'products/sample-roti-manis.jpg',
                'description' => 'Roti manis empuk dengan berbagai pilihan isian dan topping melimpah: cokelat meses, keju parut, srikaya pandan, hingga abon sapi gurih.',
                'price' => 8000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
                'variations' => [
                    ['name' => 'Cokelat Lumer', 'price' => 8000],
                    ['name' => 'Keju Susu', 'price' => 9500],
                    ['name' => 'Pandan Srikaya', 'price' => 8500],
                    ['name' => 'Box Isi 6 Mix', 'price' => 48000],
                ],
            ],
            [
                'category_id' => $catPempek->id,
                'name' => 'Pempek Palembang Asli Ikan Tenggiri',
                'image' => 'products/sample-pempek.jpg',
                'description' => 'Pempek khas Palembang dari ikan tenggiri segar pilihan lengkap dengan kuah cuko kental pedas manis asam yang menggugah selera.',
                'price' => 25000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
                'variations' => [
                    ['name' => 'Paket Campur (Isi 5)', 'price' => 25000],
                    ['name' => 'Pempek Kapal Selam Besar (Isi 2)', 'price' => 30000],
                    ['name' => 'Paket Oleh-Oleh Vacuum (Isi 15)', 'price' => 75000],
                ],
            ],
            [
                'category_id' => $catKopi->id,
                'name' => 'Es Kopi Susu Irakic',
                'image' => 'promotions/sample-promo.jpg',
                'description' => 'Perpaduan espresso robusta pilihan dengan susu segar creamy dan gula aren alami. Teman paling pas menikmati roti hangat di Irakic Bakery.',
                'price' => 15000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Cup Reguler (250ml)', 'price' => 15000],
                    ['name' => 'Cup Large (350ml)', 'price' => 20000],
                    ['name' => 'Botol Literan (1000ml)', 'price' => 58000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Sisir Mentega Spesial',
                'image' => 'products/sample-roti-manis.jpg',
                'description' => 'Roti sisir klasik beroles mentega manis gurih yang lembut di setiap sobekan. Favorit pelanggan untuk teman minum teh dan kopi sore.',
                'price' => 24000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_UNAVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Original Mentega', 'price' => 24000],
                    ['name' => 'Keju Panggang', 'price' => 28000],
                ],
            ],
            [
                'category_id' => $catRotiTawar->id,
                'name' => 'Roti Tawar Gandum Madu (Arsip)',
                'image' => 'products/sample-roti-tawar.jpg',
                'description' => 'Varian roti tawar gandum sehat dengan sentuhan madu murni. Produk nonaktif sebagai contoh manajemen arsip katalog.',
                'price' => 23000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_INACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Sobek Cokelat',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Roti sobek lembut berisi cokelat manis yang mudah dipisahkan dan cocok untuk sarapan atau camilan keluarga.',
                'price' => 22000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
                'variations' => [
                    ['name' => 'Isi Cokelat', 'price' => 22000],
                    ['name' => 'Cokelat Keju', 'price' => 26000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Keju Susu',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Roti lembut dengan isian susu dan taburan keju gurih manis yang digemari anak-anak maupun orang dewasa.',
                'price' => 12000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Satuan', 'price' => 12000],
                    ['name' => 'Box Isi 4', 'price' => 44000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Abon Sapi',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Roti manis lembut dengan abon sapi gurih, mayones lembut, dan taburan wijen aroma menggugah selera.',
                'price' => 13000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Satuan', 'price' => 13000],
                    ['name' => 'Box Isi 4', 'price' => 48000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Pisang Cokelat',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Perpaduan pisang manis dan cokelat lumer dalam roti lembut, cocok dinikmati hangat dengan teh atau kopi.',
                'price' => 14000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => true,
                'variations' => [
                    ['name' => 'Satuan', 'price' => 14000],
                    ['name' => 'Box Isi 4', 'price' => 52000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Sosis Mayo',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Roti gurih dengan sosis sapi, mayones lembut, saus, dan taburan oregano yang pas untuk bekal maupun camilan.',
                'price' => 15000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Sosis Mayo', 'price' => 15000],
                    ['name' => 'Sosis Keju Mayo', 'price' => 18000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Donat Gula Halus',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Donat lembut dan mengembang dengan taburan gula halus manis sebagai pilihan camilan klasik setiap hari.',
                'price' => 8000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Gula Halus', 'price' => 8000],
                    ['name' => 'Mix Cokelat dan Gula', 'price' => 10000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Croissant Cokelat',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Adonan croissant berlapis dengan isian cokelat, berpadu renyah di luar dan lembut di bagian dalam.',
                'price' => 16000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Cokelat', 'price' => 16000],
                    ['name' => 'Cokelat Keju', 'price' => 19000],
                ],
            ],
            [
                'category_id' => $catRotiManis->id,
                'name' => 'Roti Gulung Pandan',
                'image' => 'products/placeholder-roti.jpg',
                'description' => 'Roti gulung lembut beraroma pandan dengan isian krim manis, menyajikan rasa klasik yang ringan dan nikmat.',
                'price' => 10000,
                'shopee_url' => 'https://shopee.co.id',
                'publication_status' => Product::STATUS_ACTIVE,
                'availability_status' => Product::AVAILABILITY_AVAILABLE,
                'is_featured' => false,
                'variations' => [
                    ['name' => 'Pandan Krim', 'price' => 10000],
                    ['name' => 'Pandan Keju', 'price' => 12000],
                ],
            ],
        ];

        foreach ($products as $item) {
            $variations = $item['variations'];
            unset($item['variations']);

            $product = Product::query()->updateOrCreate(
                ['name' => $item['name']],
                $item
            );

            $product->variations()->delete();
            foreach ($variations as $variation) {
                $product->variations()->create($variation);
            }
        }

        // 5. Promosi
        Promotion::query()->updateOrCreate(
            ['title' => 'Paket Sarapan Hemat: Roti + Kopi Susu'],
            [
                'description' => 'Nikmati 2 Roti Manis pilihan bersama 1 Es Kopi Susu Irakic dengan harga spesial untuk menemani pagi Anda di Palembang.',
                'image' => 'promotions/sample-promo.jpg',
                'period' => 'Berlaku Setiap Hari (07.00 - 11.00 WIB)',
                'is_active' => true,
            ]
        );

        Promotion::query()->updateOrCreate(
            ['title' => 'Hemat Keluarga Pempek & Roti Tawar'],
            [
                'description' => 'Pesan paket keluarga roti tawar dan pempek Palembang melalui Shopee resmi Toko Roti Irakic untuk stok camilan di rumah.',
                'image' => 'products/sample-pempek.jpg',
                'period' => 'Promo Bulan Ini',
                'is_active' => true,
            ]
        );

        // 6. Testimoni Pelanggan
        $testimonials = [
            [
                'customer_name' => 'Rina Marlina — Tangga Takat, Palembang',
                'content' => 'Roti tawarnya lembut sekali dan selalu fresh setiap pagi. Anak-anak di rumah paling suka roti cokelat dan keju dari Irakic Bakery.',
            ],
            [
                'customer_name' => 'Hendra Wijaya — Plaju, Palembang',
                'content' => 'Praktis sekali bisa sekalian beli roti untuk sarapan dan pempek buat sore hari. Cukonya mantap, kopinya juga enak!',
            ],
            [
                'customer_name' => 'Siti Nurhaliza — Pelanggan Shopee',
                'content' => 'Pengemasan rapi dan pengiriman cepat. Kualitas rasa selalu konsisten dan harganya sangat ramah di kantong keluarga.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(
                ['customer_name' => $testimonial['customer_name']],
                $testimonial
            );
        }
    }
}
