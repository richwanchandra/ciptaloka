<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_account_page_shows_customer_registration_instead_of_dashboard(): void
    {
        $this->get(route('account.dashboard'))
            ->assertOk()
            ->assertSee('Portal Pelanggan Ciptaloka')
            ->assertSee('Daftar Akun Pelanggan')
            ->assertSee('Daftar &amp; Dapatkan 500 Poin', false)
            ->assertDontSee('Portal Kreator')
            ->assertDontSee('Mulai Jualan Desain Custom')
            ->assertDontSee('Saldo Poin Cipta')
            ->assertDontSee('Keluar Akun');
    }

    public function test_authenticated_customer_sees_dashboard_without_creator_portal(): void
    {
        $customer = User::factory()->create([
            'name' => 'Pelanggan Uji',
            'role' => 'customer',
        ]);

        $this->actingAs($customer)
            ->get(route('account.dashboard'))
            ->assertOk()
            ->assertSee('Pelanggan Uji')
            ->assertSee('Saldo Poin Cipta')
            ->assertSee('Riwayat Pesanan Saya')
            ->assertSee('Purnajual')
            ->assertDontSee('Portal Kreator')
            ->assertDontSee('Mulai Jualan Desain Custom');
    }

    public function test_legacy_creator_registration_url_redirects_to_customer_portal(): void
    {
        $this->get('/daftar-kreator')
            ->assertRedirect(route('account.dashboard'));

        $this->get(route('auth.register'))
            ->assertOk()
            ->assertSee('Daftar Akun Pelanggan')
            ->assertDontSee('Kreator');
    }

    public function test_customer_registration_creates_customer_account_and_logs_in(): void
    {
        $response = $this->post(route('auth.register.post'), [
            'name' => 'Rina Pratiwi',
            'email' => 'rina@example.com',
            'phone' => '+62 812 3456 7890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'agree_terms' => '1',
        ]);

        $response->assertRedirect(route('account.dashboard'))
            ->assertSessionHas('success');

        $this->assertAuthenticated();

        $user = User::where('email', 'rina@example.com')->firstOrFail();
        $this->assertSame('Rina Pratiwi', $user->name);
        $this->assertSame('customer', $user->role);
        $this->assertSame(500, $user->loyalty_points);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->get(route('account.dashboard'))
            ->assertOk()
            ->assertSee('Rina Pratiwi')
            ->assertDontSee('Portal Kreator');
    }

    public function test_login_page_uses_customer_portal_language(): void
    {
        $this->get(route('auth.login'))
            ->assertOk()
            ->assertSee('Masuk Akun Pelanggan')
            ->assertDontSee('Kreator')
            ->assertSee(route('account.dashboard'));
    }
}
