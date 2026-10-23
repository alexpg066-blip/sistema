<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_is_redirected_to_admin_page_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
    }

    public function test_regular_user_is_redirected_to_home_after_login(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'role' => 'user',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);
    }

    public function test_employee_index_redirects_guests_to_login(): void
    {
        $this->get(route('empleado.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_employee_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('empleado.index'))
            ->assertOk();
    }
}
