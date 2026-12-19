<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_links_to_separate_public_pages(): void
    {
        $this->get(route('storefront'))
            ->assertOk()
            ->assertSeeText('Produk pilihan, karya')
            ->assertSee('src="'.asset('images/logo-pt-eahm.png').'"', false)
            ->assertSee('data-navigation-toggle', false)
            ->assertSee('aria-controls="primary-navigation"', false)
            ->assertSee('aria-label="Navigasi utama"', false)
            ->assertSee('href="'.route('storefront.profile').'"', false)
            ->assertSee('href="'.route('storefront.welcome').'"', false)
            ->assertSee('href="'.route('storefront.products').'"', false)
            ->assertSee('href="'.route('storefront.pic').'"', false)
            ->assertDontSeeText('Produk berdasarkan kategori')
            ->assertDontSeeText('Profil perusahaan')
            ->assertDontSeeText('Promo pilihan')
            ->assertDontSeeText('Daftar');
    }

    public function test_profile_has_its_own_page(): void
    {
        $this->get(route('storefront.profile'))
            ->assertOk()
            ->assertSeeText('Profil perusahaan')
            ->assertSeeText('Berkarya dan berdaya bersama')
            ->assertSeeText('Pimpinan PT EAHM')
            ->assertSee('src="'.asset('images/pak-tafsir.jpg').'"', false)
            ->assertSee('src="'.asset('images/ibu-eny.png').'"', false)
            ->assertSeeText('Produk dan Program Unggulan')
            ->assertSeeText('Biskuit dan Wafer Cahaya')
            ->assertSeeText('Natus Skincare')
            ->assertSeeText('Moisturizer')
            ->assertSeeText('Resik Cahaya')
            ->assertSeeText('Pembersih Lantai Apple (600 ml)')
            ->assertSeeText('Jl. Singosari Raya No. 33, Pleburan, Semarang Selatan, Kota Semarang, Jawa Tengah')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=Jl.%20Singosari%20Raya', false)
            ->assertSeeText('Lihat di Google Maps');
    }

    public function test_profile_shows_clickable_contact_email(): void
    {
        $this->get(route('storefront.profile'))
            ->assertOk()
            ->assertSeeText('eahm.official@gmail.com')
            ->assertSee('href="mailto:eahm.official@gmail.com"', false);
    }

    public function test_welcome_has_its_own_page_and_shows_the_configured_message(): void
    {
        $this->get(route('storefront.welcome'))
            ->assertOk()
            ->assertSeeText('Salam hangat dari Bapak')
            ->assertSeeText('Mari berkolaborasi memberdayakan produk lokal')
            ->assertSee('src="'.asset('images/pak-tafsir.jpg').'"', false)
            ->assertSee('src="'.asset('images/ibu-eny.png').'"', false);
    }

    public function test_welcome_prefers_admin_uploaded_photos_to_default_photos(): void
    {
        SiteSetting::query()->create([
            'key' => 'tafsir_photo',
            'value' => 'leadership/custom-tafsir.jpg',
        ]);

        $this->get(route('storefront.welcome'))
            ->assertOk()
            ->assertSee('src="'.Storage::disk('public')->url('leadership/custom-tafsir.jpg').'"', false)
            ->assertSee('src="'.asset('images/ibu-eny.png').'"', false);
    }

    public function test_products_have_their_own_page_and_remain_grouped_by_category(): void
    {
        Product::create([
            'name' => 'Sabun UMKM',
            'category' => 'kebersihan',
            'description' => 'Produk kebersihan lokal',
            'price' => 15000,
            'is_active' => true,
        ]);

        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertSeeText('Produk pilihan UMKM')
            ->assertSeeText('Skincare')
            ->assertSeeText('Makanan')
            ->assertSeeText('Kebersihan')
            ->assertSee('href="#kebersihan"', false)
            ->assertDontSee('href="'.route('storefront.products').'#kebersihan"', false)
            ->assertSee('id="kebersihan"', false)
            ->assertSeeText('Sabun UMKM');
    }

    public function test_empty_gallery_categories_render_the_empty_category_message(): void
    {
        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertSeeText('Produk kategori Makanan belum tersedia.')
            ->assertSeeText('Produk kategori Kebersihan belum tersedia.');
    }

    public function test_dynamic_product_images_match_the_three_to_two_reference_photo_ratio(): void
    {
        Product::create([
            'name' => 'Sabun UMKM',
            'category' => 'kebersihan',
            'description' => 'Produk kebersihan lokal',
            'price' => 15000,
            'is_active' => true,
        ]);

        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertSee('class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3"', false)
            ->assertSee('class="relative aspect-[3/2] overflow-hidden bg-slate-100"', false)
            ->assertSee('class="flex min-h-[280px] flex-col p-5 sm:p-6"', false)
            ->assertSeeText('Sabun UMKM');
    }

    public function test_food_gallery_displays_cahaya_photos_without_an_empty_category_message(): void
    {
        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertSeeText('Galeri Biskuit dan Wafer Cahaya')
            ->assertSeeText('Wafer Cahaya Cokelat & Vanila')
            ->assertSeeText('Wafer Cahaya Vanila')
            ->assertSeeText('Biskuit Cahaya Assorted')
            ->assertSeeText('0 produk')
            ->assertSee('class="aspect-[3/2] overflow-hidden bg-slate-100"', false)
            ->assertSee('src="'.asset('images/products/cahaya-wafer-chocolate-vanilla.jpeg').'"', false)
            ->assertSee('src="'.asset('images/products/cahaya-wafer-vanilla.jpeg').'"', false)
            ->assertSee('src="'.asset('images/products/cahaya-assorted-biscuit.jpeg').'"', false)
            ->assertDontSee('@if (isset($productGalleries[$category]))', false)
            ->assertDontSeeText('Produk kategori Makanan belum tersedia.');
    }

    public function test_hygiene_gallery_displays_the_provided_photos_without_prices_or_order_actions(): void
    {
        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertSeeText('Galeri Resik Cahaya')
            ->assertSeeText('Resik Cahaya Pencuci Piring Ekstrak Jeruk Nipis')
            ->assertSeeText('Resik Cahaya Pembersih Lantai Apple 600 ml')
            ->assertSeeText('Resik Cahaya Deterjen Pakaian')
            ->assertSeeText('Harga belum tersedia')
            ->assertSee('src="'.asset('images/products/resik-cahaya-pencuci-piring.jpg').'"', false)
            ->assertSee('src="'.asset('images/products/resik-cahaya-pembersih-lantai-apple.jpg').'"', false)
            ->assertSee('src="'.asset('images/products/resik-cahaya-deterjen-pakaian.jpg').'"', false)
            ->assertDontSee('action="'.route('cart.items.store').'"', false);
    }

    public function test_removed_natus_gallery_cards_do_not_hide_database_products(): void
    {
        $product = Product::create([
            'name' => 'Produk Skincare Database',
            'category' => 'skincare',
            'description' => 'Produk skincare yang tersimpan di database',
            'price' => 25000,
            'is_active' => true,
        ]);

        $this->get(route('storefront.products'))
            ->assertOk()
            ->assertDontSeeText('Galeri Natus Skincare')
            ->assertDontSeeText('Natus Skinifying Facial Cleanser')
            ->assertDontSeeText('Natus Care Moisturizer')
            ->assertDontSeeText('Natus Sun Protect')
            ->assertSeeText($product->name);
    }

    public function test_promoted_product_appears_only_once_in_the_catalog(): void
    {
        Product::create([
            'name' => 'Sabun Promo',
            'category' => 'kebersihan',
            'description' => 'Produk kebersihan lokal',
            'price' => 15000,
            'discount_percent' => 10,
            'is_active' => true,
        ]);

        $response = $this->get(route('storefront.products'));

        $response->assertOk()
            ->assertSeeText('Sabun Promo')
            ->assertSeeText('-10%');

        $this->assertSame(1, preg_match_all('/<h3\b[^>]*>\s*Sabun Promo\s*<\/h3>/', $response->getContent()));
    }

    public function test_regional_contacts_have_their_own_page(): void
    {
        User::factory()->create([
            'role' => 'pic',
            'name' => 'PIC Kedu',
            'region' => 'Kedu',
            'phone' => '08123456789',
        ]);

        $this->get(route('storefront.pic'))
            ->assertOk()
            ->assertSeeText('PIC Karesidenan')
            ->assertSeeText('PIC Kedu')
            ->assertSeeText('08123456789');
    }
}
