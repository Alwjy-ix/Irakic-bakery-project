<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_active_products_hides_inactive_and_supports_filtering(): void
    {
        StoreSetting::query()->create([
            'store_name' => 'Irakic Bakery',
            'headline' => 'Roti Berkualitas Setiap Hari',
            'slogan' => 'Pilihan Lezat untuk Keluarga',
            'description' => 'Toko roti di Palembang.',
            'whatsapp' => '083802765390',
            'address' => 'Jl. Ahmad Yani Palembang',
            'operational_hours' => '07.00 - 21.00 WIB',
            'tiktok_url' => 'https://www.tiktok.com/@irakic_bakery',
            'shopee_store_url' => 'https://shopee.co.id/irakic',
        ]);

        $catBread = Category::query()->create(['name' => 'Roti']);
        $catCoffee = Category::query()->create(['name' => 'Kopi']);

        $activeFeatured = Product::query()->create([
            'category_id' => $catBread->id,
            'name' => 'Roti Tawar Susu',
            'image' => 'products/a.jpg',
            'description' => 'Lembut dan gurih',
            'price' => 18000,
            'shopee_url' => 'https://shopee.co.id/roti-tawar',
            'publication_status' => Product::STATUS_ACTIVE,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
            'is_featured' => true,
        ]);
        $activeFeatured->variations()->create(['name' => 'Jumbo', 'price' => 25000]);

        Product::query()->create([
            'category_id' => $catCoffee->id,
            'name' => 'Kopi Susu Irakic',
            'image' => 'products/b.jpg',
            'description' => 'Kopi gula aren',
            'price' => 12000,
            'shopee_url' => 'https://shopee.co.id/kopi',
            'publication_status' => Product::STATUS_ACTIVE,
            'availability_status' => Product::AVAILABILITY_UNAVAILABLE,
            'is_featured' => false,
        ]);

        // Inactive featured product must NOT appear anywhere on landing page
        Product::query()->create([
            'category_id' => $catBread->id,
            'name' => 'Roti Rahasia Nonaktif',
            'image' => 'products/c.jpg',
            'description' => 'Tidak boleh muncul',
            'price' => 50000,
            'shopee_url' => 'https://shopee.co.id/hidden',
            'publication_status' => Product::STATUS_INACTIVE,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
            'is_featured' => true,
        ]);

        Promotion::query()->create([
            'title' => 'Promo Pagi Hemat',
            'description' => 'Diskon pagi hari',
            'is_active' => true,
        ]);

        Testimonial::query()->create([
            'customer_name' => 'Sari Palembang',
            'content' => 'Rotinya enak dan selalu hangat.',
        ]);

        // Default landing page
        $response = $this->get('/');
        $response->assertOk()
            ->assertSee('Irakic Bakery')
            ->assertSee('Roti Tawar Susu')
            ->assertSee('Kopi Susu Irakic')
            ->assertSee('Tidak Tersedia')
            ->assertSee('Promo Pagi Hemat')
            ->assertSee('Sari Palembang')
            ->assertSee('https://wa.me/6283802765390')
            ->assertSee('https://www.tiktok.com/@irakic_bakery')
            ->assertSee('https://shopee.co.id/roti-tawar')
            ->assertDontSee('Roti Rahasia Nonaktif');

        // Search filter
        $this->get('/?search=Kopi')
            ->assertOk()
            ->assertSee('Kopi Susu Irakic');

        // Category filter (AJAX partial for isolated catalog assertion)
        $this->get('/?category='.$catCoffee->id, ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('Kopi Susu Irakic')
            ->assertDontSee('Roti Tawar Susu');

        // Sort price ascending
        $sortedResponse = $this->get('/?sort=price_asc', ['X-Requested-With' => 'XMLHttpRequest']);
        $sortedResponse->assertOk();
        $content = $sortedResponse->getContent();
        $this->assertLessThan(strpos($content, 'Roti Tawar Susu'), strpos($content, 'Kopi Susu Irakic'));
    }

    public function test_guest_cannot_perform_admin_crud_operations(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Hacker'])->assertRedirect('/login');
        $this->post(route('admin.products.store'), ['name' => 'Hacker'])->assertRedirect('/login');
        $this->put(route('admin.store-settings.update'), ['store_name' => 'Hacker'])->assertRedirect('/login');
    }
}
