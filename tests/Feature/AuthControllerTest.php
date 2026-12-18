<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_does_not_offer_customer_registration(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSeeText('Masuk')
            ->assertDontSeeText('Daftar')
            ->assertDontSee('/register');
    }

    public function test_customer_registration_endpoints_are_unavailable(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_redirects_a_regional_pic_to_their_dashboard(): void
    {
        $pic = User::factory()->create([
            'email' => 'pic@example.com',
            'password' => 'secure-password',
            'role' => 'pic',
            'region' => 'Kedu',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $pic->email,
            'password' => 'secure-password',
        ]);

        $response->assertRedirect(route('pic.dashboard'));
        $this->assertAuthenticatedAs($pic);
    }

    public function test_login_redirects_an_admin_to_their_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secure-password',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'secure-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
