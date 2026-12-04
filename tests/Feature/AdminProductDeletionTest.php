<?php

namespace Tests\Feature;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_permanently_delete_a_product_without_order_history(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $imagePath = 'product-images/old-product.webp';
        Storage::disk('public')->put($imagePath, 'image');
        $product = Product::create([
            'name' => 'Produk Lama',
            'category' => 'skincare',
            'description' => 'Produk yang belum pernah dipesan',
            'price' => 10000,
            'image_path' => $imagePath,
            'is_active' => false,
        ]);
        Inventory::create([
            'product_id' => $product->id,
            'region' => 'Kedu',
            'quantity' => 4,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status', 'Produk berhasil dihapus permanen beserta data stoknya.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('inventory', ['product_id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_cannot_delete_a_product_with_order_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $product = Product::create([
            'name' => 'Produk Terjual',
            'category' => 'makanan',
            'description' => 'Produk yang pernah dipesan',
            'price' => 12000,
            'is_active' => false,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'EAH-HISTORY-1',
            'region' => 'Kedu',
            'status' => Order::PENDING_PAYMENT,
            'total_amount' => 12000,
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit_price' => $product->price,
            'quantity' => 1,
            'line_total' => $product->price,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('product');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $product->id]);
    }

    public function test_non_admin_cannot_permanently_delete_a_product(): void
    {
        $pic = User::factory()->create(['role' => 'pic', 'region' => 'Kedu']);
        $product = Product::create([
            'name' => 'Produk',
            'category' => 'kebersihan',
            'description' => 'Produk kebersihan',
            'price' => 5000,
            'is_active' => false,
        ]);

        $this->actingAs($pic)
            ->delete(route('admin.products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_admin_dashboard_only_offers_permanent_deletion_without_order_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'customer']);
        $availableProduct = Product::create([
            'name' => 'Produk Belum Terjual',
            'category' => 'skincare',
            'description' => 'Belum pernah dipesan',
            'price' => 10000,
            'is_active' => false,
        ]);
        $soldProduct = Product::create([
            'name' => 'Produk Sudah Terjual',
            'category' => 'makanan',
            'description' => 'Pernah dipesan',
            'price' => 12000,
            'is_active' => false,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'EAH-HISTORY-2',
            'region' => 'Kedu',
            'status' => Order::PENDING_PAYMENT,
            'total_amount' => 12000,
        ]);
        $order->items()->create([
            'product_id' => $soldProduct->id,
            'product_name' => $soldProduct->name,
            'unit_price' => $soldProduct->price,
            'quantity' => 1,
            'line_total' => $soldProduct->price,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('admin.products.destroy', $availableProduct).'"', false)
            ->assertDontSee('action="'.route('admin.products.destroy', $soldProduct).'"', false)
            ->assertSeeText('Riwayat pesanan dipertahankan');
    }
}
