<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::query()->create([
            'name' => 'Admin Irakic',
            'email' => 'admin@irakicbakery.com',
            'password' => Hash::make('Secret123!'),
        ]);
    }

    private function fakePng(string $filename = 'photo.png'): UploadedFile
    {
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($filename, $pngBytes);
    }

    public function test_admin_can_crud_categories_and_cannot_delete_category_with_products(): void
    {
        $this->actingAs($this->admin);

        // Create category
        $this->post(route('admin.categories.store'), ['name' => 'Roti Manis'])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Roti Manis')->firstOrFail();

        // Update category
        $this->put(route('admin.categories.update', $category), ['name' => 'Roti Premium'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Roti Premium']);

        // Attach a product so deletion must be blocked
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Roti Cokelat',
            'image' => 'products/test.png',
            'description' => 'Roti lembut isi cokelat',
            'price' => 10000,
            'shopee_url' => 'https://shopee.co.id/product/1',
            'publication_status' => Product::STATUS_ACTIVE,
            'availability_status' => Product::AVAILABILITY_AVAILABLE,
            'is_featured' => false,
        ]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Delete product, then category can be deleted
        $product->delete();
        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_crud_products_with_image_upload_and_variations(): void
    {
        $this->actingAs($this->admin);
        $category = Category::query()->create(['name' => 'Roti Tawar']);

        $response = $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Roti Tawar Susu',
            'description' => 'Roti tawar lembut untuk keluarga.',
            'price' => 18000,
            'shopee_url' => 'https://shopee.co.id/roti-tawar',
            'publication_status' => 'active',
            'availability_status' => 'available',
            'is_featured' => '1',
            'image' => $this->fakePng('roti.png'),
            'variations' => [
                ['name' => 'Reguler', 'price' => 18000],
                ['name' => 'Jumbo', 'price' => 25000],
            ],
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Roti Tawar Susu')->firstOrFail();
        $this->assertTrue($product->is_featured);
        Storage::disk('public')->assertExists($product->image);
        $this->assertCount(2, $product->variations);

        // Update product
        $this->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Roti Tawar Susu Spesial',
            'description' => 'Deskripsi terbaru',
            'price' => 20000,
            'shopee_url' => 'https://shopee.co.id/roti-tawar-spesial',
            'publication_status' => 'active',
            'availability_status' => 'unavailable',
            'is_featured' => '0',
        ])->assertRedirect(route('admin.products.edit', $product));

        $product->refresh();
        $this->assertSame('Roti Tawar Susu Spesial', $product->name);
        $this->assertSame('unavailable', $product->availability_status);
        $this->assertFalse($product->is_featured);

        // Add, update, delete variation
        $this->post(route('admin.products.variations.store', $product), [
            'name' => 'Kupas',
            'price' => 22000,
        ])->assertRedirect(route('admin.products.edit', $product));

        $variation = $product->variations()->where('name', 'Kupas')->firstOrFail();

        $this->put(route('admin.products.variations.update', [$product, $variation]), [
            'name' => 'Kupas Premium',
            'price' => 24000,
        ])->assertRedirect(route('admin.products.edit', $product));

        $this->assertDatabaseHas('product_variations', [
            'id' => $variation->id,
            'name' => 'Kupas Premium',
            'price' => 24000,
        ]);

        $this->delete(route('admin.products.variations.destroy', [$product, $variation]))
            ->assertRedirect(route('admin.products.edit', $product));

        $this->assertDatabaseMissing('product_variations', ['id' => $variation->id]);

        // Quick status toggles
        $this->patch(route('admin.products.toggle-publication', $product))->assertRedirect();
        $this->assertSame('inactive', $product->fresh()->publication_status);

        // Delete product
        $imagePath = $product->image;
        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_product_and_variation_reject_invalid_inputs_and_unsafe_files(): void
    {
        $this->actingAs($this->admin);
        $category = Category::query()->create(['name' => 'Pempek']);

        // Negative price, invalid URL, invalid image file
        $response = $this->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => '',
            'description' => '',
            'price' => -5000,
            'shopee_url' => 'not-a-valid-url',
            'publication_status' => 'active',
            'availability_status' => 'available',
            'image' => UploadedFile::fake()->create('malicious.php', 20, 'application/x-php'),
        ]);

        $response->assertSessionHasErrors(['name', 'description', 'price', 'shopee_url', 'image']);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Pempek Lenjer',
            'image' => 'products/pempek.png',
            'description' => 'Enak',
            'price' => 15000,
            'shopee_url' => 'https://shopee.co.id/pempek',
            'publication_status' => 'active',
            'availability_status' => 'available',
        ]);

        $this->post(route('admin.products.variations.store', $product), [
            'name' => 'Isi 5',
            'price' => -100,
        ])->assertSessionHasErrors('price');
    }

    public function test_admin_can_manage_promotions_testimonials_and_store_settings(): void
    {
        $this->actingAs($this->admin);

        // Promotions
        $this->post(route('admin.promotions.store'), [
            'title' => 'Promo Akhir Tahun',
            'description' => 'Diskon paket keluarga',
            'period' => 'Desember 2026',
            'is_active' => '1',
            'image' => $this->fakePng('promo.png'),
        ])->assertRedirect(route('admin.promotions.index'));

        $promo = Promotion::query()->where('title', 'Promo Akhir Tahun')->firstOrFail();
        Storage::disk('public')->assertExists($promo->image);

        $this->put(route('admin.promotions.update', $promo), [
            'title' => 'Promo Spesial',
            'description' => 'Update deskripsi',
            'period' => 'Januari',
            'is_active' => '1',
        ])->assertRedirect(route('admin.promotions.index'));

        $this->delete(route('admin.promotions.destroy', $promo))
            ->assertRedirect(route('admin.promotions.index'));

        // Testimonials
        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'Budi Santoso',
            'content' => 'Rotinya enak sekali.',
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()->where('customer_name', 'Budi Santoso')->firstOrFail();

        $this->put(route('admin.testimonials.update', $testimonial), [
            'customer_name' => 'Budi S.',
            'content' => 'Sangat fresh dan lembut.',
        ])->assertRedirect(route('admin.testimonials.index'));

        $this->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        // Store settings
        $this->put(route('admin.store-settings.update'), [
            'store_name' => 'Irakic Bakery Palembang',
            'headline' => 'Roti Hangat Setiap Pagi',
            'slogan' => 'Kualitas Terjaga untuk Keluarga',
            'description' => 'Profil terbaru toko.',
            'history' => 'Sejarah toko.',
            'advantages' => "Bahan Segar\nHalal",
            'product_summary' => 'Roti, Pempek, Kopi.',
            'whatsapp' => '0838-0276-5390',
            'address' => 'Jl. A. Yani Lr. Amilin No. 200 Palembang',
            'google_maps_url' => 'https://maps.google.com/?q=Irakic',
            'operational_hours' => '07.00 - 21.00 WIB',
            'tiktok_url' => 'https://www.tiktok.com/@irakic_bakery',
            'shopee_store_url' => 'https://shopee.co.id/irakic',
            'logo' => $this->fakePng('logo.png'),
            'hero_banner' => $this->fakePng('banner.png'),
        ])->assertRedirect(route('admin.store-settings.edit'));

        $store = StoreSetting::current();
        $this->assertSame('Irakic Bakery Palembang', $store->store_name);
        $this->assertSame('083802765390', $store->whatsapp);
        Storage::disk('public')->assertExists($store->logo);
        Storage::disk('public')->assertExists($store->hero_banner);

        // Invalid whatsapp validation
        $this->put(route('admin.store-settings.update'), [
            'store_name' => 'Irakic',
            'headline' => 'Headline',
            'slogan' => 'Slogan',
            'description' => 'Desc',
            'whatsapp' => 'bukan-nomor',
            'address' => 'Alamat',
            'operational_hours' => '07.00 - 21.00',
            'shopee_store_url' => 'https://shopee.co.id',
        ])->assertSessionHasErrors('whatsapp');
    }
}
