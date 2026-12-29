<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_is_forbidden_for_regular_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_view_admin_dashboard_with_charts(): void
    {
        $admin = User::factory()->admin()->create();
        Sale::create([
            'category' => 'Elektronik',
            'product' => 'Laptop',
            'quantity' => 2,
            'price' => 8500000,
            'sold_at' => now(),
        ]);

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('monthlyChart')
            ->assertSee('categoryChart')
            ->assertSee('roleChart');
    }

    public function test_user_can_view_sales_dashboard_with_charts(): void
    {
        $user = User::factory()->create();
        Sale::create([
            'category' => 'Fashion',
            'product' => 'Sepatu',
            'quantity' => 3,
            'price' => 420000,
            'sold_at' => now(),
        ]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('monthlyChart')
            ->assertSee('categoryChart')
            ->assertSee('Dashboard Penjualan');
    }

    public function test_admin_can_create_user(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'role' => 'user',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => 'user']);
    }

    public function test_regular_user_cannot_create_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/users', [
            'name' => 'Gelap',
            'email' => 'gelap@example.com',
            'password' => 'rahasia123',
            'role' => 'admin',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'gelap@example.com']);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $admin = User::factory()->admin()->create();
        $victim = User::factory()->create();

        $this->actingAs($admin)->delete('/admin/users/'.$victim->id)
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $victim->id]);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
