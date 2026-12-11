<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('SERVER ONE');
    }

    public function test_new_users_can_register(): void
    {
        $email = 'test_user_' . rand(1000, 9999) . '@example.com';
        $phone = '0812' . rand(10000000, 99999999);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => $email,
            'phone' => $phone,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'phone' => $phone,
            'role' => 'user',
        ]);
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('SERVER ONE');
    }

    public function test_users_can_authenticate(): void
    {
        $email = 'test_auth_' . rand(1000, 9999) . '@example.com';
        $user = User::create([
            'name' => 'Auth User',
            'email' => $email,
            'phone' => '0813' . rand(10000000, 99999999),
            'password' => Hash::make('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('user.dashboard'));
    }

    public function test_admin_redirected_to_admin_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin Test',
                'email' => 'admin_test_' . rand(1000, 9999) . '@example.com',
                'phone' => '0811' . rand(10000000, 99999999),
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
            ]);
        }

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_can_logout(): void
    {
        $user = User::where('role', 'user')->first();
        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }
}
