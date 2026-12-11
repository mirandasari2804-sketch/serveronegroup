<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Transaction;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    public function test_guest_cannot_access_user_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::where('role', 'user')->first();
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('PANEL ADMINISTRATOR');
    }

    public function test_user_cannot_access_another_users_transaction(): void
    {
        $user1 = User::where('role', 'user')->first();
        $user2 = User::create([
            'name' => 'User Two',
            'email' => 'user_two_' . rand(1000, 9999) . '@example.com',
            'phone' => '0896' . rand(10000000, 99999999),
            'password' => bcrypt('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $trxUser1 = Transaction::where('user_id', $user1->id)->first();
        if ($trxUser1) {
            $response = $this->actingAs($user2)->get('/transaksi/' . $trxUser1->transaction_code);
            $response->assertStatus(404);
        }
    }
}
