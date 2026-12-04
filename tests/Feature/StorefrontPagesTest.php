<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_links_to_separate_public_pages(): void
    {
        $this->get(route('storefront'))
            ->assertOk()
            ->assertSee('href="'.route('storefront.profile').'"', false)
            ->assertSee('href="'.route('storefront.welcome').'"', false)
            ->assertSee('href="'.route('storefront.products').'"', false)
            ->assertSee('href="'.route('storefront.pic').'"', false)
            ->assertDontSee('<a href="'.route('register').'" class="rounded-full bg-brand-700 px-4 py-2 text-white hover:bg-brand-800">Daftar</a>', false);
    }

    public function test_profile_has_its_own_page(): void
    {
        $this->get(route('storefront.profile'))
            ->assertOk()
            ->assertSeeText('Profil perusahaan')
            ->assertSeeText('Berkarya dan berdaya bersama')
            ->assertSeeText('Jl. Singosari Raya No. 33, Pleburan, Semarang Selatan, Kota Semarang, Jawa Tengah')
            ->assertSee('https://www.google.com/maps/search/?api=1&amp;query=Jl.%20Singosari%20Raya', false)
            ->assertSeeText('Lihat di Google Maps');
    }

    public function test_welcome_has_its_own_page_and_shows_the_configured_message(): void
    {
        $this->get(route('storefront.welcome'))
            ->assertOk()
            ->assertSeeText('Salam hangat dari Bapak')
            ->assertSeeText('Mari berkolaborasi memberdayakan produk lokal');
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
            ->assertSeeText('Produk berdasarkan kategori')
            ->assertSeeText('Skincare')
            ->assertSeeText('Makanan')
            ->assertSeeText('Kebersihan')
            ->assertSeeText('Sabun UMKM');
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
